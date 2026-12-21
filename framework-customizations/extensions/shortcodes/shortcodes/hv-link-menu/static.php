<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Unyson tự include file này khi trang có [hv_link_menu] hoặc lúc render shortcode.
 * Chỉ có CSS, không cần JS: mỗi link là thẻ <a> bình thường.
 */

$hv_lm_dir = fw_get_template_customizations_directory( '/extensions/shortcodes/shortcodes/hv-link-menu' );
$hv_lm_uri = fw_get_template_customizations_directory_uri( '/extensions/shortcodes/shortcodes/hv-link-menu' );

wp_enqueue_style(
	'hv-link-menu',
	$hv_lm_uri . '/static/css/styles.css',
	array( 'bootstrap' ),
	filemtime( $hv_lm_dir . '/static/css/styles.css' ) // sửa CSS là trình duyệt tải bản mới
);
