<?php
declare(strict_types=1);

namespace Nha88\Frontend;

use Nha88\Contracts\Service;
use Nha88\Core\Settings;

/** In mã chèn (Analytics, Pixel…) nhập ở Cài đặt theme > Mã chèn. Chỉ người có quyền unfiltered_html lưu được ô này. */
final class CustomCode implements Service {

	public function register(): void {
		add_action( 'wp_head', static fn () => self::output( 'head_code' ), 99 );
		add_action( 'wp_footer', static fn () => self::output( 'footer_code' ), 99 );
	}

	private static function output( string $key ): void {
		$code = Settings::text( $key );

		if ( '' !== trim( $code ) ) {
			echo "\n" . $code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- mã do quản trị viên nhập.
		}
	}
}
