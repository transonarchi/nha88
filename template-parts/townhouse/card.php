<?php
/**
 * Card Nhà phố trong danh sách (trang /nha-pho/, trang Phong cách, shortcode [townhouses], REST tải thêm).
 * Module: inc/class-townhouse-list.php. Style: assets/css/townhouse-list.css
 *
 * Gọi trong vòng lặp WP_Query:
 *   get_template_part( 'template-parts/townhouse/card', null, [ 'eager' => true ] );
 *
 * Cả card bấm được nhờ link ở tiêu đề phủ toàn card (CSS ::after), nút "Xem chi tiết" chỉ là phần hiển thị.
 * Thông số trống thì ẩn dòng tương ứng.
 *
 * @var array $args  eager: true = ảnh tải ngay (hàng đầu), false = lazy
 */

use HomeViet\Townhouse;

$post_id = get_the_ID();
$specs   = Townhouse::get_specs( $post_id );
$ids     = Townhouse::get_gallery_ids( $post_id, false );
$eager   = ! empty( $args['eager'] );

// Ảnh đại diện nếu có, không thì ảnh đầu tiên của danh sách ảnh
$thumb_id = (int) get_post_thumbnail_id( $post_id );
if ( $thumb_id <= 0 && ! empty( $ids ) ) {
	$thumb_id = (int) $ids[0];
}
$extra = max( 0, count( $ids ) - 1 );

// Mỗi thông số 1 dòng: "Mặt tiền: 6,2 m", "Chiều cao: 5 tầng"
$meta = [];
if ( $specs['width'] > 0 ) {
	$meta[] = 'Mặt tiền: ' . Townhouse::format_width( $specs['width'] );
}
if ( $specs['floors'] > 0 ) {
	$meta[] = 'Chiều cao: ' . $specs['floors'] . ' tầng';
}
?>
<article class="th-card">
	<div class="th-card__media">
		<?php
		if ( $thumb_id > 0 ) {
			echo wp_get_attachment_image( $thumb_id, 'large', false, [
				'class'    => 'th-card__img',
				'alt'      => get_the_title(),
				'loading'  => $eager ? 'eager' : 'lazy',
				'decoding' => 'async',
				'sizes'    => '(max-width: 575px) 100vw, (max-width: 991px) 50vw, 33vw',
			] );
		} else {
			echo '<div class="th-card__ph" aria-hidden="true"></div>';
		}
		?>
		<?php if ( $extra > 0 ) : ?>
		<span class="th-card__count">+<?php echo esc_html( $extra ); ?> ảnh</span>
		<?php endif; ?>
	</div>
	<div class="th-card__body">
		<h3 class="th-card__title"><a class="th-card__link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( ! empty( $meta ) ) : ?>
		<p class="th-card__specs">
			<?php foreach ( $meta as $line ) : ?>
			<span><?php echo esc_html( $line ); ?></span>
			<?php endforeach; ?>
		</p>
		<?php endif; ?>
		<?php if ( $specs['price'] > 0 ) : ?>
		<p class="th-card__price"><span>Thiết kế trọn gói</span><strong><?php echo esc_html( Townhouse::format_price( $specs['price'] ) ); ?></strong></p>
		<?php endif; ?>
		<span class="th-card__more" aria-hidden="true">Xem chi tiết</span>
	</div>
</article>
