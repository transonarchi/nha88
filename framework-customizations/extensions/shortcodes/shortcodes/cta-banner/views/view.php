<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode [cta_banner]
 *
 * @var array $atts
 */

$image_id    = ! empty( $atts['image']['attachment_id'] ) ? absint( $atts['image']['attachment_id'] ) : 0;
$text        = isset( $atts['text'] ) ? trim( (string) $atts['text'] ) : '';
$button_text = isset( $atts['button_text'] ) ? trim( (string) $atts['button_text'] ) : '';
$button_url  = isset( $atts['button_url'] ) ? trim( (string) $atts['button_url'] ) : '';

// Không có ảnh lẫn chữ → không in gì
if ( ! $image_id && '' === $text ) {
	return;
}

// Thẻ của dòng chữ: chỉ nhận giá trị trong whitelist (không in thẳng giá trị người nhập vào tên thẻ)
$text_tag = isset( $atts['text_tag'] ) && in_array( $atts['text_tag'], array( 'p', 'h2', 'h3' ), true ) ? $atts['text_tag'] : 'p';

$height = isset( $atts['height'] ) && in_array( (string) $atts['height'], array( 'ratio', '50', '70', '100' ), true ) ? (string) $atts['height'] : 'ratio';

// Lớp phủ 0–90% → 0–0.9
$overlay = isset( $atts['overlay'] ) ? min( 90, max( 0, (int) $atts['overlay'] ) ) : 45;

$hover_zoom = ! isset( $atts['hover_zoom'] ) || 'no' !== $atts['hover_zoom'];

/* ---------- Ảnh nền ---------- */
$img_html  = '';
$ratio_pct = 51; // dự phòng khi thiếu kích thước ảnh (≈ 2000×1020 như mẫu)
if ( $image_id ) {
	$full = wp_get_attachment_image_src( $image_id, 'full' );
	if ( $full && $full[1] > 0 ) {
		$ratio_pct = $full[2] / $full[1] * 100;
	}

	$img_html = wp_get_attachment_image( $image_id, 'full', false, array(
		'class'    => 'hv-cta-banner__img position-absolute top-0 start-0 w-100 h-100 object-fit-cover',
		'loading'  => 'lazy',   // banner CTA thường ở cuối trang
		'decoding' => 'async',
		'sizes'    => '100vw',  // ảnh phủ hết bề ngang → trình duyệt chọn bản srcset vừa màn hình
	) );
}

/* ---------- Nút ---------- */
$button_open = isset( $atts['button_open'] ) && in_array( $atts['button_open'], array( 'self', 'blank', 'popup' ), true ) ? $atts['button_open'] : 'self';

// esc_url() mặc định cho phép http(s), mailto, tel, sms… và loại bỏ javascript:
$button_href = '' !== $button_url ? esc_url( $button_url ) : '';
// Link neo "#id" hoặc link tương đối "/lien-he/": esc_url() giữ nguyên, không cần xử lý thêm
$has_button  = '' !== $button_text && '' !== $button_href;

$button_attr = '';
// button button-capsule button-outline: style nút chung của theme (assets/css/main.css),
// giống nút "Đặt lịch hẹn" ở form và nút của shortcode introduction / social / teamboard
$button_cls  = 'hv-cta-banner__btn button button-capsule button-outline text-decoration-none';
if ( $has_button ) {
	if ( 'blank' === $button_open ) {
		$button_attr = ' target="_blank" rel="noopener"';
	} elseif ( 'popup' === $button_open && preg_match( '~^https?://~i', $button_url ) ) {
		// main.js bắt a.popup[href^="http"] → mở trong #modal-popup-content
		$button_cls .= ' popup';
	}
}

/* ---------- Class + style của khối ---------- */
$classes = array( 'hv-cta-banner', 'position-relative', 'overflow-hidden', 'text-white', 'hv-cta-banner--h-' . $height );
if ( $hover_zoom ) {
	$classes[] = 'hv-cta-banner--zoom';
}

$style = '--hv-cta-overlay:' . number_format( $overlay / 100, 2, '.', '' ) . ';';
if ( 'ratio' === $height ) {
	// Giữ đúng tỉ lệ ảnh ngay từ đầu (ảnh lazy chưa tải vẫn không nhảy layout)
	$style .= '--hv-cta-ratio:' . number_format( $ratio_pct, 4, '.', '' ) . '%;';
}
?>
<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" style="<?php echo esc_attr( $style ); ?>">
	<?php echo $img_html; // HTML do wp_get_attachment_image() tạo, đã escape ?>
	<span class="hv-cta-banner__overlay position-absolute top-0 start-0 w-100 h-100 pe-none" aria-hidden="true"></span>

	<div class="hv-cta-banner__content position-absolute top-0 start-0 w-100 h-100 z-1 d-flex flex-column align-items-center justify-content-center text-center px-3 py-4">
		<?php if ( '' !== $text ) : ?>
			<<?php echo $text_tag; // whitelist p|h2|h3 ?> class="hv-cta-banner__text text-white fw-normal mb-0"><?php echo nl2br( esc_html( $text ) ); ?></<?php echo $text_tag; ?>>
		<?php endif; ?>

		<?php if ( $has_button ) : ?>
			<a class="<?php echo esc_attr( $button_cls ); ?>" href="<?php echo $button_href; // đã esc_url() ở trên ?>"<?php echo $button_attr; // chuỗi cố định ?>><span><?php echo esc_html( $button_text ); ?></span></a>
		<?php endif; ?>
	</div>
</div>
