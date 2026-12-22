<?php
declare(strict_types=1);

namespace Nha88\Core;

/**
 * Đọc Cài đặt theme (một option `nha88_settings`). Trang nhập: Admin\SettingsPage.
 * Mọi khoá đều có giá trị mặc định để site chạy được ngay khi chưa nhập gì.
 */
final class Settings {

	public const OPTION = 'nha88_settings';

	/** @var array<string, mixed>|null */
	private static ?array $cache = null;

	/** @return array<string, mixed> */
	public static function defaults(): array {
		return [
			// Thông tin chung
			'company_name' => 'NỘI THẤT HOME VIỆT',
			'company_info' => 'Thiết kế và thi công nội thất chung cư',
			'contact_info' => '',
			'brand_name'   => 'HOME VIỆT',
			'logo'         => 0,
			'hotline'      => '',
			'zalo'         => '',
			'email'        => '',
			'map_embed'    => '',
			// Form & chống spam
			'lead_emails'  => '',
			'form_success' => 'Đã nhận yêu cầu. Chúng tôi sẽ liên hệ lại sớm nhất!',
			// Nút hỗ trợ góc màn hình và popup đặt lịch hẹn
			'support_label'         => 'Hỗ trợ',
			'support_zalo_label'    => 'Chat Zalo',
			'support_zalo'          => '',
			'support_call_label'    => 'Gọi điện',
			'support_phone'         => '',
			'support_booking_label' => 'Đặt lịch hẹn',
			'booking_title'         => 'Đặt lịch hẹn',
			'booking_text'          => 'Để lại số điện thoại, chúng tôi sẽ gọi lại để hẹn thời gian phù hợp với anh/chị.',
			'booking_phone_label'   => 'Số điện thoại',
			'booking_submit'        => 'Gửi',
			'booking_success'       => 'Đã nhận lịch hẹn. Chúng tôi sẽ gọi lại cho anh/chị sớm nhất!',
			// Mã chèn
			'head_code'    => '',
			'footer_code'  => '',
		];
	}

	/** @return array<string, mixed> */
	public static function all(): array {
		if ( null === self::$cache ) {
			$saved       = get_option( self::OPTION, [] );
			self::$cache = array_merge( self::defaults(), is_array( $saved ) ? $saved : [] );
		}

		return self::$cache;
	}

	public static function get( string $key ): mixed {
		return self::all()[ $key ] ?? null;
	}

	public static function text( string $key ): string {
		$value = self::get( $key );

		return is_scalar( $value ) ? (string) $value : '';
	}

	/** @return list<array<string, mixed>> */
	public static function rows( string $key ): array {
		$value = self::get( $key );

		return is_array( $value ) ? array_values( array_filter( $value, 'is_array' ) ) : [];
	}

	/** @return list<string> Các dòng không rỗng của một ô nhiều dòng. */
	public static function lines( string $key ): array {
		return array_values( array_filter( array_map( 'trim', explode( "\n", self::text( $key ) ) ) ) );
	}

	/** HTML để in của một ô soạn thảo. Chữ thuần nhập từ trước (mỗi dòng một ý) vẫn xuống dòng đúng. */
	public static function html( string $key ): string {
		return make_clickable( wpautop( wp_kses_post( self::text( $key ) ) ) );
	}

	/** Dòng chữ đầu tiên của Thông tin công ty, dùng làm mô tả trang chủ. */
	public static function tagline(): string {
		$text  = preg_replace( '#<br\s*/?>|</(?:p|li|h[1-6]|div|blockquote)>#i', "$0\n", self::text( 'company_info' ) );
		$text  = html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, 'UTF-8' );
		$lines = array_filter( array_map( static fn ( string $line ): string => trim( $line, " \t\r\u{00A0}" ), explode( "\n", $text ) ) );

		return reset( $lines ) ?: (string) get_bloginfo( 'description' );
	}

	/** Ghi đè toàn bộ hoặc một phần cài đặt (dùng cho dữ liệu mẫu). */
	public static function update( array $values ): void {
		$saved = get_option( self::OPTION, [] );
		update_option( self::OPTION, array_merge( is_array( $saved ) ? $saved : [], $values ) );
		self::flush();
	}

	public static function flush(): void {
		self::$cache = null;
	}

	/** Link gọi điện; không truyền số thì dùng số điện thoại chung. */
	public static function phone_href( string $phone = '' ): string {
		return 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ?: self::text( 'hotline' ) );
	}

	/** Link chat Zalo; không truyền số thì dùng số Zalo chung, rồi tới số điện thoại. */
	public static function zalo_url( string $phone = '' ): string {
		$zalo = preg_replace( '/\D/', '', $phone ?: self::text( 'zalo' ) ?: self::text( 'hotline' ) );

		return '' !== $zalo ? 'https://zalo.me/' . $zalo : '';
	}

	/** Có nút Đặt lịch hẹn (nhãn không để trống) thì mọi trang đều cần popup và form.js. */
	public static function has_booking(): bool {
		return '' !== self::text( 'support_booking_label' );
	}

	/** Email nhận yêu cầu tư vấn; trống thì dùng email quản trị. @return list<string> */
	public static function lead_emails(): array {
		$emails = array_values( array_filter( self::lines( 'lead_emails' ), 'is_email' ) );

		return $emails ?: [ (string) get_option( 'admin_email' ) ];
	}
}
