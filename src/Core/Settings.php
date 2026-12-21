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
			'brand_name'      => 'HOME VIỆT',
			'brand_tagline'   => 'Nội thất chung cư',
			'logo'            => 0,
			'hotline'         => '',
			'zalo'            => '',
			'email'           => '',
			'address'         => '',
			'facebook'        => '',
			'youtube'         => '',
			'footer_about'    => 'Thiết kế và thi công nội thất trọn gói cho căn hộ chung cư. Có sẵn phương án theo đúng mặt bằng từng tòa.',
			// Trang chủ
			'hero_image'      => 0,
			'hero_eyebrow'    => 'Thiết kế & thi công nội thất chung cư',
			'hero_title'      => 'Nội thất vừa khít mặt bằng căn hộ của bạn',
			'hero_lead'       => 'Chọn dự án và tòa đang ở, xem ngay các phương án thiết kế làm sẵn cho đúng căn đó.',
			'stats'           => [],
			'steps'           => [],
			'testimonials'    => [],
			'cta_title'       => 'Nhận phương án & báo giá cho căn hộ của bạn',
			'cta_text'        => 'Gửi tên dự án và mã căn, kiến trúc sư sẽ gửi phương án phù hợp kèm dự toán chi phí.',
			'cta_points'      => "Có sẵn thiết kế theo mặt bằng từng tòa\nBáo giá chi tiết từng hạng mục, không phát sinh\nXưởng sản xuất riêng, bảo hành 24 tháng",
			// Báo giá
			'packages'        => [],
			'quote_note'      => 'Đơn giá tham khảo, chưa gồm thiết bị điện tử và đồ trang trí rời.',
			// Form & chống spam
			'lead_emails'     => '',
			'recaptcha_site'  => '',
			'recaptcha_secret' => '',
			'recaptcha_score' => 0.5,
			'form_success'    => 'Đã nhận yêu cầu. Chúng tôi sẽ liên hệ lại sớm nhất!',
			// Mã chèn
			'head_code'       => '',
			'footer_code'     => '',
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

	/** Ghi đè toàn bộ hoặc một phần cài đặt (dùng cho dữ liệu mẫu). */
	public static function update( array $values ): void {
		$saved = get_option( self::OPTION, [] );
		update_option( self::OPTION, array_merge( is_array( $saved ) ? $saved : [], $values ) );
		self::flush();
	}

	public static function flush(): void {
		self::$cache = null;
	}

	public static function phone_href(): string {
		return 'tel:' . preg_replace( '/[^0-9+]/', '', self::text( 'hotline' ) );
	}

	public static function zalo_url(): string {
		$zalo = preg_replace( '/\D/', '', self::text( 'zalo' ) ?: self::text( 'hotline' ) );

		return '' !== $zalo ? 'https://zalo.me/' . $zalo : '';
	}

	/** Email nhận yêu cầu tư vấn; trống thì dùng email quản trị. @return list<string> */
	public static function lead_emails(): array {
		$emails = array_values( array_filter( self::lines( 'lead_emails' ), 'is_email' ) );

		return $emails ?: [ (string) get_option( 'admin_email' ) ];
	}
}
