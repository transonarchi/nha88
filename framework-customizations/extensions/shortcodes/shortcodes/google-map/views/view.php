<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */


?>
<div class="fw-shortcode-google-map parallax-content" data-parallax="parallax">
	<?php
	if ( ! empty( $atts['html'] ) ) {
		?>
		<div class="map-embed">
		<?php
		echo $atts['html'];
		?>
		</div>
		<?php
	}

	if($atts['map_url'] && $atts['link_text']) {
		?>
		<div class="text-end mt-2">
			<a class="btn btn-sm btn-light fw-bold text-uppercase" href="<?=esc_url($atts['map_url'])?>" target="_blank"><?=esc_html($atts['link_text'])?></a>
		</div>
		<?php
	}
	?>
</div>


