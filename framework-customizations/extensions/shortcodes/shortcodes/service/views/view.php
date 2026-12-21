<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

if(!empty($atts['services'])) {
?>
<div class="fw-shortcode-service">
	<h2 class="service-heading section-title parallax-content" data-parallax="parallax"><?=esc_html($atts['service_heading'])?></h2>
	<div class="service-list">
	<?php
	$default_link_label = fw_get_db_settings_option('product_service_ext_link_label', '');
	foreach($atts['services'] as $key => $value) {

		$link_label = ($value['text_link']!='')?$value['text_link']:$default_link_label;
		?>
		<div class="service d-flex flex-column">
			<div class="row g-3 justify-content-between flex-md-row-reverse">
				<div class="col-md-5 parallax-content" data-parallax="parallax">
					<?php
					switch ($value['style']['type']) {
						case 'image':
							if(!empty($value['style']['image']['image'])):
								if($value['url']) {
									echo '<a href="'.esc_url($value['url']).'" class="d-block popup">';
								} else {
									echo '<div class="">';
								}

								echo fw_get_attachment_image( $value['style']['image']['image'], 'medium_large', '', ['alt'=>esc_attr($value['heading'])] );

								if($value['url']) {
									echo '</a>';
								} else {
									echo '</div>';
								}
							
							endif;

							break;
						
						case 'slider':

							if(!empty($value['style']['slider']['images'])):
							?>
							<div class="swiper service-imgs">
								<div class="swiper-wrapper">
									<?php
									foreach ($value['style']['slider']['images'] as $image) {
									?>
									<div class="swiper-slide">
										<?php
										echo fw_get_attachment_image( $image, 'medium_large', '', ['alt'=>esc_attr($value['heading'])] );
										?>
									</div>
									<?php
									}
									?>
								</div>
								<div class="swiper-button-next"></div>
								<div class="swiper-button-prev"></div>
							</div>
							<?php
							endif;

							break;

						case 'video':
							if($value['style']['video']['video']):
								echo '<div class="svideo position-relative">';
								
								if($value['url']) {
									echo '<a href="'.esc_url($value['url']).'" class="d-block popup">';
								}
								?>

								<div class="ratio ratio-16x9 position-relative">
									<video class="lazyvideo" preload="none" playsinline data-src="<?=esc_url(wp_get_attachment_url( $value['style']['video']['video']['attachment_id'] ) )?>" type="video/mp4" autoplay muted loop></video>
								</div>
								<?php
								if($value['url']) {
									echo '</a>';
								}

								echo '</div>';
							endif;

							break;
					}
					?>
				</div>
				<div class="col-md-5">
					<div class="service-body<?php echo (isset($value['images']) && !empty($value['images']))?' has-slideshow':''; ?>">
						<h3 class="service-title parallax-content" data-parallax="parallax"><?=esc_html($value['heading'])?></h3>
						<div class="service-desc parallax-content" data-parallax="parallax">
							<?php
							if($value['description']) {
								//$description = wp_format_content($value['description']);
								//$value['desc_more']
								?>
								<div class="mt-3 <?php echo ($value['desc_more'])?'desc-more clamped':''; ?>">
									<div class="service-desc-description"><?=wp_format_content($value['description'])?></div>
									<?php if($value['desc_more']){ ?>
									<button type="button" class="service-desc-more btn btn-sm btn-light text-nowrap mt-3"><?=esc_html($value['desc_more'])?></button>
									<?php } ?>
								</div>
								<?php
								//echo '<div class="mt-3"><div class="">'.wp_format_content($value['description']).'</div>';
							}
							?>
							<?php
							if($value['url'] && $link_label) {
							?>
								<div class="service-action mt-3">
									<a class="service-button popup btn btn-sm btn-light" href="<?=esc_url($value['url'])?>"><?=esc_html($link_label)?></a>
								</div>
								<?php
							}
							?>		
						</div>
						<?php

						if(isset($value['images']) && !empty($value['images']) && $value['images_button_text']) {
						?>
						<div class="service-images-lightbox pswp-gallery position-relative parallax-content" data-parallax="parallax">
							<?php
							foreach (hv_pswp_items($value['images']) as $index => $_pswp) {
								$image = $_pswp['upload'];
								$src_full = $_pswp['src']; // chỉ ảnh còn tồn tại, xem hv_pswp_items()
								if($index==0) {
									?>
									<a class="pswp-item btn btn-sm btn-light" href="<?=esc_url($src_full[0])?>" data-pswp-width="<?=$src_full[1]?>" data-pswp-height="<?=$src_full[2]?>"><?=esc_html($value['images_button_text'])?></a>
									<?php
								} else {
									?>
									<a class="pswp-item d-none" href="<?=esc_url($src_full[0])?>" data-pswp-width="<?=$src_full[1]?>" data-pswp-height="<?=$src_full[2]?>"></a>
									<?php
								}
							}
							?>
						</div>
						<?php
						}

						if(empty($value['project']['type']) && $value['url']) {
						?>
						<div class="service-action parallax-content" data-parallax="parallax">
							<a class="service-button popup" href="<?=esc_url($value['url'])?>"><?=esc_html($link_label)?></a>
						</div>
						<?php
						}
						?>
					</div>
				</div>
				<?php
				if($value['project']['type']) {
					?>
					<div class="col-12">
					<?php
					$per = isset($value['per'])?intval($value['per']):-1;
					switch ($value['project']['type']) {
						case 'exterior':
							if($value['project']['exterior']['category'] || $value['project']['exterior']['segment']) {
								echo wp_do_shortcode('category_posts', ['number'=>$per,'category'=>$value['project']['exterior']['category'],'segment'=>$value['project']['exterior']['segment']]);
							}
							break;
						case 'interior':
							if($value['project']['interior']['interior_cat']) {
								echo wp_do_shortcode('interiors', ['number'=>$per,'interior_cat'=>$value['project']['interior']['interior_cat']]);
							}
							break;
						case 'construction':
							if($value['project']['construction']['construction_cat']) {
								echo wp_do_shortcode('constructions', ['number'=>$per,'construction_cat'=>$value['project']['construction']['construction_cat']]);
							}
							break;
					}
					?>
					</div>
					<?php
				}
				?>
			</div>
		</div>
		<?php
	}
	?>
	</div>
</div>
<?php
}