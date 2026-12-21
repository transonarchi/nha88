<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$post_id = 0;


if ( ! empty( $atts['post'] ) ) {
	$post_id = $atts['post'][0];
}

if($post_id) {

	$_images = get_post_meta($post_id, '_images', true);
	if( !is_array($_images) ) $_images = [];

	if(has_post_thumbnail($post_id)) {
		array_unshift($_images, [
			'attachment_id' => get_post_thumbnail_id($post_id),
			'url' => ''
		]);
	}

	if(!empty($_images)) {
		$interval = isset($atts['interval']) ? 1000*absint($atts['interval']) : 5000;
		$autoplay = isset($atts['autoplay']) ? $atts['autoplay'] : 'no';
		$dots = isset($atts['dots']) ? $atts['dots'] : 'no';
		$navs = isset($atts['navs']) ? $atts['navs'] : 'no';
	?>
	<div class="fw-shortcode-post-image-slide parallax-content" data-parallax="parallax">
		<div class="post-image-slide post-image-slide-<?=$post_id?> owl-carousel owl-theme" data-options="<?php echo esc_attr(json_encode(['dots'=>($dots=='yes')?1:0,'navs'=>($navs=='yes')?1:0,'autoplay'=>($autoplay=='yes')?1:0,'autoplayTimeout'=>$interval])); ?>">
		<?php
		foreach ($_images as $key => $value) {
			$src = wp_get_attachment_image_src( $value['attachment_id'], 'full', false );
			?>
			<img class="owl-lazy" data-src="<?php echo esc_url($src[0]); ?>">
			<?php
		}
		?>
		</div>
	</div>
	<?php
	}

}