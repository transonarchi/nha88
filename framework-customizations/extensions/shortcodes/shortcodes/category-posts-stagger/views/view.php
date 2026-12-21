<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 *
 * Render lại CHÍNH view của [category_posts] với cùng atts lọc bài,
 * chỉ bọc thêm .hv-stagger để CSS đổi bố cục. Card, popup, "Xem thêm" giữ nguyên.
 */

$source    = fw_ext( 'shortcodes' ) ? fw_ext( 'shortcodes' )->get_shortcode( 'category_posts' ) : null;
$view_file = $source ? $source->locate_path( '/views/view.php' ) : false;
if ( ! $view_file ) {
	return;
}

$columns = (string) fw_akg( 'columns', $atts, '3' );
if ( ! in_array( $columns, array( '3', '4' ), true ) ) {
	$columns = '3';
}

$stagger = (string) fw_akg( 'stagger', $atts, 'normal' );
if ( ! in_array( $stagger, array( 'soft', 'normal', 'strong' ), true ) ) {
	$stagger = 'normal';
}

// Bỏ option bố cục, phần còn lại đúng cấu trúc $atts của category-posts
$post_atts = $atts;
unset( $post_atts['columns'], $post_atts['stagger'] );
?>
<div class="hv-stagger hv-stagger--cols-<?php echo esc_attr( $columns ); ?> hv-stagger--<?php echo esc_attr( $stagger ); ?>">
	<?php
	echo fw_render_view( $view_file, array( // phpcs:ignore WordPress.Security.EscapeOutput -- view category-posts tự escape
		'atts'    => $post_atts,
		'content' => null,
		'tag'     => 'category_posts',
	) );
	?>
</div>
