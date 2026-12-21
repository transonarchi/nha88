<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * View shortcode page builder banans – dùng chung template-parts/product/shortcode.php.
 *
 * @var array $atts
 */
get_template_part( 'template-parts/product/shortcode', null, array( 'type' => 'banan', 'atts' => $atts ) );
