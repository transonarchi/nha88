<?php
declare(strict_types=1);

namespace Nha88\Lead;

/** Honeypot, giới hạn số lần gửi theo IP, chống gửi trùng. */
final class SpamGuard {

	/** Nhiều khách chung một IP (wifi tòa nhà, 4G) nên để rộng; đếm lại từ đầu mỗi giờ. */
	public const RATE_LIMIT_MAX    = 20;
	public const RATE_LIMIT_WINDOW = HOUR_IN_SECONDS;
	public const DUPLICATE_WINDOW  = 5 * MINUTE_IN_SECONDS;

	/** Ô "website" ẩn với người, bot tự điền. */
	public static function is_bot( mixed $honeypot ): bool {
		return is_scalar( $honeypot ) ? '' !== trim( (string) $honeypot ) : null !== $honeypot;
	}

	public static function is_rate_limited( string $ip ): bool {
		return '' !== $ip && (int) get_transient( self::rate_key( $ip ) ) >= self::RATE_LIMIT_MAX;
	}

	public static function hit( string $ip ): void {
		if ( '' === $ip ) {
			return;
		}

		$key = self::rate_key( $ip );
		set_transient( $key, (int) get_transient( $key ) + 1, self::RATE_LIMIT_WINDOW );
	}

	/** Cùng SĐT + cùng loại căn + cùng nội dung trong 5 phút: coi là gửi lại, không lưu/gửi mail thêm. */
	public static function is_duplicate( LeadRequest $lead ): bool {
		return (bool) get_transient( self::dup_key( $lead ) );
	}

	public static function remember( LeadRequest $lead ): void {
		set_transient( self::dup_key( $lead ), 1, self::DUPLICATE_WINDOW );
	}

	private static function rate_key( string $ip ): string {
		return 'nha88_lead_rate_' . md5( $ip ) . '_' . intdiv( time(), self::RATE_LIMIT_WINDOW );
	}

	private static function dup_key( LeadRequest $lead ): string {
		return 'nha88_lead_dup_' . md5( $lead->phone . '|' . $lead->project_id . '|' . $lead->design_id . '|' . $lead->style_name . '|' . $lead->context . '|' . $lead->note );
	}
}
