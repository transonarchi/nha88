<?php
/**
 * Loop dùng chung cho nhóm sản phẩm: Sofa (furniture), Giường ngủ (giuong), Bàn ăn (banan).
 *
 * Trước đây là 3 file furniture-loop.php / giuong-loop.php / banan-loop.php giống hệt nhau, chỉ khác tên loại.
 * Mọi chỗ phụ thuộc loại đều suy ra từ $type:
 *   option  '{type}_allow_order', '{type}_links', '{type}_loop_order_button_text'…
 *   class   '{type}-masonry', '{type}-thumbnail', '{type}-push-to-top', 'order-{type}'…
 *   hàm giá \HomeViet\Template_Tags::product_type_cost( $type )
 *   shortcode đặt hàng [order_{type}]
 *
 * Cách gọi: get_template_part( 'template-parts/product/loop', null, array( 'type' => 'banan' ) );
 * Các file {type}-loop.php đã gọi sẵn như vậy → Template_Tags::product_type_list(), REST "Xem thêm" và
 * "Đẩy lên đầu" (get_template_part( $type, 'loop' )) không cần sửa gì.
 *
 * Thêm loại sản phẩm mới cùng kiểu: xem hướng dẫn ở inc/class-products.php.
 */
global $post;

$type = isset( $args['type'] ) ? (string) $args['type'] : get_post_type( $post );
if ( ! \HomeViet\Products::exists( $type ) ) {
	return;
}

$images = fw_get_db_post_option($post->ID, 'images', []);
$attachment = 0;

if(has_post_thumbnail($post)) {
	$attachment = get_post_thumbnail_id($post);
}

$featured = fw_get_db_post_option($post->ID, 'featured', '');

$allow_order = fw_get_db_post_option($post->ID, 'allow_order', 'no');
$all_allow_order = fw_get_db_settings_option($type.'_allow_order', 'yes');
$allow_order = ($allow_order=='yes' && $all_allow_order=='yes');

$allow_premium_order = fw_get_db_post_option($post->ID, 'allow_premium_order', 'no');
$all_allow_premium_order = fw_get_db_settings_option($type.'_allow_premium_order', 'yes');
$allow_premium_order = ($allow_premium_order=='yes' && $all_allow_premium_order=='yes');

$allow_quote = fw_get_db_post_option($post->ID, 'allow_quote', 'yes');
$all_allow_quote = fw_get_db_settings_option($type.'_allow_quote', 'yes');
$allow_quote = ($allow_quote=='yes' && $all_allow_quote=='yes');


$breadth = fw_get_db_post_option($post->ID, 'breadth', '');
$length = fw_get_db_post_option($post->ID, 'length', '');

$display_date = fw_get_db_post_option($post->ID, 'display_date', 'no');
$display_views = fw_get_db_settings_option($type.'_display_views', 'no');

$args = get_query_var('args');

// Nút NHẬN BÁO GIÁ: dựng 1 lần, in ở 2 chỗ
//  - .product-quote-mobile: trong dải giá/đặt hàng ngay dưới ảnh, chỉ hiện trên mobile (< 920px)
//  - .{type}-quote-wrap: trong phần tóm tắt, chỉ hiện từ 920px (giữ nguyên vị trí desktop như cũ)
// Hiện/ẩn theo màn hình bằng CSS trong assets/css/main.css.
$quote_button = '';
if($allow_quote) {
	$quote_button = wp_do_shortcode('order_'.$type, ['attachment'=>$attachment, 'id'=>$post->ID, 'code'=>wp_basename( wp_get_attachment_url($attachment) ), 'type'=>'quote', 'class'=>'btn btn-sm order-'.$type.' order-'.$type.'-quote text-uppercase luxury-button-secondary'], esc_html(fw_get_db_settings_option($type.'_loop_quote_button_text')));
}

