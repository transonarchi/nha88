<?php
/**
 * Theme Nha88: điểm khởi động duy nhất.
 * Toàn bộ code nằm trong src/ (namespace Nha88, autoload PSR-4).
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

define( 'NHA88_VERSION', '1.0.0' );
define( 'NHA88_DIR', get_template_directory() );
define( 'NHA88_URI', get_template_directory_uri() );

if ( version_compare( PHP_VERSION, '8.1', '<' ) ) {
	add_action(
		'admin_notices',
		static function (): void {
			echo '<div class="notice notice-error"><p>Theme Nha88 cần PHP 8.1 trở lên.</p></div>';
		}
	);
	return;
}

require_once NHA88_DIR . '/src/Autoloader.php';
Nha88\Autoloader::register( 'Nha88\\', NHA88_DIR . '/src' );

( new Nha88\Theme() )->boot();
