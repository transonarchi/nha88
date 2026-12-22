<?php
declare(strict_types=1);

namespace Nha88\Lead;

use Nha88\Model\Design;
use Nha88\Model\Project;
use Nha88\Support\Phone;
use Nha88\Support\Request;

/**
 * Dữ liệu một yêu cầu tư vấn đã làm sạch. Tên dự án, loại căn hộ, phong cách server tự lấy theo ID, không tin chữ client gửi.
 */
final class LeadRequest {

	/** Giá trị ô ẩn `type` của popup đặt lịch hẹn. */
	public const TYPE_BOOKING = 'dat-lich';

	private function __construct(
		public readonly string $name,
		public readonly string $phone,
		public readonly int $project_id,
		public readonly string $project_name,
		public readonly int $design_id,
		public readonly string $design_title,
		public readonly string $style_name,
		public readonly string $context,
		public readonly string $note,
		public readonly string $page_url,
		public readonly string $referrer,
		public readonly string $source,
		public readonly string $ip,
		public readonly string $user_agent,
		public readonly bool $is_booking,
	) {}

	/** Trả null nếu số điện thoại không hợp lệ. */
	public static function from_rest( \WP_REST_Request $request ): ?self {
		$raw  = static function ( string $key ) use ( $request ): string {
			$value = $request->get_param( $key );

			return is_scalar( $value ) ? (string) $value : '';
		};
		$text = static fn ( string $key, int $max = 200 ): string => mb_substr( sanitize_text_field( $raw( $key ) ), 0, $max );
		// Không dùng sanitize_text_field cho URL: hàm này xoá các đoạn %XX (dấu cách, tiếng Việt trong utm).
		$url  = static fn ( string $key ): string => esc_url_raw( mb_substr( trim( $raw( $key ) ), 0, 1000 ), [ 'http', 'https' ] );

		$phone = Phone::normalize( $text( 'phone', 30 ) );

		if ( '' === $phone ) {
			return null;
		}

		$design  = Design::from( absint( $raw( 'design_id' ) ) );
		$project = $design ? $design->project() : Project::from( absint( $raw( 'project_id' ) ) );

		$is_booking = self::TYPE_BOOKING === $raw( 'type' );

		$page_url = $url( 'page_url' );
		$referrer = $url( 'referrer' );

		return new self(
			name: $text( 'name', 100 ),
			phone: $phone,
			project_id: $project?->id() ?? 0,
			project_name: $project?->name() ?? '',
			design_id: $design?->id() ?? 0,
			design_title: $design?->title() ?? '',
			style_name: $design?->variant( absint( $raw( 'style_id' ) ) )?->name ?? '',
			context: $is_booking ? 'Đặt lịch hẹn' : $text( 'context', 200 ),
			note: mb_substr( sanitize_textarea_field( $raw( 'note' ) ), 0, 2000 ),
			page_url: $page_url,
			referrer: $referrer,
			source: Request::source( $page_url, $referrer ),
			ip: Request::ip(),
			user_agent: Request::user_agent(),
			is_booking: $is_booking,
		);
	}

	/** @return array<string, string|int> */
	public function to_row(): array {
		return [
			'name'         => $this->name,
			'phone'        => $this->phone,
			'project_id'   => $this->project_id,
			'project_name' => $this->project_name,
			'design_id'    => $this->design_id,
			'design_title' => $this->design_title,
			'style_name'   => $this->style_name,
			'context'      => $this->context,
			'note'         => $this->note,
			'page_url'     => $this->page_url,
			'referrer'     => $this->referrer,
			'source'       => $this->source,
			'ip'           => $this->ip,
			'user_agent'   => $this->user_agent,
		];
	}
}
