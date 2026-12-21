<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * View shortcode page builder furnitures – dùng chung template-parts/product/shortcode.php.
 *
 * @var array $atts
 */
get_template_part( 'template-parts/product/shortcode', null, array( 'type' => 'furniture', 'atts' => $atts ) );
