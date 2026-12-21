<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$portfolio_cat_id = 0;

if ( ! empty( $atts['cat'] ) ) {
	$portfolio_cat_id = $atts['cat'][0];
}

$portfolio_cat = get_term($portfolio_cat_id, 'portfolio_cat');

// Option trong options.php tên 'cat_exclude' (trước đây view đọc nhầm 'portfolio_cat_exclude' nên loại trừ không có tác dụng)
$exclude = ( ! empty( $atts['cat_exclude'] ) )?array_map('absint', $atts['cat_exclude']):[];

$per_page = !empty($atts['per_page']) ? intval($atts['per_page']) : 8;

$current_id = (is_singular('portfolio'))?get_the_ID():0;

?>
<div class="fw-shortcode-portfolios">
<?php
	$args = [
		'post_type' => 'portfolio',
		'posts_per_page' => $per_page,
		'paged' => 1,
		'post_status' => 'publish'
	];

	$tax_query = [];

	if(!is_wp_error($portfolio_cat) && $portfolio_cat) {
		$tax_query['portfolio_cat'] = [
			'taxonomy' => 'portfolio_cat',
			'field' => 'term_id',
			'terms' => [$portfolio_cat->term_id]
		];
	}

	if(!empty($exclude)) {
		$tax_query['portfolio_cat_not_in'] = [
			'taxonomy' => 'portfolio_cat',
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
	$url = fw_get_db_settings_option('portfolio_url', '');

	\HomeViet\Template_Tags::portfolios($query, $url);

	?>
</div>
