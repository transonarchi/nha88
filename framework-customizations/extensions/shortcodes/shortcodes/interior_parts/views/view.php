<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$interior_part_cat_id = 0;

if ( ! empty( $atts['cat'] ) ) {
	$interior_part_cat_id = $atts['cat'][0];
}

$interior_part_cat = get_term($interior_part_cat_id, 'interior_part_cat');

// Option trong options.php tên 'cat_exclude' (trước đây view đọc nhầm 'interior_part_cat_exclude' nên loại trừ không có tác dụng)
$exclude = ( ! empty( $atts['cat_exclude'] ) )?array_map('absint', $atts['cat_exclude']):[];

$per_page = !empty($atts['per_page']) ? intval($atts['per_page']) : 8;

$current_id = (is_singular('interior_part'))?get_the_ID():0;

?>
<div class="fw-shortcode-interior_parts">
<?php
	$args = [
		'post_type' => 'interior_part',
		'posts_per_page' => $per_page,
		'paged' => 1,
		'post_status' => 'publish'
	];

	$tax_query = [];

	if(!is_wp_error($interior_part_cat) && $interior_part_cat) {
		$tax_query['interior_part_cat'] = [
			'taxonomy' => 'interior_part_cat',
			'field' => 'term_id',
			'terms' => [$interior_part_cat->term_id]
		];
	}

	if(!empty($exclude)) {
		$tax_query['interior_part_cat_not_in'] = [
			'taxonomy' => 'interior_part_cat',
			'field' => 'term_id',
			'terms' => $exclude,
			'operator' => 'NOT IN',
		];
	}

	if($tax_query) {
		$args['tax_query'] = $tax_query;
	}

	if($current_id) {
		$args['post__not_in'] = [$current_id];
	}

	$query = new \WP_Query($args);

	//debug($query);
	$url = fw_get_db_settings_option('interior_part_url', '');

	\HomeViet\Template_Tags::interior_parts($query, $url);

	?>
</div>
