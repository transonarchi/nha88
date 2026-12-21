<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

if(!empty($atts['awards'])) {
	$ratio = isset($atts['ratio'])?floatval($atts['ratio']):100;
?>
<div class="fw-shortcode-awards">
	<div class="awards-header d-flex flex-wrap flex-column flex-sm-row align-items-sm-end justify-content-sm-between">
		<h2 class="awards-heading section-title m-0 p-0 parallax-content" data-parallax="parallax"><?=nl2br(esc_html($atts['heading']))?></h2>
		<div class="awards-nav justify-content-center parallax-content" data-parallax="parallax">
			<div class="button-prev">Preview</div>
			<div class="button-next">Next</div>
		</div>
	</div>
	<div class="awards-slider position-relative parallax-content" data-parallax="parallax">
		<div class="awards-carousel swiper">
			<div class="swiper-wrapper">
			<?php
			foreach($atts['awards'] as $key => $value) {
				?>
				<div class="swiper-slide">
					<div class="awards-card">
						<div class="awards-card-header" style="--award-image-ratio:<?=$ratio?>%;">
						<?php
						if($value['image']) {
							//echo wp_get_attachment_image( $value['image']['attachment_id'], 'medium_large', false, [] );
							echo fw_get_attachment_image( $value['image'], 'medium_large', false, [] );
						}
						?>
						</div>
						<div class="awards-card-body">
							<h3 class="awards-card-title m-0 p-0 fw-bold">
							<?php
							if($value['url']) {
								?>
								<a href="<?=esc_url($value['url'])?>" class="d-flex align-items-center justify-content-center popup">
									<span class="d-block"><?=esc_html($value['title']);?></span>
									<span class="dashicons dashicons-arrow-right-alt2"></span>
									<span class="dashicons dashicons-arrow-right-alt2"></span>
									<span class="dashicons dashicons-arrow-right-alt2"></span>
								</a>
								<?php
							} else {
								echo esc_html($value['title']);
							}
							?>
							</h3>
							<?php
							if(isset($value['note']) && $value['note']) {
								?>
								<div class="note text-secondary"><?=esc_html($value['note'])?></div>
								<?php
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