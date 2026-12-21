<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

class FW_Shortcode_Location_Posts extends FW_Shortcode
{

	public function _init() {
		
	}

	public static function display_post($post) {
		$src = get_the_post_thumbnail_url( $post, 'full' );

		$video_poster = fw_get_db_post_option($post->ID, 'poster');

		$video_poster_url = $src;

		$video_local = fw_get_db_post_option($post->ID, 'video');
		$video_url = fw_get_db_post_option($post->ID, 'video_url');
		$video_youtube = fw_get_db_post_option($post->ID, 'video_youtube');

		$data_video = ['type' => '', 'content' => ''];

		if($video_youtube!='') {
			$data_video['type'] = 'youtube';
			ob_start();
			?>
			<div id="popup-product-video-wrap">
				<iframe id="popup-product-video" type="text/html" width="1920" height="1080" src="https://www.youtube.com/embed/<?=get_youtube_id($video_youtube)?>?autoplay=1&controls=0&fs=0&loop=1&enablejsapi=1&playsinline=1&mute=1&modestbranding=1" frameborder="0" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope"></iframe>
				<div class="play">
					<svg height="48" version="1.1" viewBox="0 0 68 48" width="68"><path class="ytp-large-play-button-bg" d="M66.52,7.74c-0.78-2.93-2.49-5.41-5.42-6.19C55.79,.13,34,0,34,0S12.21,.13,6.9,1.55 C3.97,2.33,2.27,4.81,1.48,7.74C0.06,13.05,0,24,0,24s0.06,10.95,1.48,16.26c0.78,2.93,2.49,5.41,5.42,6.19 C12.21,47.87,34,48,34,48s21.79-0.13,27.1-1.55c2.93-0.78,4.64-3.26,5.42-6.19C67.94,34.95,68,24,68,24S67.94,13.05,66.52,7.74z" fill="#f03"></path><path d="M 45,24 27,14 27,34" fill="#fff"></path></svg>
				</div>
				<div class="pause"></div>
			</div>
			<?php
			$data_video['content'] = ob_get_clean();

		} else if($video_url!='') {
			$data_video['type'] = 'url';

			$data_video['content'] = '<video playsinline disablePictureInPicture controlsList="nodownload" data-src="'.esc_url($video_url).'" type="video/mp4" poster="'.esc_url($video_poster_url).'" controls loop muted></video>';

		} else if(!empty($video_local)) {
			$data_video['type'] = 'local';
			$video_metadata = wp_get_attachment_metadata( $video_local['attachment_id'] );
			$data_video['content'] = '<video width="'.absint($video_metadata['width']).'" height="'.absint($video_metadata['height']).'" playsinline disablePictureInPicture controlsList="nodownload" data-src="'.esc_url(wp_get_attachment_url($video_local['attachment_id'])).'" type="video/mp4" poster="'.esc_url($video_poster_url).'" controls loop muted></video>';

		}

		$_images = get_post_meta($post->ID, '_images', true);
		if(empty($_images)) $_images = [];
		$attachment = 0;

		if(has_post_thumbnail($post)) {
			$attachment = get_post_thumbnail_id($post);
		}

		$_featured = get_post_meta($post->ID, '_featured', true);

		$_allow_order = fw_get_db_post_option($post->ID, '_allow_order', 'no');
		$all_allow_order = fw_get_db_settings_option('allow_order', 'yes');
		$allow_order = ($_allow_order=='yes' && $all_allow_order=='yes');

		$_allow_premium_order = fw_get_db_post_option($post->ID, '_allow_premium_order', 'no');
		$all_allow_premium_order = fw_get_db_settings_option('allow_premium_order', 'yes');
		$allow_premium_order = ($_allow_premium_order=='yes' && $all_allow_premium_order=='yes');

		$exterior_style = '';
		$exterior_styles = get_the_terms( $post, 'exterior_style' );
		if($exterior_styles) $exterior_style = $exterior_styles[0]->name;

		$display_exterior_style = fw_get_db_settings_option('display_exterior_style', 'yes');
		$display_location = fw_get_db_settings_option('display_location', 'yes');

		$_area_1 = floatval(get_post_meta($post->ID, '_area_1', true));
		$_floors = floatval(get_post_meta($post->ID, '_floors', true));
		$area = $_area_1*$_floors;

		$_breadth = get_post_meta($post->ID, '_breadth', true);
		$_length = get_post_meta($post->ID, '_length', true);


		$location = get_the_terms( $post, 'location' );
		if($location) $location = array_reverse($location);

		$display_date = fw_get_db_post_option($post->ID, '_display_date', 'no');
		$display_views = fw_get_db_settings_option('display_views', 'no');

		?>
		<div class="<?php echo implode( ' ', get_post_class('location-post post-masonry', $post->ID) ); ?>">
			<div class="inner <?php echo ($_featured=='yes')? 'featured':''; ?>">
				<div class="post-thumbnail position-relative">
					<div class="entry-thumbnail">
						<div class="position-relative">
							<a class="d-block ratio ratio-4x3 popup" href="<?php echo get_the_permalink($post); ?>"><?php echo get_the_post_thumbnail( $post, 'medium_large', ['class'=>'object-fit-cover'] ); ?></a>
							<?php \HomeViet\Template_Tags::product_cost($post); ?>
						</div>
						<?php
						if(!empty($_images)) {
							$src1 = wp_get_attachment_image_src($_images[0]['attachment_id'], 'full');
							if($src1) {
								?>
								<div class="loop-gallery position-relative" style="height: 0;padding-bottom: 24%;">
									<div class="loop-gallery-slider owl-carousel owl-theme pswp-gallery">
									<?php
									foreach (hv_pswp_items($_images) as $key => $_pswp) {
										$value = $_pswp['upload'];
										$src_full = $_pswp['src']; // chỉ ảnh còn tồn tại, xem hv_pswp_items()
										$src_medium = wp_get_attachment_image_url( $value['attachment_id'], 'medium' );
										?>
										<a href="<?=esc_url($src_full[0])?>" data-pswp-width="<?=$src_full[1]?>" data-pswp-height="<?=$src_full[2]?>" class="pswp-item d-block ratio ratio-4x3">
											<img class="owl-lazy object-fit-cover" data-src="<?=esc_url($src_medium)?>">
										</a>
										<?php
									}
									?>
									</div>
								</div>
								<?php
							}
						}
						?>
					</div>
					<?php
					if(current_user_can('edit_posts')) {
						$_fb_publish_date = get_post_meta( $post->ID, '_fb_publish_date', true );
						?>
						<div class="position-absolute end-0 top-0 p-1 z-3 d-flex align-items-center bg-dark">
							<div class="fb_publish_date<?php echo ($_fb_publish_date!='')?' px-2':''; ?>"><?=esc_html($_fb_publish_date)?></div>
							<div class="input-group input-group-sm fb_publish_date-input d-none me-2">
								<input type="text" class="form-control" value="<?=esc_attr($_fb_publish_date)?>" data-backup="<?=esc_attr($_fb_publish_date)?>">
								<button type="button" class="btn btn-primary fb_publish_date-save" data-postid="<?=esc_attr($post->ID)?>">Lưu</button>
							</div>
							<span class="btn btn-sm btn-secondary fb_publish_date-toggle-edit" title="Sửa ngày đăng facebook"><span class="dashicons dashicons-edit"></span></span>
						</div>
						<?php
					}
					?>
				</div>
				<div class="post-summary position-relative">
					<div class="px-2 d-flex justify-content-between">
						<?php
						if($allow_order) {
							echo '<div class="left d-flex justify-content-start">';
							
							echo wp_do_shortcode('order_product', ['attachment'=>$attachment, 'id'=>$post->ID, 'code'=>wp_basename( wp_get_attachment_url($attachment) ), 'type'=>'normal', 'class'=>'btn btn-sm btn-danger order-product fw-bold text-uppercase text-yellow me-1'], esc_html(fw_get_db_settings_option('product_loop_order_button_text')));	
							
							//echo wp_do_shortcode('order_product', ['attachment'=>$attachment, 'id'=>$post->ID, 'code'=>wp_basename( wp_get_attachment_url($attachment) ), 'type'=>'premium', 'class'=>'btn btn-sm btn-danger order-product order-product-premium fw-bold text-uppercase text-yellow me-1'], esc_html(fw_get_db_settings_option('product_loop_order_premium_button_text')));
							
							echo '</div>';
						}
						?>
						<div class="center d-flex justify-content-center">
						<?php
						if($allow_premium_order) {
							echo wp_do_shortcode('order_product', ['attachment'=>$attachment, 'id'=>$post->ID, 'code'=>wp_basename( wp_get_attachment_url($attachment) ), 'type'=>'premium', 'class'=>'btn btn-sm btn-danger order-product order-product-premium fw-bold text-uppercase text-yellow me-1'], esc_html(fw_get_db_settings_option('product_loop_order_premium_button_text')));
						}

						$product_links_1 = fw_get_db_settings_option('product_links_1', []);
							if(!empty($product_links_1)) {
								foreach ($product_links_1 as $key => $value) {
									?>
									<a href="<?php echo esc_url($value['url']); ?>" class="btn btn-sm btn-danger fw-bold text-yellow me-1 popup product-link"><?=esc_html($value['name'])?></a>
									<?php
								}
							}
						?>
						</div>
						<?php
						if(!empty($_images) || $data_video['type']!='') {
						?>
						<div class="right d-flex justify-content-end">
							<div class="pswp-gallery">
							<?php
							if(!empty($_images)) {
								foreach (hv_pswp_items($_images) as $key => $_pswp) {
									$value = $_pswp['upload'];
									$src_full = $_pswp['src']; // chỉ ảnh còn tồn tại, xem hv_pswp_items()
									if($key==0) {
										?>
										<a class="pswp-item text-uppercase product-images-lightbox btn btn-sm btn-danger text-yellow fw-bold ms-1" href="<?=esc_url($src_full[0])?>" data-pswp-width="<?=$src_full[1]?>" data-pswp-height="<?=$src_full[2]?>" title="Các hình ảnh">Slice</a>
										<?php
									} else {
										?>
										<a class="pswp-item d-none" href="<?=esc_url($src_full[0])?>" data-pswp-width="<?=$src_full[1]?>" data-pswp-height="<?=$src_full[2]?>"></a>
										<?php
									}
								}
							}
							?>
							</div>
							<?php if($data_video['type']!='') { ?>
							<a class="open-modal-player text-uppercase btn btn-sm btn-danger text-yellow fw-bold ms-1" href="#modal-video-player" data-bs-toggle="modal" data-video="<?=esc_attr(json_encode($data_video))?>" data-url="<?php echo esc_url(get_permalink($post)); ?>" title="Xem video">Video</a>
							<?php } ?>
						</div>
						<?php } ?>
					</div>
					
					<?php
					$product_links = fw_get_db_settings_option('product_links', []);
					if(!empty($product_links)) {
						echo '<div class="product-links d-flex justify-content-center flex-wrap pt-2">';
						foreach ($product_links as $key => $value) {
							?>
							<a href="<?php echo esc_url($value['url']); ?>" class="btn btn-sm btn-danger fw-bold text-yellow mx-1 mt-1 popup product-link"><?=esc_html($value['name'])?></a>
							<?php
						}
						echo '</div>';
					}
					?>
					<?php if($exterior_style!='' && $display_exterior_style=='yes') { ?>
					<div class="design-price px-2 mt-3 text-center">
						<span><b><?php echo esc_html($exterior_style); ?></b></span>
					</div>
					<?php } ?>
					
					<h3 class="entry-title fw-bold text-center<?php echo ($exterior_style!=''||$allow_order)?' mt':''; ?>">
						<?php echo get_the_title($post); ?>
					</h3>
					<?php if($location && $display_location=='yes') { ?>
					<div class="text-center my-2">
						<span>Địa điểm: </span>
						<span class="fw-bold"><?php
						foreach ($location as $key => $loca) {
							if($key==0) {
								echo esc_html($loca->name);
							} else {
								echo ", ".esc_html($loca->name);
							}
						}
						?>
						</span>
					</div>
					<?php } ?>

					<?php if(($_breadth!='' && $_length!='')||!empty($area)) { ?>
					<div class="d-flex justify-content-center align-items-center mt-2 flex-wrap text-shadow">
						<?php
						if($_breadth!='' && $_length!='') {
							$_breadth = floatval($_breadth);
							$_length = floatval($_length);
						?>
						<div class="dimension">
							<span>KT: </span><span class="fw-bold"><?php echo number_format($_breadth, 0, '.',','); ?></span>x<span class="fw-bold"><?php echo number_format($_length, 0, '.',','); ?></span><span>m</span>
						</div>
						
						<?php
						}

						if(!empty($_area_1)) {
						?>
						<div class="mx-3 bg-white" style="width: 2px; height: 16px;"></div>
						<div class="area-1">
							<span>T1: </span><span class="fw-bold"><?php echo number_format($_area_1, 0, '.',','); ?></span><span>m<sup>2</sup></span>
						</div>
						<?php
						}
					
						if(!empty($area)) {
						?>
						<div class="mx-3 bg-white total-area-sep" style="width: 2px; height: 16px;"></div>
						<div class="total-area">
							<span>TDT: </span><span class="fw-bold"><?php echo number_format($area, 0, '.',','); ?></span><span>m<sup>2</sup></span>
						</div>
						<?php
						}
						?>
					</div>
					<?php } ?>
					<div class="d-flex justify-content-center align-items-center mt-2 flex-wrap">
						<a href="<?php echo get_permalink($post); ?>" class="view-detail btn btn-sm btn-primary d-block mt-1 popup">Xem chi tiết</a>
					</div>
					<?php if($display_date=='yes') { ?>
					<div class="my-2 text-center">
						Ngày đăng: <?php echo get_the_date('l, d', $post).' tháng '.get_the_date('m', $post).', '.get_the_date('Y', $post).' lúc '.get_the_date('H:i', $post); ?>
					</div>
					<?php } ?>
					<?php 
					if(current_user_can( 'edit_posts' )) {
						?>
						<a target="_blank" class="post-edit-link" href="<?php echo get_edit_post_link($post); ?>"><span class="dashicons dashicons-edit"></span></a>
						<?php
					}
					?>
					<?php
					if(''!=$post->post_excerpt) {
					?>
					<div class="entry-excerpt mt-2">
						<?php echo wp_format_content($post->post_excerpt); ?>
					</div>
					<?php
					} ?>
				</div>
			</div>
		</div>
		<?php
	}

}