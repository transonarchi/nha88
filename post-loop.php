<?php
global $post;

$thumbnail_src_full = wp_get_attachment_image_src( get_post_thumbnail_id($post), 'full' );

$video_poster = fw_get_db_post_option($post->ID, 'poster');

$video_poster_url = $thumbnail_src_full[0];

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
	$data_video['content'] = '<video width="'.absint($video_metadata['width']).'" height="'.absint($video_metadata['height']).'" playsinline disablePictureInPicture controlsList="nodownload" data-src="'.esc_url($video_local['url']).'" type="video/mp4" poster="'.esc_url($video_poster_url).'" controls loop muted></video>';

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

$display_segment = fw_get_db_settings_option('display_segment', 'yes');
$segment = '';
$segments = get_the_terms( $post, 'segment' );
if($segments) $segment = $segments[0]->name;

$_area_1 = floatval(get_post_meta($post->ID, '_area_1', true));
$_floors = floatval(get_post_meta($post->ID, '_floors', true));
$area = $_area_1*$_floors;

$_breadth = get_post_meta($post->ID, '_breadth', true);
$_length = get_post_meta($post->ID, '_length', true);

$display_date = fw_get_db_post_option($post->ID, '_display_date', 'no');
$display_views = fw_get_db_settings_option('display_views', 'no');

$location = get_the_terms( $post, 'location' );
if($location) $location = array_reverse($location);

$args = get_query_var('args');
$is_fetch = get_query_var('is_fetch');
$location_id = absint(get_query_var('loc'));
$location_label = get_term_by( 'term_id', $location_id, 'location' );

$view_url = $location_label ? add_query_arg('loc', $location_id, get_permalink($post)) : get_permalink($post);

//$images2 = fw_get_db_post_option($post->ID, 'images2', []);
$display_slides = fw_get_db_settings_option('display_slides', 'yes');
$display_images = fw_get_db_post_option($post->ID, 'display_images', 'yes');

$post_class = 'post-masonry col-md-6'.(($is_fetch!=1)?' parallax-content':'');

$_floor_plan_images = fw_get_db_post_option($post->ID, '_floor_plan_images', []);
$_design_file_original_url = fw_get_db_post_option($post->ID, '_design_file_original_url', []);
$_pc_folder_path = fw_get_db_post_option($post->ID, '_pc_folder_path', []);
$_design_file = fw_get_db_post_option($post->ID, '_design_file', []);
$_design_file_url = fw_get_db_post_option($post->ID, '_design_file_url', '');

$_youtube_url = fw_get_db_post_option($post->ID, '_youtube_url', '');
$_facebook_url = fw_get_db_post_option($post->ID, '_facebook_url', '');
$_tiktok_url = fw_get_db_post_option($post->ID, '_tiktok_url', '');
$_instagram_url = fw_get_db_post_option($post->ID, '_instagram_url', '');
$_x_url = fw_get_db_post_option($post->ID, '_x_url', '');
$_pinterest_url = fw_get_db_post_option($post->ID, '_pinterest_url', '');

$_facebook_image_url = fw_get_db_post_option($post->ID, '_facebook_image_url', '');
$_tiktok_image_url = fw_get_db_post_option($post->ID, '_tiktok_image_url', '');
$_instagram_image_url = fw_get_db_post_option($post->ID, '_instagram_image_url', '');
$_x_image_url = fw_get_db_post_option($post->ID, '_x_image_url', '');
$_pinterest_image_url = fw_get_db_post_option($post->ID, '_pinterest_image_url', '');

$_youtube_huy_url = fw_get_db_post_option($post->ID, '_youtube_huy_url', '');
$_facebook_huy_url = fw_get_db_post_option($post->ID, '_facebook_huy_url', '');
$_tiktok_huy_url = fw_get_db_post_option($post->ID, '_tiktok_huy_url', '');
$_instagram_huy_url = fw_get_db_post_option($post->ID, '_instagram_huy_url', '');
$_x_huy_url = fw_get_db_post_option($post->ID, '_x_huy_url', '');
$_pinterest_huy_url = fw_get_db_post_option($post->ID, '_pinterest_huy_url', '');

$file_url = '';
if($_design_file) {
	//$file_url = wp_get_attachment_url( $_design_file['attachment_id'] );
	$file_url = $_design_file['url'];
} elseif ($_design_file_url!='') {
	$file_url = $_design_file_url;
}