?>
<div <?php post_class($type.'-masonry col-md-6'); ?>>
	<div class="inner <?php echo ($featured=='yes')? 'featured':''; ?>">
		<div class="<?=$type?>-thumbnail">
			<div class="top-left-wrap position-absolute top-0 start-0 p-2 z-3">
			<?php
			$design_file_original_url = fw_get_db_post_option($post->ID, 'design_file_original_url', []);
			$design_file = fw_get_db_post_option($post->ID, 'design_file', []);
			$design_file_url = fw_get_db_post_option($post->ID, 'design_file_url', '');
			$file_url = '';
			if($design_file) {
				$file_url = $design_file['url'];
			} elseif ($design_file_url!='') {
				$file_url = $design_file_url;
			}
			if(has_role('administrator') && ($file_url!='' || $design_file_original_url!='')) {
			?>
				<div class="d-flex">
				<?php
				if($file_url) {
					?>
					<a class="text-uppercase btn-shadow btn btn-sm btn-danger text-yellow fw-bold me-2" href="<?=esc_url($file_url)?>" title="File thiết kế" target="_blank">File</a>
					<?php
				}

				if($design_file_original_url) {
					?>
					<a class="text-uppercase btn-shadow btn btn-sm btn-danger text-yellow fw-bold me-2" href="<?=esc_url($design_file_original_url)?>" title="File ảnh gốc" target="_blank">File ảnh gốc</a>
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
					<a class="popup" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'full' ); ?></a>
					<div class="entry-views position-absolute start-0 p-2">
						<div class="d-flex align-items-end flex-wrap">
							<?php
							if($display_views=='yes') {
							?>
							<div class="views-wrap text-center me-2" data-id="<?=$post->ID?>">
								<span>Lượt xem: </span>
								<span class="views">...</span>
							</div>
							<?php
							}
							?>
						</div>
					</div>
				</div>
				<?php
				// Dải giá + nút (NHẬN BÁO GIÁ trên mobile, giá, ĐẶT HÀNG) nằm NGOÀI khung ảnh, xếp bình thường ngay dưới ảnh.
				// .product-values-anchor: dưới 1200px không làm gì; từ 1200px thành mốc cao 0 ngay mép dưới ảnh
				// để dải giá đè lên góc phải dưới ảnh như trước (xem main.css).
				?>
				<div class="product-values-anchor">
					<div class="entry-price d-flex align-items-center justify-content-end product-values-wrap<?php echo ($quote_button && $allow_order && $allow_premium_order) ? ' product-values-2rows' : ''; ?>">
						<?php if($quote_button) { ?>
						<div class="product-quote-mobile"><?=$quote_button?></div>
						<?php } ?>
						<?php
						ob_start();
						\HomeViet\Template_Tags::product_type_cost( $type );
						$product_cost = ob_get_clean();
						if($product_cost!='') {
							?>
							<div class="ms-2"><?=$product_cost?></div>
							<?php
						}
						?>
						<div class="d-flex flex-wrap position-relative">
							<?php if(has_role('administrator')) { ?>
							<button type="button" class="btn btn-sm btn-warning <?=$type?>-push-to-top position-absolute end-0<?php
							if ($allow_order || $allow_premium_order) {
								echo ' mb-2';
							} else if($product_cost!='') {
								echo ' mb-4';
							}
							?>" title="Đẩy lên đầu" data-id="<?=$post->ID?>" data-args="<?=esc_attr(json_encode($args))?>"><span class="dashicons dashicons-arrow-up-alt"></span></button>
							<?php } ?>
							<?php
							if($allow_order) {
								echo wp_do_shortcode('order_'.$type, ['attachment'=>$attachment, 'id'=>$post->ID, 'code'=>wp_basename( wp_get_attachment_url($attachment) ), 'type'=>'normal', 'class'=>'btn btn-sm btn-danger order-'.$type.' fw-bold text-uppercase text-yellow ms-2'], esc_html(fw_get_db_settings_option($type.'_loop_order_button_text')));	
							}
							if($allow_premium_order) {
								echo wp_do_shortcode('order_'.$type, ['attachment'=>$attachment, 'id'=>$post->ID, 'code'=>wp_basename( wp_get_attachment_url($attachment) ), 'type'=>'premium', 'class'=>'btn btn-sm btn-danger order-'.$type.' order-'.$type.'-premium fw-bold text-uppercase text-yellow ms-2'], esc_html(fw_get_db_settings_option($type.'_loop_order_premium_button_text')));
							}
							?>
						</div>
					</div>
				</div>
				<?php
				if(!empty($images)) {
					$src1 = fw_get_attachment_image_src($images[0], 'full');
					if($src1) {
						$ratio = 100*$src1[2]/$src1[1];
						?>
						<div class="loop-gallery position-relative" style="height:0;padding-bottom:<?=($ratio/3)?>%;">
							<div class="position-absolute w-100 h-100 start-0 top-0">
								<div class="loop-gallery-slider owl-carousel owl-theme pswp-gallery">
								<?php
								foreach (hv_pswp_items($images) as $key => $_pswp) {
									$value = $_pswp['upload'];
									$src_full = $_pswp['src']; // chỉ ảnh còn tồn tại, xem hv_pswp_items()
									$src_medium = fw_get_attachment_image_url( $value['attachment_id'], 'medium' );
									?>
									<a href="<?=esc_url($src_full[0])?>" data-pswp-width="<?=$src_full[1]?>" data-pswp-height="<?=$src_full[2]?>" class="d-block position-relative pswp-item" style="height:0;padding-bottom:<?=$ratio?>%;">
										<img class="owl-lazy position-absolute top-0 start-0 w-100 h-100 object-fit-cover" data-src="<?=esc_url($src_medium)?>">
									</a>
									<?php
								}
								?>
								</div>
							</div>
						</div>
						<?php
					}
				}
				?>
			</div>
			<?php
			if(has_role('administrator')) {
				$fb_publish_date = fw_get_db_post_option( $post->ID, 'fb_publish_date', '' );
				?>
				<div class="position-absolute end-0 top-0 p-1 z-3 d-flex align-items-center bg-dark">
					<div class="fb_publish_date<?php echo ($fb_publish_date!='')?' px-2':''; ?>"><?=esc_html($fb_publish_date)?></div>
					<div class="input-group input-group-sm fb_publish_date-input d-none me-2">
						<input type="text" class="form-control" value="<?=esc_attr($fb_publish_date)?>" data-backup="<?=esc_attr($fb_publish_date)?>">
						<button type="button" class="btn btn-primary fb_publish_date-save" data-postid="<?=esc_attr($post->ID)?>">Lưu</button>
					</div>
					<span class="btn btn-sm btn-secondary fb_publish_date-toggle-edit" title="Sửa ngày đăng facebook"><span class="dashicons dashicons-edit"></span></span>
				</div>
				<?php
			}

			?>
		</div>
		<div class="<?=$type?>-summary position-relative">
			<?php
			$general_display_option_price = fw_get_db_settings_option($type.'_display_option_price', 'yes');
			// Cài đặt riêng của bài: 'no' = theo cài đặt chung, 'show' = hiện, 'hide' = ẩn.
			// (Trước đây biến này bị gán false ngay sau khi đọc nên cả cài đặt chung lẫn riêng đều vô hiệu.)
			$post_display_option_price = fw_get_db_post_option($post->ID, 'display_option_price', 'no');

			$display_option_price = false;

			if($post_display_option_price=='no') {
				if($general_display_option_price=='yes') {
					$display_option_price = true;
				}
			} elseif ($post_display_option_price=='show') {
				$display_option_price = true;
			}

			if($display_option_price) {
				$prices = fw_get_db_post_option($post->ID, 'prices');
				if($prices) {
					$image_src = wp_get_attachment_image_src( $attachment, 'large' );
					$src = ($image_src) ? $image_src[0] : '';

					$image_src_full = wp_get_attachment_image_src( $attachment, 'full' );
					$src_full = ($image_src_full) ? $image_src_full[0] : '';
					?>
					<div class="text-center">
					<?php
					foreach ($prices as $key => $value) {
						?>
						<div class="mb-2">
							<a class="btn-group order-<?=$type?>" style="cursor: pointer;" href="#order-<?=$type?>" data-attachment="<?=absint($attachment)?>" data-code="<?=esc_attr(wp_basename( wp_get_attachment_url($attachment) ))?>" data-src="<?=esc_url($src_full)?>" data-src-medium="<?=esc_url($src)?>" data-type="option<?=$key?>" data-id="<?=absint($post->ID)?>" data-bs-toggle="modal">
								<span class="btn btn-sm btn-danger fw-bold text-uppercase text-yellow"><?=esc_html($value['price_value'])?></span>
								<span class="btn btn-sm btn-danger fw-bold text-uppercase text-yellow">CHỌN</span>
							</a>
						</div>
						<?php
					}
					?>
					</div>
					<?php
				}
			}

			$product_links = fw_get_db_settings_option($type.'_links', []);
			if(!empty($product_links)) {
				echo '<div class="product-links d-flex justify-content-center flex-wrap pt-2">';
				foreach ($product_links as $key => $value) {
					?>
					<a href="<?php echo esc_url($value['url']); ?>" class="btn btn-sm btn-danger fw-bold text-yellow mx-1 mt-1 popup product-link"><?=esc_html($value['name'])?></a>
					<?php
				}
				echo '</div>';
			}

			if($quote_button) {
				?>
				<div class="text-center <?=$type?>-quote-wrap mb-2"><?=$quote_button?></div>
				<?php
			}
			?>
			
			<h3 class="entry-title fw-bold text-center<?php echo ($allow_order)?' mt':''; ?>">
				<?php the_title(); ?>
			</h3>

			<?php if($breadth!='' && $length!='') { ?>
			<div class="d-flex justify-content-center align-items-center mt-2 flex-wrap text-shadow">
				<?php
				if($breadth!='' && $length!='') {
					$breadth = floatval($breadth);
					$length = floatval($length);
				?>
				<div class="dimension d-flex align-items-center">
					<span class="d-inline-block me-1">Chiều ngang:</span><span class="d-inline-block"><?php echo number_format($breadth, 1, '.',','); ?>m</span>
					<span class="d-inline-block sep mx-2"></span>
					<span class="d-inline-block me-1">Chiều dài:</span><span class="d-inline-block"><?php echo number_format($length, 1, '.',','); ?>m</span>
				</div>
				
				<?php
				}
				?>
			</div>
			<?php } ?>
			<?php
			if(current_user_can('edit_posts')) {
				$links = fw_get_db_post_option($post->ID, 'links', null);
				if($links) {
					?>
					<div class="d-flex justify-content-center align-items-center mt-2 flex-wrap">
					<?php
					foreach ($links as $key => $value) {
						?>
						<a class="btn btn-sm m-1 btn-warning" href="<?=esc_url($value['url'])?>"><?=esc_html($value['name'])?></a>
						<?php
					}
					?>
					</div>
					<?php
				}
			}
			?>
			<div class="d-flex justify-content-center align-items-center mt-2 flex-wrap">
				<a href="<?php the_permalink(); ?>" class="view-detail btn luxury-button d-block rounded-1 mt-1 popup">
					<span>Xem chi tiết</span>
				</a>
			</div>
			
			<?php if($display_date=='yes') { ?>
			<div class="my-2 text-center">
				Ngày đăng: <?php echo get_the_date('l, d F, Y').' lúc '.get_the_date('H:i'); ?>
			</div>
			<?php } ?>
			<?php edit_post_link( '<span class="dashicons dashicons-edit"></span>' ); ?>
			<?php
			if(''!=$post->post_excerpt) {
			?>
			<div class="entry-excerpt mt-2">
				<?php echo wp_format_content($post->post_excerpt); ?>
			</div>
			<?php
			}

			if(has_role('administrator')) {
				?>
				<div class="position-absolute start-0 bottom-0 p-1 z-3"><?=esc_html($post->ID)?></div>
				<?php
			}
			?>
		</div>
	</div>
</div>

