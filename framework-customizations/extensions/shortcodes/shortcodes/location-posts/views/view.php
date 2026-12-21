<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$categories = [];

if ( ! empty( $atts['categories'] ) ) {
	$categories = $atts['categories'];
}

$number = !empty($atts['number']) ? intval($atts['number']) : 8;

$locations = get_terms([
	'taxonomy' => 'location',
	'hide_empty' => true,
	'orderby' => 'count',
	'order' => 'DESC'
]);

if($locations) {

$tab_id = wp_unique_id('lp');

$posts = [];
?>
<div class="fw-location-posts-carousel">
	<div class="nav-tabs-wrap mb-5 position-relative">
		<ul class="nav nav-tabs d-flex justify-content-center flex-wrap position-relative">
		<?php
		$first = true;
		foreach ($locations as $location) {
			$args = [
				'post_type' => 'post',
				'posts_per_page' => $number,
				'post_status' => 'publish',
				'tax_query' => [
					'loc' => [
						'taxonomy' => 'location',
						'field' => 'term_id',
						'terms' => [$location->term_id]
					]
				]
			];

			if($categories) {
				$args['tax_query']['cate'] = [
					'taxonomy' => 'category',
					'field' => 'term_id',
					'terms' => $categories
				];
			}

			$location_posts = get_posts($args);

			if($location_posts) {
				$posts[$location->slug] = $location_posts;

				$tab_class_prefix = $tab_id.$location->term_id;
				?>
				<li class="nav-item">
					<button class="nav-link <?php echo ($first)?'active':''; ?> position-relative" id="<?=$tab_class_prefix?>-tab" data-bs-toggle="tab" data-bs-target="#<?=$tab_class_prefix?>-tab-pane" type="button"><?=esc_html($location->name)?></button>
				</li>
				<?php
			}
			$first = false;
		}
		?>
		</ul>
		<div class="arrow position-absolute"></div>
	</div>
	<div class="tab-content">
	<?php
	$first = true;
	foreach ($locations as $location) {
		if(isset($posts[$location->slug])) {
			$tab_class_prefix = $tab_id.$location->term_id;
			?>
			<div class="tab-pane fade <?php echo ($first)?'show active':''; ?>" id="<?=$tab_class_prefix?>-tab-pane">
				<div class="location-posts-slider owl-carousel owl-theme">
				<?php
				foreach ($posts[$location->slug] as $post) {
					\FW_Shortcode_Location_Posts::display_post($post);
				}
				?>
				</div>
			</div>
			<?php
			$first = false;
		}
	}
	?>
	</div>
</div>
<?php
}
