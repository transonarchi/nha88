<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}


if ( 'space' === $atts['style']['ruler_type'] ):
?>
	<div class="fw-shortcode-gap fw-gap-space" style="height: <?php echo (int) $atts['style']['space']['height']; ?>px;"></div>
<?php
elseif ( 'responsive' === $atts['style']['ruler_type'] ):
?>
	<div class="fw-shortcode-gap fw-gap-responsive" style="height: clamp(<?=floatval($atts['style']['responsive']['min'])?>px, <?=floatval($atts['style']['responsive']['preferred_vw'])?>vw + <?=floatval($atts['style']['responsive']['preferred_step'])?>px, <?=floatval($atts['style']['responsive']['max'])?>px);"></div>
<?php
endif;