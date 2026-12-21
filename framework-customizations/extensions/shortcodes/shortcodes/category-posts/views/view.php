<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$category_id = 0;
$segment_id = 0;
$location_id = 0;

if ( ! empty( $atts['category'] ) ) {
	$category_id = $atts['category'][0];
}
if ( ! empty( $atts['segment'] ) ) {
	$segment_id = $atts['segment'][0];
}
if ( ! empty( $atts['location'] ) ) {
	$location_id = $atts['location'][0];
}

$category = get_category($category_id);
$segment = get_term_by('term_id',$segment_id,'segment');

$exclude = ( ! empty( $atts['category_exclude'] ) )?array_map('absint', $atts['category_exclude']):[];

$number = !empty($atts['number']) ? intval($atts['number']) : 8;

$current_id = (is_page()||is_single())?get_the_ID():0;

?>
<div class="fw-category-posts">
<?php
	
	$args = [
		'post_type' => 'post',
		'posts_per_page' => $number,
		//'paged' => 1,
		'post_status' => 'publish'
	];

	if(!is_wp_error($category) && $category) {
		$args['cat'] = $category->term_id;
	}

	if(!is_wp_error($segment) && $segment) {
		$args['tax_query'] = [
			'segment' => [
				'taxonomy' => 'segment',
				'field' => 'term_id',
				'terms' => [$segment->term_id]
			]
		];
	}

	if(!empty($exclude)) {
		$args['category__not_in'] = $exclude;
	}

	if($current_id) {
		$args['post__not_in'] = [$current_id];
	}

	$query = new \WP_Query($args);//debug($query);

	\HomeViet\Template_Tags::exteriors($query, $location_id);

	?>
</div>
