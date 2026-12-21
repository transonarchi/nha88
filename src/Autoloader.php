<?php
declare(strict_types=1);

namespace Nha88;

/**
 * Autoload PSR-4 tối giản: Nha88\Lead\LeadController → src/Lead/LeadController.php.
 * Không cần Composer trên server (deploy bằng git archive).
 */
final class Autoloader {

	public static function register( string $prefix, string $base_dir ): void {
		$base_dir = rtrim( $base_dir, '/\\' ) . '/';

		spl_autoload_register(
			static function ( string $class ) use ( $prefix, $base_dir ): void {
				if ( ! str_starts_with( $class, $prefix ) ) {
					return;
				}

				$file = $base_dir . str_replace( '\\', '/', substr( $class, strlen( $prefix ) ) ) . '.php';

				if ( is_file( $file ) ) {
					require_once $file;
				}
			}
		);
	}
}
