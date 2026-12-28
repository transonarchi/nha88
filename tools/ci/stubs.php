<?php
/** Khai báo giả cho PHPStan: hằng số của theme, hàm của plugin Unyson, WP-CLI. Không chạy trên web. */

define( 'NHA88_VERSION', '' );
define( 'NHA88_DIR', '' );
define( 'NHA88_URI', '' );

/** @return mixed */
function fw() {}

/** @return mixed */
function fw_ext( string $name ) {}

/** @return mixed */
function fw_get_db_post_option( int $post_id, string $option ) {}

function fw_include_file_isolated( string $file ): void {}

final class WP_CLI {
	public static function add_command( string $name, object $command ): void {}

	public static function log( string $message ): void {}

	public static function success( string $message ): void {}
}
