<?php
/**
 * Trang chi tiết dùng chung cho nhóm sản phẩm: Sofa (furniture), Giường ngủ (giuong), Bàn ăn (banan).
 *
 * Trước đây là 3 file single-furniture.php / single-giuong.php / single-banan.php giống hệt nhau, chỉ khác tên loại.
 * Mọi chỗ phụ thuộc loại đều suy ra từ $type:
 *   hàm giá \HomeViet\Template_Tags::product_type_cost( $type )
 *   option  '{type}_info_heading1', '{type}_info_heading2', 'single_{type}_footer' (get_option)
 *           '{type}_allow_quote', '{type}_quote_button_text' (fw_get_db_settings_option)
 *
 * Cách gọi: get_template_part( 'template-parts/product/single', null, array( 'type' => 'banan' ) );
 * WordPress chọn template theo tên single-{post_type}.php nên 3 file đó vẫn phải có, mỗi file chỉ gọi sang đây.
 */
$type = isset( $args['type'] ) ? (string) $args['type'] : get_post_type();
if ( ! \HomeViet\Products::exists( $type ) ) {
	return;
}

get_header();

while (have_posts()) {
	the_post();
	global $post;

	$has_land_info = false;

	if(!post_password_required( $post )) {

		$breadth = fw_get_db_post_option($post->ID, 'breadth', '');
		$length = fw_get_db_post_option($post->ID, 'length', '');
		$functions = fw_get_db_post_option($post->ID, 'functions', '');

		$images = fw_get_db_post_option($post->ID, 'images', []);

		if($breadth!='' || $length!='') {
			$has_land_info = true;
		}

		$src = get_the_post_thumbnail_url( $post, 'full' );
		$src_medium = get_the_post_thumbnail_url( $post, 'medium' );

		$attachment = 0;
		if(has_post_thumbnail($post)) {
			$attachment = get_post_thumbnail_id($post);
		}

		?>
		<div id="product-top-info" class="container-xl">
			<h1 id="entry-heading" class="text-center h3 py-3 m-0"><?php the_title(); ?></h1>
			<div class="row">
				<div class="entry-image col-lg-8 mb-2">
					<div class="h-100">
						<div class="position-sticky">
							<div class="single-image mb-3 position-relative">
								<?php
								if(!empty($images)) {
									$src1 = fw_get_attachment_image_src($images[0], 'full');
									$ratio = 100*$src1[2]/$src1[1];
								?>
								<div class="single-gallery">
									<div class="position-relative">
										<div class="single-slider position-relative" style="height:0;padding-bottom:<?=$ratio?>%;">
											<div class="single-slider-wrap position-absolute w-100 h-100 start-0 top-0">
												<div class="slider owl-carousel owl-theme">
												<?php
												foreach ($images as $key => $value) {
													$src = fw_get_attachment_image_src( $value, 'full', false );
													?>
													<img class="owl-lazy" data-src="<?php echo esc_url($src[0]); ?>">
													<?php
												}
												?>
												</div>
											</div>
										</div>
										<div class="position-absolute bottom-0 end-0 z-3 p-2">
											<?php \HomeViet\Template_Tags::product_type_cost( $type ); ?>
										</div>
									</div>
									<div class="navigation-thumbs owl-carousel owl-theme">
									<?php
										foreach ($images as $key => $value) {

											$img_src = fw_get_attachment_image_src( $value, 'large', false );
											?>
											<img class="owl-lazy" data-src="<?=esc_url($img_src[0])?>">
											<?php
										}
									?>
									</div>
								</div>
								<?php
								} else {
								
									the_post_thumbnail('full');
									?>
									<div class="position-absolute bottom-0 end-0 z-3 p-2">
										<?php \HomeViet\Template_Tags::product_type_cost( $type ); ?>
									</div>
									<?php
								}
								?>
							</div>
						</div>
					</div>
				</div>
				<div class="entry-excerpt col-lg-4 mb-2">
					<div class="p-3 border border-dark h-100">
						<div class="general-info position-sticky">
							<?php
							if($has_land_info) {
							?>
							<div class="land-info mb-3">
								<div class="fw-bold mb-2"><?php echo esc_html(get_option($type.'_info_heading1', '')); ?></div>
								<?php if($breadth) { ?>
								<div class="mb-2 d-flex justify-content-between"><span>Chiều ngang:</span><span class="flex-grow-1 border-bottom border-dark">&nbsp;</span><span><?=esc_html($breadth)?>m</span></div>
								<?php } ?>
								<?php if($length) { ?>
								<div class="mb-2 d-flex justify-content-between"><span>Chiều dài:</span><span class="flex-grow-1 border-bottom border-dark">&nbsp;</span><span><?=esc_html($length)?>m</span></div>
								<?php } ?>
							</div>
							<?php
							}
							?>
							<div class="d-flex justify-content-center flex-wrap">
							<?php
							$allow_quote = fw_get_db_post_option($post->ID, 'allow_quote', 'yes');
							$all_allow_quote = fw_get_db_settings_option($type.'_allow_quote', 'yes');
							$allow_quote = ($allow_quote=='yes' && $all_allow_quote=='yes');
							if($allow_quote) {
								echo wp_do_shortcode('order_product', ['attachment'=>$attachment, 'id'=>$post->ID, 'code'=>wp_basename( wp_get_attachment_url($attachment) ), 'type'=>'quote', 'class'=>'btn btn-danger order-product order-product-quote fw-bold text-uppercase text-yellow mx-1 mb-3'], esc_html(fw_get_db_settings_option($type.'_quote_button_text')));	
							}
							?>
							</div>
							<?php

							if($functions) { ?>
							<div class="extra-info mb-3">
								<div class="fw-bold mb-2"><?php echo esc_html(get_option($type.'_info_heading2', '')); ?></div>
								<?php echo wp_format_content($functions); ?>
							</div>
							<?php
							}

							?>
							<?php if(is_active_sidebar( 'product_info' )): ?>
							<div class="widgets">
								<?php dynamic_sidebar('product_info'); ?>
							</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>

		</div>
		<?php
		the_content();
		
		$footer_content = fw_get_db_post_option($post->ID, 'footer_content', 'yes');
		if($footer_content=='yes') {
			$single_footer = get_option('single_'.$type.'_footer', '');
			if(!empty($single_footer)) {
				$footer_post = get_post($single_footer[0]);
				if($footer_post->post_status=='publish') {
					$content = $footer_post->post_content;
					if ( function_exists('fw_ext_page_builder_get_post_content') ) {
						$content = fw_ext_page_builder_get_post_content($footer_post);
					}
					echo '<div id="content-footer">';
					echo wp_get_the_content( $content );
					echo '</div>';
				}
			}
		}

	}
}
get_footer();