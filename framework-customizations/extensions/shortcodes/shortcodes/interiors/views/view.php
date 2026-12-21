<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$interior_cat_id = 0;
$location_id = 0;

if ( ! empty( $atts['interior_cat'] ) ) {
	$interior_cat_id = $atts['interior_cat'][0];
}

$interior_cat = get_term($interior_cat_id, 'interior_cat');

if ( ! empty( $atts['location'] ) ) {
	$location_id = $atts['location'][0];
}

$location = get_term($location_id, 'location');

$exclude = ( ! empty( $atts['interior_cat_exclude'] ) )?array_map('absint', $atts['interior_cat_exclude']):[];

$html_id = '';
if ( ! empty( $atts['html_id'] ) ) {
	$html_id = ' id="' . sanitize_html_class($atts['html_id']) . '"';
}

$number = !empty($atts['number']) ? intval($atts['number']) : 8;
$title = !empty($atts['title']) ? $atts['title'] : '';

$current_id = (is_singular('interior'))?get_the_ID():0;

?>
<div<?=$html_id?> class="fw-shortcode-interiors">
<?php
	if(!empty($title)) {
		?>
		<div class="heading"><?php echo do_shortcode( wp_kses_post($title) ); ?></div>
		<?php
	}
	
	$args = [
		'post_type' => 'interior',
		'posts_per_page' => $number,
		//'paged' => 1,
		'post_status' => 'publish'
	];

	$tax_query = [];

	if(!is_wp_error($interior_cat) && $interior_cat) {
		$tax_query['interior_cat'] = [
			'taxonomy' => 'interior_cat',
			'field' => 'term_id',
			'terms' => [$interior_cat->term_id]
		];
	}

	if(!is_wp_error($location) && $location) {
		$tax_query['location'] = [
			'taxonomy' => 'location',
			'field' => 'term_id',
			'terms' => [$location->term_id]
		];
	}

	if(!empty($exclude)) {
		$tax_query['interior_cat_not_in'] = [
			'taxonomy' => 'interior_cat',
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

	\HomeViet\Template_Tags::interiors($query);


	?>
</div>
