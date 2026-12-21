<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */
if(!empty($atts['image'])) {
	?>
	<div class="fw-shortcode-panorama parallax-content" data-parallax="parallax">
		<div class="panorama-container" style="padding-bottom:<?php echo esc_attr($atts['ratio']); ?>%;">
			<div class="panorama-viewer" data-src="<?=esc_url(wp_get_attachment_image_url( $atts['image']['attachment_id'], 'full' ))?>"></div>
		</div>
	</div>
	<?php
}
