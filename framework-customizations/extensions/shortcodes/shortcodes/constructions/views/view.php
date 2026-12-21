<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$construction_cat_id = 0;
$location_id = 0;

if ( ! empty( $atts['construction_cat'] ) ) {
	$construction_cat_id = $atts['construction_cat'][0];
}

$construction_cat = get_term($construction_cat_id, 'construction_cat');

if ( ! empty( $atts['location'] ) ) {
	$location_id = $atts['location'][0];
}

$location = get_term($location_id, 'location');

$exclude = ( ! empty( $atts['construction_cat_exclude'] ) )?array_map('absint', $atts['construction_cat_exclude']):[];

$html_id = '';
if ( ! empty( $atts['html_id'] ) ) {
	$html_id = ' id="' . sanitize_html_class($atts['html_id']) . '"';
}

$number = !empty($atts['number']) ? intval($atts['number']) : 8;
$title = !empty($atts['title']) ? $atts['title'] : '';

$current_id = (is_singular('construction'))?get_the_ID():0;

?>
<div<?=$html_id?> class="fw-shortcode-constructions">
<?php
	if(!empty($title)) {
		?>
		<div class="heading"><?php echo do_shortcode( wp_kses_post($title) ); ?></div>
		<?php
	}
	
	$args = [
		'post_type' => 'construction',
		'posts_per_page' => $number,
		//'paged' => 1,
		'post_status' => 'publish'
	];

	$tax_query = [];

	if(!is_wp_error($construction_cat) && $construction_cat) {
		$tax_query['construction_cat'] = [
			'taxonomy' => 'construction_cat',
			'field' => 'term_id',
			'terms' => [$construction_cat->term_id]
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
		$tax_query['construction_cat_not_in'] = [
			'taxonomy' => 'construction_cat',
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

	\HomeViet\Template_Tags::constructions($query);

	?>
</div>
