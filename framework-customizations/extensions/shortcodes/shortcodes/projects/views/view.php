<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$project_cat_id = 0;

if ( ! empty( $atts['cat'] ) ) {
	$project_cat_id = $atts['cat'][0];
}

$project_cat = get_term($project_cat_id, 'project_cat');

// Option trong options.php tên 'cat_exclude' (trước đây view đọc nhầm 'project_cat_exclude' nên loại trừ không có tác dụng)
$exclude = ( ! empty( $atts['cat_exclude'] ) )?array_map('absint', $atts['cat_exclude']):[];

$per_page = !empty($atts['per_page']) ? intval($atts['per_page']) : 8;

$current_id = (is_singular('project'))?get_the_ID():0;

?>
<div class="fw-shortcode-projects">
<?php
	$args = [
		'post_type' => 'project',
		'posts_per_page' => $per_page,
		'paged' => 1,
		'post_status' => 'publish'
	];

	$tax_query = [];

	if(!is_wp_error($project_cat) && $project_cat) {
		$tax_query['project_cat'] = [
			'taxonomy' => 'project_cat',
			'field' => 'term_id',
			'terms' => [$project_cat->term_id]
		];
	}

	if(!empty($exclude)) {
		$tax_query['project_cat_not_in'] = [
			'taxonomy' => 'project_cat',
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

	\HomeViet\Template_Tags::projects($query);

	?>
</div>
