<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

?>
<div class="fw-shortcode-social">
	<div class="container-fluid">
	<div class="social-heading-wrap d-flex flex-wrap flex-column flex-sm-row align-items-sm-end justify-content-sm-between parallax-content" data-parallax="parallax">
		<h2 class="social-heading section-title m-0 p-0"><?=nl2br(esc_html($atts['heading']))?></h2>
		<div class="social-nav mb-3">
		<?php
		if($atts['button_url']) {
			?>
			<a href="<?=esc_url($atts['button_url'])?>" class="social-button button button-capsule button-outline popup"><?=esc_html($atts['button_title'])?></a>
			<?php
		}
		?>
		</div>
	</div>
	<div class="social-body">
	<?php
	if($atts['social_items']) {
		?>
		<div class="social-masonry row g-4">
		<?php
		foreach($atts['social_items'] as $key => $value) {
			$src_full = wp_get_attachment_image_src( $value['attachment_id'], 'full' );
			$caption = sanitize_url(wp_get_attachment_caption( $value['attachment_id'] ));
			?>
			<div class="col-6 col-md-3 parallax-content" data-parallax="parallax">
				<a class="social-item d-block" style="<?php echo ($caption) ? '' : 'cursor: default;'; ?>" href="<?php echo ($caption) ? $caption : 'javascript:;'; ?>">
					<?php
					echo fw_get_attachment_image( $value, 'large', '' );
					?>
				</a>
			</div>
			<?php
		}
		?>
		</div>
		<?php
	}
	?>
	</div>
	</div>
</div>
<?php
