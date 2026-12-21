<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

if(!empty($atts['signatures'])) {
?>
<div class="fw-shortcode-signature position-relative">
	<div class="signature-header position-absolute start-0 end-0 top-0">
		<div class="container-fluid">
			<h2 class="signature-heading section-title parallax-content" data-parallax="parallax"><?=nl2br(esc_html($atts['signature_heading']))?></h2>
		</div>
	</div>
	<div class="signature-slider position-relative parallax-content" data-parallax="parallax">
		<div class="signature-images-wrap position-relative">
			<div class="swiper signature-images gradient-top gradient-bottom">
				<div class="swiper-wrapper">
					<?php
					foreach($atts['signatures'] as $key => $value) {
						?>
						<div class="swiper-slide">
							<?php //echo wp_get_attachment_image( $value['image']['attachment_id'], 'full', false, ['alt'=>esc_attr($value['heading'])] ); ?>
							<?php echo fw_get_attachment_image( $value['image'], 'full', false, ['alt'=>esc_attr($value['heading'])] ); ?>
						</div>
						<?php
					}
					?>
				</div>
			</div>
		</div>
		<div class="signature-captions-wrap">
			<div class="container-fluid">
				<div class="swiper signature-captions overflow-hidden">
					<div class="swiper-wrapper">
						<?php
						foreach($atts['signatures'] as $key => $value) {
							?>
							<div class="swiper-slide"><h3 class="p-0 m-0 signature-caption"><?=esc_html($value['heading'])?></h3></div>
							<?php
						}
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php
}