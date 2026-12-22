<?php
declare(strict_types=1);

namespace Nha88\Support;

/** Lấy link nhúng Google Maps từ mã <iframe> hoặc link anh dán vào Cài đặt theme. */
final class MapEmbed {

	/** Chỉ nhận bản đồ nhúng của Google; thứ khác trả về rỗng. */
	public static function url( mixed $raw ): string {
		$raw = is_scalar( $raw ) ? trim( (string) $raw ) : '';

		if ( preg_match( '/\ssrc=["\']([^"\']+)["\']/i', $raw, $match ) ) {
			$raw = html_entity_decode( $match[1] );
		}

		$is_google = preg_match( '#^https://(www\.|maps\.)?google\.com(\.vn)?/maps#i', $raw );
		$is_embed  = str_contains( $raw, '/maps/embed' ) || str_contains( $raw, 'output=embed' );

		return $is_google && $is_embed ? esc_url_raw( $raw ) : '';
	}
}
