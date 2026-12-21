<?php
global $post;

$images = fw_get_db_post_option($post->ID, '_images', []);
$location = fw_get_db_post_option($post->ID, 'location', []);
$display_date = fw_get_db_post_option($post->ID, 'display_date', 'no');

?>
<div <?php post_class('cproject-masonry col-md-6'); ?>>
	<div class="inner">
		<div class="position-relative">
			<div class="cproject-thumbnail">
				<div class="entry-thumbnail">
					<?php
					the_post_thumbnail( 'full' );
					if(!empty($images)) {
					?>
					<div class="pswp-gallery w-100 h-100 position-absolute end-0 bottom-0 z-2">
					<?php
						foreach (hv_pswp_items($images) as $key => $_pswp) {
							$value = $_pswp['upload'];
							$src_full = $_pswp['src']; // chỉ ảnh còn tồn tại, xem hv_pswp_items()
							if($key==0) {
							?>
							<a class="d-block w-100 h-100 pswp-item pswp-item-0" href="<?=esc_url($src_full[0])?>" data-pswp-width="<?=$src_full[1]?>" data-pswp-height="<?=$src_full[2]?>" title="Các hình ảnh" data-url=""></a>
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
					?>
				</div>
			</div>
			<?php
			
			if(has_role('administrator')) {
				?>
				<div class="position-absolute start-0 top-0 p-1 z-3"><?=esc_html($post->ID)?></div>
				<div class="position-absolute end-0 top-0 z-3"><a class="d-block py-1 px-2 bg-dark text-white" href="<?php echo esc_url(admin_url('post.php?post='.$post->ID.'&action=edit')); ?>" target="_blank"><span class="dashicons dashicons-edit"></span></a></div>
				<?php
			}
			?>
			<div class="entry-title position-absolute end-0 bottom-0 text-end ps-3 pe-2 pt-3 me-1 mb-4 text-shardow z-3">
				<div class="text-uppercase fs-4 fw-bold lh-1"><?php the_title(); ?></div>
				<?php if($location!='') { ?>
				<div class="entry-location fs-6"><?php echo esc_html($location); ?></div>
				<?php } ?>
			</div>
		</div>
		<div class="entry-summary z-3 d-flex flex-wrap justify-content-center justify-content-md-between align-items-center">
			<?php if($display_date=='yes') { ?>
			<div class="posted-date pb-3 px-2 d-flex justify-content-center w-100 order-md-3 mt-1">
				<div class="me-1 d-none d-lg-block">Ngày đăng:</div>
				<div class="me-1 d-lg-none"><span class="dashicons dashicons-clock"></span></div>
				<div class="">
					<?php echo get_the_date('l, d').' tháng '.get_the_date('m').', '.get_the_date('Y').' lúc '.get_the_date('H:i'); ?>
				</div>
			</div>
			<?php } ?>
		</div>
	</div>
</div>

