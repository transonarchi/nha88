<?php
declare(strict_types=1);

namespace Nha88\Support;

/** Thông tin request của khách. */
final class Request {

	/**
	 * IP khách. Chỉ tin REMOTE_ADDR (header X-Forwarded-For giả được); LiteSpeed trên AZDIGI đã đặt đúng.
	 * Đổi bằng filter nha88/client_ip nếu sau này đặt sau Cloudflare.
	 */
	public static function ip(): string {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( (string) $_SERVER['REMOTE_ADDR'] ) ) : '';
		$ip = (string) apply_filters( 'nha88/client_ip', $ip );

		return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '';
	}

	/** Số trang trong ?trang=, ít nhất 1. */
	public static function page(): int {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- tham số công khai, chỉ đọc.
		return isset( $_GET['trang'] ) && is_string( $_GET['trang'] ) ? max( 1, absint( $_GET['trang'] ) ) : 1;
	}

	/** Từ khoá tìm dự án trong ?tim=. */
	public static function keyword(): string {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return isset( $_GET['tim'] ) && is_string( $_GET['tim'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_GET['tim'] ) ), 0, 100 ) : '';
	}

	public static function user_agent(): string {
		return isset( $_SERVER['HTTP_USER_AGENT'] ) ? mb_substr( sanitize_text_field( wp_unslash( (string) $_SERVER['HTTP_USER_AGENT'] ) ), 0, 500 ) : '';
	}

	/** Nguồn truy cập đọc từ UTM trong link trang, hoặc từ referrer. */
	public static function source( string $page_url, string $referrer ): string {
		$query = [];
		wp_parse_str( (string) wp_parse_url( $page_url, PHP_URL_QUERY ), $query );

		$query = array_filter( $query, 'is_string' );

		if ( ! empty( $query['utm_source'] ) ) {
			return mb_substr( sanitize_text_field( $query['utm_source'] ) . ( empty( $query['utm_medium'] ) ? '' : ' / ' . sanitize_text_field( $query['utm_medium'] ) ), 0, 100 );
		}

		if ( ! empty( $query['gclid'] ) ) {
			return 'google / cpc';
		}

		if ( ! empty( $query['fbclid'] ) ) {
			return 'facebook';
		}

		$host = (string) wp_parse_url( $referrer, PHP_URL_HOST );

		if ( '' === $host || (string) wp_parse_url( home_url(), PHP_URL_HOST ) === $host ) {
			return 'trực tiếp';
		}

		foreach ( [ 'google' => 'google', 'facebook' => 'facebook', 'fb.' => 'facebook', 'zalo' => 'zalo', 'bing' => 'bing', 'coccoc' => 'coccoc', 'tiktok' => 'tiktok', 'youtube' => 'youtube' ] as $needle => $name ) {
			if ( str_contains( $host, $needle ) ) {
				return $name;
			}
		}

		return mb_substr( $host, 0, 100 );
	}
}
