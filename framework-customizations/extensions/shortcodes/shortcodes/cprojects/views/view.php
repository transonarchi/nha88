<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$cproject_cat_id = 0;

if ( ! empty( $atts['cat'] ) ) {
	$cproject_cat_id = $atts['cat'][0];
}

$cproject_cat = get_term($cproject_cat_id, 'cproject_cat');

// Option trong options.php tên 'cat_exclude' (trước đây view đọc nhầm 'cproject_cat_exclude' nên loại trừ không có tác dụng)
$exclude = ( ! empty( $atts['cat_exclude'] ) )?array_map('absint', $atts['cat_exclude']):[];

$per_page = !empty($atts['per_page']) ? intval($atts['per_page']) : 8;

$current_id = (is_singular('cproject'))?get_the_ID():0;

?>
<div class="fw-shortcode-cprojects">
<?php
	$args = [
		'post_type' => 'cproject',
		'posts_per_page' => $per_page,
		'paged' => 1,
		'post_status' => 'publish'
	];

	$tax_query = [];

	if(!is_wp_error($cproject_cat) && $cproject_cat) {
		$tax_query['cproject_cat'] = [
			'taxonomy' => 'cproject_cat',
			'field' => 'term_id',
			'terms' => [$cproject_cat->term_id]
		];
	}

	if(!empty($exclude)) {
		$tax_query['cproject_cat_not_in'] = [
			'taxonomy' => 'cproject_cat',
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

	\HomeViet\Template_Tags::cprojects($query);

	?>
</div>
