<?php
declare(strict_types=1);

namespace Nha88\Support;

/** Đọc mã video từ các kiểu link YouTube (watch, youtu.be, shorts, embed, live). */
final class Youtube {

	/** Mã video, rỗng nếu không phải link YouTube. */
	public static function id( string $url ): string {
		$host = preg_replace( '/^(www|m|music)\./', '', strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) ) );
		$path = trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' );
		$id   = '';

		if ( 'youtu.be' === $host ) {
			$id = strtok( $path, '/' ) ?: '';
		} elseif ( in_array( $host, [ 'youtube.com', 'youtube-nocookie.com' ], true ) ) {
			$query = [];
			wp_parse_str( (string) wp_parse_url( $url, PHP_URL_QUERY ), $query );
			$id = preg_match( '#^(?:shorts|embed|live|v)/([^/]+)#', $path, $match ) ? $match[1] : ( $query['v'] ?? '' );
		}

		return is_string( $id ) && preg_match( '/^[\w-]{11}$/', $id ) ? $id : '';
	}

	public static function watch_url( string $id ): string {
		return 'https://www.youtube.com/watch?v=' . $id;
	}

	public static function thumbnail_url( string $id ): string {
		return 'https://i.ytimg.com/vi/' . $id . '/hqdefault.jpg';
	}
}
