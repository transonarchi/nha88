<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

if ( ! empty( $atts['html'] ) ) {
?>
<div class="fw-shortcode-html parallax-content" data-parallax="parallax">
<?php echo $atts['html']; ?>
</div>
<?php
}

