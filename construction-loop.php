<?php
global $post;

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

$construction_style = '';
$construction_styles = get_the_terms( $post, 'construction_style' );
if($construction_styles) $construction_style = $construction_styles[0]->name;

$display_construction_style = fw_get_db_settings_option('display_construction_style', 'yes');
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

$args = get_query_var('args');

?>
<div <?php post_class('construction-masonry col-md-6'); ?>>
	<div class="inner position-relative <?php echo ($_featured=='yes')?' featured':''; ?>">
		<div class="construction-thumbnail">
			<div class="top-left-wrap position-absolute p-2">
			</div>
			<div class="entry-thumbnail">
				<div class="position-relative">
					<a class="popup" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large' ); ?></a>
					<?php \HomeViet\Template_Tags::product_cost($post); ?>
					
					<?php if(has_role('administrator')) { ?>
					<button type="button" class="btn btn-sm btn-warning construction-push-to-top position-absolute bottom-0 end-0 mb-2 me-2" title="Đẩy lên đầu" data-id="<?=$post->ID?>" data-args="<?=esc_attr(json_encode($args))?>"><span class="dashicons dashicons-arrow-up-alt"></span></button>
					<?php } ?>

				</div>
				<?php if($display_views=='yes') { ?>
				<div class="px-2 mt-2 d-flex justify-content-start">
					<div class="views-wrap text-center" data-id="<?=$post->ID?>">
						<span>Lượt xem: </span>
						<span class="views">...</span>
					</div>
				</div>
				<?php } ?>
			</div>
			<div class="position-absolute end-0 top-0 z-3 d-flex">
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
					<a class="open-modal-player text-uppercase btn btn-sm luxury-button rounded-1 ms-1" href="#modal-video-player" data-bs-toggle="modal" data-video="<?=esc_attr(json_encode($data_video))?>" data-url="<?php the_permalink(); ?>" title="Xem video"><span>Video</span></a>
				</div>
				<?php } ?>
			</div>
		</div>
		<div class="construction-summary position-relative">
			<div class="px-1 d-flex justify-content-between">
				<?php
				if($allow_order) {
					echo '<div class="left d-flex justify-content-start">';
					
					echo wp_do_shortcode('order_product', ['attachment'=>$attachment, 'id'=>$post->ID, 'code'=>wp_basename( wp_get_attachment_url($attachment) ), 'type'=>'normal', 'class'=>'btn btn-sm order-product text-uppercase me-1 luxury-button-secondary'], esc_html(fw_get_db_settings_option('product_loop_order_button_text')));	
					
					echo '</div>';
				}
				?>
				<div class="center d-flex justify-content-center">
				<?php
				if($allow_premium_order) {
					echo wp_do_shortcode('order_product', ['attachment'=>$attachment, 'id'=>$post->ID, 'code'=>wp_basename( wp_get_attachment_url($attachment) ), 'type'=>'premium', 'class'=>'btn btn-sm order-product order-product-premium text-uppercase ms-1 luxury-button-secondary'], esc_html(fw_get_db_settings_option('product_loop_order_premium_button_text')));
				}

				$construction_links_1 = fw_get_db_settings_option('construction_links_1', []);
					if(!empty($construction_links_1)) {
						foreach ($construction_links_1 as $key => $value) {
							?>
							<a href="<?php echo esc_url($value['url']); ?>" class="btn btn-sm btn-danger fw-bold text-yellow me-1 popup product-link"><?=esc_html($value['name'])?></a>
							<?php
						}
					}
				?>
				</div>
				<?php
				/*
				if(!empty($_images)) {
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
								<a class="pswp-item text-uppercase product-images-lightbox btn btn-sm luxury-button ms-1" href="<?=esc_url($src_full[0])?>" data-pswp-width="<?=$src_full[1]?>" data-pswp-height="<?=$src_full[2]?>" title="Các hình ảnh"><span>Slice</span></a>
								<?php
							} else {
								?>
								<a class="d-none pswp-item" href="<?=esc_url($src_full[0])?>" data-pswp-width="<?=$src_full[1]?>" data-pswp-height="<?=$src_full[2]?>"></a>
								<?php
							}
						}
					}
					?>
					</div>
					
				</div>
				<?php
				}
				*/
				?>
			</div>
			
			<?php
			$construction_links = fw_get_db_settings_option('construction_links', []);
			if(!empty($construction_links)) {
				echo '<div class="product-links d-flex justify-content-center flex-wrap">';
				foreach ($construction_links as $key => $value) {
					?>
					<a href="<?php echo esc_url($value['url']); ?>" class="btn btn-sm luxury-button mx-1 mt-1 popup product-link"><span><?=esc_html($value['name'])?></span></a>
					<?php
				}
				echo '</div>';
			}
			?>
			
			<?php if($construction_style!='' && $display_construction_style=='yes') { ?>
			<div class="design-price px-1 mt-1 text-center">
				<span><b><?php echo esc_html($construction_style); ?></b></span>
			</div>
			<?php } ?>
			
			<h3 class="entry-title text-center<?php echo ($construction_style!=''||$allow_order)?' mt-1':''; ?>">
				<?php the_title(); ?>
			</h3>
			
			<?php
			if(''!=$post->post_excerpt) {
			?>
			<div class="entry-excerpt mt-1">
				<?php echo wp_format_content($post->post_excerpt); ?>
			</div>
			<?php
			} ?>

			<div class="d-flex justify-content-center align-items-center mt-1">
				<?php if($location && $display_location=='yes') { ?>
				<img class="me-1" src="<?=THEME_URI?>/assets/imgs/map-marker.svg" width="18" height="18">
				<span class="me-2"><?php
				foreach ($location as $key => $loca) {
					if($key==0) {
						echo esc_html($loca->name);
					} else {
						echo ", ".esc_html($loca->name);
					}
				}
				?>
				</span>
				<?php } ?>
				<a href="<?php the_permalink(); ?>" class="view-detail btn btn-sm luxury-button rounded-1 d-block popup">
					<span>
						<span class="dashicons dashicons-arrow-right-alt2"></span>
						<span class="dashicons dashicons-arrow-right-alt2"></span>
						<span class="dashicons dashicons-arrow-right-alt2"></span>
					</span>
				</a>
			</div>
			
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

