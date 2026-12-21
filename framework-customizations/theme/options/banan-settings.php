<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Theme Settings → tab "Bàn ăn". Dùng bộ cài đặt chung của nhóm sản phẩm (includes/product-type-settings.php).
 */
require_once __DIR__ . '/includes/product-type-settings.php';

$options = hv_product_type_settings_options( 'banan', 'Bàn ăn' );
