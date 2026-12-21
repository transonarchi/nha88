<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$post_type = !empty($atts['post_type']) ? $atts['post_type'] : 'post';

$locations = get_terms([
	'taxonomy' => 'location',
	'hide_empty' => true,
	'orderby' => 'count',
	'order' => 'DESC'
]);

if($locations) {
?>
<div class="fw-location-post-links">
	<div class="d-flex justify-content-center flex-wrap">
	<?php
	foreach ($locations as $location) {
		$args = [
			'post_type' => $post_type,
			'posts_per_page' => 1,
			'post_status' => 'publish',
			'tax_query' => [
				'loc' => [
					'taxonomy' => 'location',
					'field' => 'term_id',
					'terms' => [$location->term_id]
				]
			]
		];

		$query = new WP_Query($args);

		if($query->have_posts()) {
			?>
			<a class="d-block position-relative popup py-1 px-3" href="<?=esc_url(get_term_link( $location, $location->taxonomy ))?>"><?=esc_html($location->name)?></a>
			<?php
		}

	}
	?>
	</div>
</div>
<?php
}
