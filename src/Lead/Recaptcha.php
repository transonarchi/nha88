<?php
declare(strict_types=1);

namespace Nha88\Lead;

use Nha88\Core\Settings;

/**
 * Xác minh token reCAPTCHA v3.
 * Chưa nhập secret key: TỪ CHỐI (tránh mở toang form cho spam mà không ai biết) và cảnh báo trong admin.
 * Máy local chưa có key muốn gửi thử: define( 'NHA88_RECAPTCHA_STRICT', false ); trong wp-config.php.
 */
final class Recaptcha {

	public static function is_configured(): bool {
		return '' !== Settings::text( 'recaptcha_site' ) && '' !== Settings::text( 'recaptcha_secret' );
	}

	public static function verify( string $token, string $action ): bool {
		if ( ! self::is_configured() ) {
			return defined( 'NHA88_RECAPTCHA_STRICT' ) && ! NHA88_RECAPTCHA_STRICT;
		}

		$token = trim( $token );

		if ( '' === $token || strlen( $token ) > 4000 ) {
			return false;
		}

		$response = wp_remote_post(
			'https://www.google.com/recaptcha/api/siteverify',
			[
				'timeout' => 8,
				'body'    => [ 'secret' => Settings::text( 'recaptcha_secret' ), 'response' => $token ],
			]
		);

		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			return false;
		}

		$result = json_decode( (string) wp_remote_retrieve_body( $response ), true );
		$score  = (float) ( Settings::get( 'recaptcha_score' ) ?: 0.5 );

		return is_array( $result )
			&& ! empty( $result['success'] )
			&& isset( $result['score'] ) && (float) $result['score'] >= $score
			&& ( $result['action'] ?? '' ) === $action;
	}
}
