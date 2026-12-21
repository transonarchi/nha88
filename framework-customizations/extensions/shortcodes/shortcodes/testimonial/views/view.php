<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

if(!empty($atts['testimonials'])) {
?>
<div class="fw-shortcode-testimonial">
	<div class="testimonial-header d-flex flex-wrap flex-column flex-sm-row align-items-sm-end justify-content-sm-between parallax-content" data-parallax="parallax">
		<h2 class="testimonial-heading section-title m-0 p-0"><?=nl2br(esc_html($atts['heading']))?></h2>
		<div class="testimonial-nav justify-content-center">
			<div class="button-prev">Preview</div>
			<div class="button-next">Next</div>
		</div>
	</div>
	<div class="testimonial-slider position-relative parallax-content" data-parallax="parallax">
		<div class="testimonial-carousel swiper">
			<div class="swiper-wrapper">
			<?php
			foreach($atts['testimonials'] as $key => $value) {
				?>
				<div class="swiper-slide">
					<div class="testimonial-card">
						<div class="testimonial-card-header">
							<div class="testimonial-card-user">
								<div class="testimonial-card-author">
									<?=esc_html($value['title'])?>
								</div>
							</div>
							<div class="testimonial-card-info">
								<div class="testimonial-card-rating star-rating star-<?=absint($value['star'])?>"></div>
							</div>
						</div>
						<div class="testimonial-card-body">
							<?=nl2br(esc_html($value['content']))?>
						</div>
						<div class="py-3 d-flex align-items-center">
							<button type="button" class="btn btn-sm btn-outline-light rounded-pill btn-open-modal" data-target="testimonial-modal" data-title="<?=esc_attr($value['title'])?>" data-content="<?=esc_attr(wp_format_content($value['content']))?>">Xem thêm</button>
							<?php
							if(isset($value['audio']) && !empty($value['audio'])) {
							?>
							<audio class="testimonial-audio lazyaudio" preload="none" controls data-src="<?=esc_url($value['audio']['url'])?>"></audio>
							<button type="button" class="testimonial-play-audio border-0 bg-transparent ms-2">🔊</button>
							<button type="button" class="testimonial-pause-audio d-none border-0 bg-transparent ms-2">🔇</button>
							<?php
							}
							?>
						</div>
						<div class="testimonial-card-footer d-flex align-items-end justify-content-end">
						<?php
						if($value['image']) {
							?>
							<div class="avatar rounded me-3 overflow-hidden">
								<?php
								//echo wp_get_attachment_image( $value['image']['attachment_id'], 'thumbnail', false, ['alt'=>esc_attr($value['title'])] );
								echo fw_get_attachment_image( $value['image'], 'thumbnail', false, ['alt'=>esc_attr($value['title'])] );
								?>
							</div>
							<?php
						}
						if($value['url']) {
							?>
							<a href="<?=esc_url($value['url'])?>" class="popup"><span class="dashicons dashicons-arrow-right-alt"></span></a>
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