$video_thumbnail = fw_get_db_post_option($post->ID, 'video_thumbnail');
?>
<div <?php post_class($post_class); ?><?php echo ($is_fetch!=1)?' data-parallax="parallax"':''; ?>>
	<div class="inner position-relative<?php echo ($_featured=='yes')?' featured':''; ?>">
		<div class="post-thumbnail">
			<div class="top-left-wrap position-absolute top-0 start-0 p-2 z-3">
			<?php
			if(has_role('administrator') && ($_youtube_url!='' || $_facebook_url!='' || $_tiktok_url!='' || $_instagram_url!='' || $_x_url!='' || $_pinterest_url!='')) {
				?>
				<div class="social-video-links d-flex flex-wrap">
				<?php
				if($_youtube_url!='') {
					?>
					<a class="btn-shadow btn btn-sm btn-danger text-yellow me-1 mb-1" href="<?=esc_url($_youtube_url)?>" target="_blank">Youtube</a>
					<?php
				}

				if($_facebook_url!='') {
					?>
					<a class="btn-shadow btn btn-sm btn-danger text-yellow me-1 mb-1" href="<?=esc_url($_facebook_url)?>" target="_blank">Facebook</a>
					<?php
				}

				if($_tiktok_url!='') {
					?>
					<a class="btn-shadow btn btn-sm btn-danger text-yellow me-1 mb-1" href="<?=esc_url($_tiktok_url)?>" target="_blank">Tiktok</a>
					<?php
				}

				if($_instagram_url!='') {
					?>
					<a class="btn-shadow btn btn-sm btn-danger text-yellow me-1 mb-1" href="<?=esc_url($_instagram_url)?>" target="_blank">Instagram</a>
					<?php
				}

				if($_x_url!='') {
					?>
					<a class="btn-shadow btn btn-sm btn-danger text-yellow me-1 mb-1" href="<?=esc_url($_x_url)?>" target="_blank">X</a>
					<?php
				}

				if($_pinterest_url!='') {
					?>
					<a class="btn-shadow btn btn-sm btn-danger text-yellow me-1 mb-1" href="<?=esc_url($_pinterest_url)?>" target="_blank">Pinterest</a>
					<?php
				}

				?>
				</div>
				<?php
			}

			if(has_role('administrator') && ($_youtube_huy_url!='' || $_facebook_huy_url!='' || $_tiktok_huy_url!='' || $_instagram_huy_url!='' || $_x_huy_url!='' || $_pinterest_huy_url!='')) {
				?>
				<div class="social-video-links d-flex flex-wrap">
				<?php
				if($_youtube_huy_url!='') {
					?>
					<a class="btn-shadow btn btn-sm btn-warning me-1 mb-1" href="<?=esc_url($_youtube_huy_url)?>" target="_blank">Youtube</a>
					<?php
				}

				if($_facebook_huy_url!='') {
					?>
					<a class="btn-shadow btn btn-sm btn-warning me-1 mb-1" href="<?=esc_url($_facebook_huy_url)?>" target="_blank">Facebook</a>
					<?php
				}

				if($_tiktok_huy_url!='') {
					?>
					<a class="btn-shadow btn btn-sm btn-warning me-1 mb-1" href="<?=esc_url($_tiktok_huy_url)?>" target="_blank">Tiktok</a>
					<?php
				}

				if($_instagram_huy_url!='') {
					?>
					<a class="btn-shadow btn btn-sm btn-warning me-1 mb-1" href="<?=esc_url($_instagram_huy_url)?>" target="_blank">Instagram</a>
					<?php
				}

				if($_x_huy_url!='') {
					?>
					<a class="btn-shadow btn btn-sm btn-warning me-1 mb-1" href="<?=esc_url($_x_huy_url)?>" target="_blank">X</a>
					<?php
				}

				if($_pinterest_huy_url!='') {
					?>
					<a class="btn-shadow btn btn-sm btn-warning me-1 mb-1" href="<?=esc_url($_pinterest_huy_url)?>" target="_blank">Pinterest</a>
					<?php
				}

				?>
				</div>
				<?php
			}

			if(has_role('administrator') && ($_facebook_image_url!='' || $_tiktok_image_url!='' || $_instagram_image_url!='' || $_x_image_url!='' || $_pinterest_image_url!='')) {
				?>
				<div class="social-image-links d-flex flex-wrap">
				<?php
				if($_facebook_image_url!='') {
					?>
					<a class="btn-shadow btn btn-sm btn-primary mb-1 me-1" href="<?=esc_url($_facebook_image_url)?>" target="_blank">Facebook</a>
					<?php
				}

				if($_tiktok_image_url!='') {
					?>
					<a class="btn-shadow btn btn-sm btn-primary mb-1 me-1" href="<?=esc_url($_tiktok_image_url)?>" target="_blank">Tiktok</a>
					<?php
				}

				if($_instagram_image_url!='') {
					?>
					<a class="btn-shadow btn btn-sm btn-primary mb-1 me-1" href="<?=esc_url($_instagram_image_url)?>" target="_blank">Instagram</a>
					<?php
				}

				if($_x_image_url!='') {
					?>
					<a class="btn-shadow btn btn-sm btn-primary mb-1 me-1" href="<?=esc_url($_x_image_url)?>" target="_blank">X</a>
					<?php
				}

				if($_pinterest_image_url!='') {
					?>
					<a class="btn-shadow btn btn-sm btn-primary mb-1 me-1" href="<?=esc_url($_pinterest_image_url)?>" target="_blank">Pinterest</a>
					<?php
				}
				?>
				</div>
				<?php
			}
			?>
			</div>
			<div class="entry-thumbnail">
				<div class="position-relative">
					<?php
					if(has_role('administrator') && ($_floor_plan_images || $file_url!='' || $_design_file_original_url!='' || $_pc_folder_path!='')) {
						?>
						<div class="d-flex position-absolute bottom-0 start-0 p-2 z-3">
						<?php
						if($_floor_plan_images) {
							?>
							<div class="pswp-gallery me-1">
							<?php
							if(!empty($_floor_plan_images)) {
								foreach (hv_pswp_items($_floor_plan_images) as $key => $_pswp) {
									$value = $_pswp['upload'];
									$src_full = $_pswp['src']; // chỉ ảnh còn tồn tại, xem hv_pswp_items()
									if($key==0) {
										?>
										<a class="pswp-item text-uppercase btn-shadow floor-plan-images-lightbox btn btn-sm btn-danger text-yellow fw-bold" href="<?=esc_url($src_full[0])?>" data-pswp-width="<?=$src_full[1]?>" data-pswp-height="<?=$src_full[2]?>" title="Ảnh mặt bằng">Mặt bằng</a>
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
							<?php
						}

						if($file_url) {
							?>
							<a class="text-uppercase btn-shadow btn btn-sm btn-danger text-yellow fw-bold me-1" href="<?=esc_url($file_url)?>" title="File thiết kế" target="_blank">File</a>
							<?php
						}

						if($_design_file_original_url) {
							?>
							<a class="text-uppercase btn-shadow btn btn-sm btn-danger text-yellow fw-bold me-1" href="<?=esc_url($_design_file_original_url)?>" title="File ảnh gốc" target="_blank">File ảnh gốc</a>
							<?php
						}

						if($_pc_folder_path) {
							?>
							<a class="text-uppercase btn-shadow btn btn-sm btn-danger text-yellow fw-bold me-1" href="openfolder://open?path=<?=esc_attr(urlencode($_pc_folder_path))?>" title="Thư mục PC">Thư mục PC</a>
							<?php
						}

						?>
						</div>
						<?php
					}
					?>
					<a class="popup d-block position-relative" href="<?php the_permalink(); ?>">
					<?php
						if(!empty($video_thumbnail)) {
							$video_thumbnail_ratio = 100*floatval(fw_get_db_post_option($post->ID, 'video_thumbnail_ratio'));
							?>
							<span class="video-thumbnail d-block w-100 position-relative overflow-hidden" style="height: 0;padding-bottom: <?=$video_thumbnail_ratio?>%;">
								<video class="lazyvideo position-absolute w-100 h-100 start-0 top-0 object-fit-cover" preload="none" muted playsinline data-src="<?=esc_url($video_thumbnail['url'])?>" loop type="video/mp4">
								</video>
							</span>
							<?php
						} else {
							the_post_thumbnail( 'large' );
						}

						if(count($_images)>1) {
							?>
							<div class="count-more-images position-absolute bottom-0 end-0 px-3 py-2 fs-2">+<?=(count($_images)-1)?></div>
							<?php
						}
					?>
					</a>
					
					<?php 
					
					\HomeViet\Template_Tags::product_cost($post);

					?>
					
					<?php if(has_role('administrator')) { ?>
					<button type="button" class="btn btn-sm btn-warning post-push-to-top position-absolute bottom-0 end-0 mb-2 me-2" title="Đẩy lên đầu" data-id="<?=$post->ID?>" data-args="<?=esc_attr(json_encode($args))?>"><span class="dashicons dashicons-arrow-up-alt"></span></button>
					<?php } ?>
				</div>

				<?php if($segment!='' && $display_segment=='yes') { ?>
				<div class="segment mt-1 text-center">
					<span><?php echo preg_replace('/(.*)(\s\d+-\d+\s|\s(?:\>|\&gt;)\s?\d+\s)(.*)/','$1<strong>$2</strong>$3',esc_html($segment)); ?></span>
				</div>
				<?php } ?>

				<?php
				if($display_slides=='yes' && $display_images=='yes' && !empty($_images)) { ?>
				<div class="images2 owl-carousel owl-theme pswp-gallery">
					<?php
					// Ảnh gốc cho PhotoSwipe. Trước đây dùng $_images_src_full chưa bao giờ được gán → href rỗng
					// → PhotoSwipe tải chính URL trang làm ảnh → "The image cannot be loaded".
					foreach (hv_pswp_items($_images) as $key => $_pswp) {
						$value = $_pswp['upload'];
						$src_full = $_pswp['src']; // chỉ ảnh còn tồn tại, xem hv_pswp_items()
						?>
						<a href="<?=esc_url($src_full[0])?>" data-pswp-width="<?=$src_full[1]?>" data-pswp-height="<?=$src_full[2]?>" class="pswp-item d-block ratio ratio-4x3"><?php
						echo fw_get_attachment_image($value, 'medium', false, ['class'=>'object-fit-cover']);
						?></a>
						<?php
					}
					?>
				</div>
				<?php
				}
				?>

				<?php if($display_views=='yes') { ?>
				<div class="px-2 mt-2 d-flex justify-content-start">
					<div class="views-wrap text-center" data-id="<?=$post->ID?>">
						<span>Lượt xem: </span>
						<span class="views">...</span>
					</div>
				</div>
				<?php } ?>
			</div>
			<div class="top-right-wrap position-absolute end-0 top-0 z-3 d-flex">
				<?php
				if(has_role('administrator')) {
					$_fb_publish_date = get_post_meta( $post->ID, '_fb_publish_date', true );
					?>
					<div class="bg-dark d-flex align-items-center p-1">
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

				<?php if($data_video['type']!='') { ?>
				<div class="p-1">
					<a class="open-modal-player text-uppercase btn btn-sm luxury-button rounded-1 ms-1" href="#modal-video-player" data-bs-toggle="modal" data-video="<?=esc_attr(json_encode($data_video))?>" data-url="<?php echo esc_url($view_url); ?>" title="Xem video"><span>Video</span></a>
				</div>
				<?php } ?>
			</div>
		</div>
		<div class="post-summary position-relative">
			<div class="px-1 d-flex justify-content-center">
				<?php
				if($allow_order) {
					echo '<div class="left d-flex justify-content-start">';
					echo wp_do_shortcode('order_product', ['attachment'=>$attachment, 'id'=>$post->ID, 'code'=>wp_basename( wp_get_attachment_url($attachment) ), 'type'=>'normal', 'class'=>'btn btn-sm order-product text-uppercase mx-1 luxury-button-secondary mt-1'], esc_html(fw_get_db_settings_option('product_loop_order_button_text')));	
					echo '</div>';
				}
				?>
				<div class="center d-flex justify-content-center">
				<?php
				if($allow_premium_order) {
					echo wp_do_shortcode('order_product', ['attachment'=>$attachment, 'id'=>$post->ID, 'code'=>wp_basename( wp_get_attachment_url($attachment) ), 'type'=>'premium', 'class'=>'btn btn-sm order-product order-product-premium text-uppercase ms-1 luxury-button-secondary mt-1'], esc_html(fw_get_db_settings_option('product_loop_order_premium_button_text')));
				}

				$product_links_1 = fw_get_db_settings_option('product_links_1', []);
				if(!empty($product_links_1)) {
					foreach ($product_links_1 as $key => $value) {
						?>
						<a href="<?php echo esc_url($value['url']); ?>" class="btn btn-sm luxury-button mt-1 me-1 popup product-link"><span><?=esc_html($value['name'])?></span></a>
						<?php
					}
				}
				?>
				</div>
			</div>
			
			<?php
			$product_links = fw_get_db_settings_option('product_links', []);
			if(!empty($product_links)) {
				echo '<div class="product-links d-flex justify-content-center flex-wrap">';
				foreach ($product_links as $key => $value) {
					?>
					<a href="<?php echo esc_url($value['url']); ?>" class="btn btn-sm luxury-button mx-1 mt-1 popup product-link"><span><?=esc_html($value['name'])?></span></a>
					<?php
				}
				echo '</div>';
			}
			?>
			<?php if($exterior_style!='' && $display_exterior_style=='yes') { ?>
			<div class="design-price px-1 mt-1 text-center">
				<span><b><?php echo esc_html($exterior_style); ?></b></span>
			</div>
			<?php } ?>

			<h3 class="entry-title text-center<?php echo ($exterior_style!=''||$allow_order)?' pt-1':''; ?>">
				<?php the_title(); ?>
			</h3>
			
			<?php
			if(''!=$post->post_excerpt) {
			?>
			<div class="entry-excerpt mt-1">
				<?php echo wp_format_content($post->post_excerpt); ?>
			</div>
			<?php
			}

			if(!empty($_area_1) && !empty($area) && fw_get_db_settings_option('display_area', 'yes')=='yes') {
			?>
			<div class="area d-flex justify-content-center gap-1">
				<div>Diện tích: </div>
				<div class=""><?php echo number_format($_area_1, 0, ',','.'); ?>/<?php echo number_format($area, 0, ',','.'); ?></span><span>m<sup>2</sup></div>
			</div>
			<?php
			}
			
			?>

			<div class="d-flex justify-content-center align-items-center mt-1">
				<?php
				if(($location||$location_label) && $display_location=='yes') {
				?>
				<img class="me-1" src="<?=THEME_URI?>/assets/imgs/map-marker.svg" width="18" height="18">
				<span class="me-2"><?php
				if($location_label) {
					echo esc_html($location_label->name);
				} else {
					foreach ($location as $key => $loca) {
						if($key==0) {
							echo esc_html($loca->name);
						} else {
							echo ", ".esc_html($loca->name);
						}
					}
				}
				?>
				</span>
				<?php
				}
				?>
				<a href="<?php echo esc_url($view_url); ?>" class="view-detail btn btn-sm luxury-button d-block rounded-1 popup">
					<span>
						<span class="dashicons dashicons-arrow-right-alt2"></span>
						<span class="dashicons dashicons-arrow-right-alt2"></span>
						<span class="dashicons dashicons-arrow-right-alt2"></span>
					</span>
				</a>
			</div>
			<?php if(($_breadth!='' && $_length!='')||!empty($area)) { ?>
			<div class="d-none text-center mt-1 text-shadow">
				<?php
				if($_breadth!='' && $_length!='') {
					$_breadth = floatval($_breadth);
					$_length = floatval($_length);
				?>
				<div class="dimension">
					<span>Ngang - Sâu đất: </span><span class=""><?php echo number_format($_breadth, 0, '.',','); ?></span>x<span class=""><?php echo number_format($_length, 0, '.',','); ?></span><span>m</span>
				</div>
				
				<?php
				}

				if(!empty($_area_1)) {
				?>
				<div class="area-1">
					<span>Tầng 1: </span><span class=""><?php echo number_format($_area_1, 0, '.',','); ?></span><span>m<sup>2</sup></span>
				</div>
				<?php
				}
				
				/*
				if(!empty($area)) {
				?>
				<div class="mx-3 bg-white total-area-sep" style="width: 2px; height: 16px;"></div>
				<div class="total-area">
					<span>TDT: </span><span class="fw-bold"><?php echo number_format($area, 0, '.',','); ?></span><span>m<sup>2</sup></span>
				</div>
				<?php
				}
				*/
				?>
			</div>
			<?php } ?>
			<?php if($display_date=='yes') { ?>
			<div class="my-2 text-center fst-italic publish-date">
				<!-- Ngày đăng:  -->
				<span class="dashicons dashicons-clock me-1"></span>
				<?php echo get_the_date('l, d').' tháng '.get_the_date('m').', '.get_the_date('Y').' lúc '.get_the_date('H:i'); ?>
			</div>
			<?php } ?>
			<?php edit_post_link( '<span class="dashicons dashicons-edit"></span>' ); ?>
			
		</div>
		<?php
		if(has_role('administrator')) {
			?>
			<div class="position-absolute start-0 bottom-0 p-1 z-3"><?=esc_html($post->ID)?></div>
			<?php
		}
		?>
	</div>
</div>

