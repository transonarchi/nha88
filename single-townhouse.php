<?php
/**
 * Trang chi tiết Nhà phố (post type townhouse). Module: inc/class-townhouse.php.
 *
 * Thứ tự DOM = thứ tự mobile: ảnh -> thông tin (kèm form) -> nội dung mô tả thêm.
 * Desktop (>= lg): ảnh bên trái (danh sách dọc), thông tin bên phải (sticky), nội dung mô tả thêm bên dưới.
 * Mobile: ảnh chuyển thành slider (assets/js/townhouse.js).
 *
 * Option dùng:
 *   Theme Settings: townhouse_spec_content (wp_options), townhouse_form_title, townhouse_form_button_text, townhouse_form_placeholder
 *   Bài viết: _th_price, _th_width, _th_floors (post-meta), images, taxonomy townhouse_style
 */

use HomeViet\Townhouse;

get_header();

while ( have_posts() ) {
	the_post();

	if ( post_password_required() ) {
		echo '<div class="container-xl py-5">' . get_the_password_form() . '</div>'; // WP tự escape form mật khẩu
		continue;
	}

	$post_id     = get_the_ID();
	$specs       = Townhouse::get_specs( $post_id );
	$image_ids   = Townhouse::get_gallery_ids( $post_id );
	$spec_doc    = (string) get_option( 'townhouse_spec_content', '' );
	$form_title  = trim( (string) fw_get_db_settings_option( 'townhouse_form_title', 'Đăng ký tư vấn' ) );
	$btn_text    = (string) fw_get_db_settings_option( 'townhouse_form_button_text', 'ĐĂNG KÝ TƯ VẤN' );
	$placeholder = (string) fw_get_db_settings_option( 'townhouse_form_placeholder', 'Nhập số điện thoại của bạn' );
	?>
	<div id="townhouse-top" class="container-xl">
		<h1 id="entry-heading" class="text-center h3 py-3 m-0"><?php the_title(); ?></h1>

		<div class="row">
			<div class="th-media col-lg-8 mb-3">
				<?php if ( ! empty( $image_ids ) ) : ?>
				<div class="th-gallery pswp-gallery">
					<?php
					foreach ( $image_ids as $index => $image_id ) :
						$full = wp_get_attachment_image_src( $image_id, 'full' ); // [url, width, height], đã kiểm tra tồn tại ở get_gallery_ids()
						$alt  = trim( wp_strip_all_tags( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ) );
						if ( '' === $alt ) {
							$alt = get_the_title();
						}
						?>
						<figure class="th-gallery__item m-0">
							<a class="pswp-item" href="<?php echo esc_url( $full[0] ); ?>" data-pswp-width="<?php echo esc_attr( $full[1] ); ?>" data-pswp-height="<?php echo esc_attr( $full[2] ); ?>">
								<?php
								echo wp_get_attachment_image( $image_id, 'large', false, [
									'class'         => 'img-fluid w-100',
									'alt'           => $alt,
									'loading'       => $index ? 'lazy' : 'eager',
									'fetchpriority' => $index ? 'auto' : 'high',
									'sizes'         => '(min-width: 992px) 66vw, 100vw',
								] );
								?>
							</a>
						</figure>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
			</div>

			<div class="th-side col-lg-4 mb-3">
				<aside id="th-info" class="th-info p-3 border">
					<?php if ( $specs['price'] || $specs['width'] || $specs['floors'] || '' !== $specs['style'] ) : ?>
					<dl class="th-specs m-0">
						<?php if ( $specs['price'] ) : ?>
						<div class="th-specs__row"><dt>Thiết kế trọn gói</dt><dd><?php echo esc_html( Townhouse::format_price( $specs['price'] ) ); ?></dd></div>
						<?php endif; ?>
						<?php if ( $specs['width'] ) : ?>
						<div class="th-specs__row"><dt>Chiều ngang</dt><dd><?php echo esc_html( Townhouse::format_width( $specs['width'] ) ); ?></dd></div>
						<?php endif; ?>
						<?php if ( $specs['floors'] ) : ?>
						<div class="th-specs__row"><dt>Số tầng</dt><dd><?php echo esc_html( $specs['floors'] ); ?> tầng</dd></div>
						<?php endif; ?>
						<?php if ( '' !== $specs['style'] ) : ?>
						<div class="th-specs__row"><dt>Phong cách</dt><dd><?php echo esc_html( $specs['style'] ); ?></dd></div>
						<?php endif; ?>
					</dl>
					<?php endif; ?>

					<?php if ( '' !== trim( wp_strip_all_tags( $spec_doc ) ) ) : ?>
					<details class="th-doc">
						<summary class="th-doc__title">Quy cách hồ sơ</summary>
						<div class="th-doc__body"><?php echo wp_format_content( $spec_doc ); // wp_format_content() đã wp_kses_post ?></div>
					</details>
					<?php endif; ?>

					<form class="th-consult mt-3" method="post" action="#" novalidate data-post-id="<?php echo esc_attr( $post_id ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>"<?php echo '' !== $form_title ? ' aria-labelledby="th-consult-title"' : ''; ?>>
						<?php if ( '' !== $form_title ) : ?>
						<div id="th-consult-title" class="th-consult__title h5 fw-bold mb-2 text-center"><?php echo esc_html( $form_title ); ?></div>
						<?php endif; ?>
						<label class="visually-hidden" for="th-phone">Số điện thoại</label>
						<input id="th-phone" class="form-control" type="tel" name="phone" inputmode="tel" autocomplete="tel" maxlength="16" required placeholder="<?php echo esc_attr( $placeholder ); ?>">
						<?php // Honeypot: người dùng không thấy, bot điền vào thì server bỏ qua lượt gửi ?>
						<input id="th-website" class="th-hp" type="text" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true">
						<button class="th-consult__btn btn btn-danger fw-bold text-uppercase w-100 mt-2" type="submit"><?php echo esc_html( $btn_text ); ?></button>
						<div class="th-consult__msg mt-2" role="status" aria-live="polite"></div>
					</form>
				</aside>
			</div>
		</div>
	</div>
	<?php
	// Không bọc container: page builder tự có container riêng, bọc thêm sẽ làm lệch lề nội dung lồng trong
	the_content();
}

get_footer();
