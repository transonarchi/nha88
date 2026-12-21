<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

if(!empty($atts['partners'])) {
?>
<div class="fw-shortcode-partners">
	<div class="partners-header d-flex flex-wrap flex-column flex-sm-row align-items-sm-end justify-content-sm-between parallax-content" data-parallax="parallax">
		<h2 class="partners-heading section-title m-0 p-0"><?=nl2br(esc_html($atts['heading']))?></h2>
		<div class="partners-nav justify-content-center">
			<div class="button-prev">Preview</div>
			<div class="button-next">Next</div>
		</div>
	</div>
	<div class="partners-slider position-relative parallax-content" data-parallax="parallax">
		<div class="partners-carousel swiper">
			<div class="swiper-wrapper">
			<?php
			foreach($atts['partners'] as $key => $value) {
				?>
				<div class="swiper-slide">
					<div class="partners-card">
						<div class="partners-card-header">
						<?php
						if($value['image']) {
							//echo wp_get_attachment_image( $value['image']['attachment_id'], 'medium_large', false, ['alt'=>esc_attr($value['title'])] );
							echo fw_get_attachment_image( $value['image'], 'medium_large', false, ['alt'=>esc_attr($value['title'])] );
						}
						?>
						</div>
					</div>
				</div>
				<?php
			}
			?>
			</div>
		</div>
	</div>
</div>
<?php
}