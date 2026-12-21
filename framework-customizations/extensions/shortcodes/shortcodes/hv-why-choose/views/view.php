<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode [hv_why_choose] — "Vì sao chọn …"
 *
 * Cấu trúc:
 *  - .hv-wc__head : tiêu đề (trái) + nút viền tròn (phải).
 *  - .hv-wc__grid : CSS grid; bố cục do class .hv-wc--featured / --grid-3 / --grid-2 quyết định (xem styles.css).
 *  - Mỗi thẻ: ảnh phủ kín + lớp phủ gradient + con số lớn + mô tả (+ mũi tên nếu có link).
 *    Có link → thẻ là thẻ <a> (bấm cả thẻ); không link → <div>.
 *  - Con số in sẵn đầy đủ trong HTML (SEO, không JS vẫn đúng); scripts.js đếm từ 0 lên khi thẻ vào khung nhìn.
 *
 * @var array $atts
 */

$items = ! empty( $atts['items'] ) && is_array( $atts['items'] ) ? $atts['items'] : array();
if ( ! $items ) {
	if ( current_user_can( 'edit_posts' ) ) {
		echo '<p class="text-warning small">' . esc_html__( '[Vì sao chọn chúng tôi] Chưa có thẻ nào.', 'homeviet' ) . '</p>';
	}
	return;
}

$title       = isset( $atts['title'] ) ? trim( (string) $atts['title'] ) : '';
$title_tag   = isset( $atts['title_tag'] ) && in_array( $atts['title_tag'], array( 'h2', 'h3', 'p' ), true ) ? $atts['title_tag'] : 'h2';
$layout      = isset( $atts['layout'] ) && in_array( $atts['layout'], array( 'featured', 'grid-3', 'grid-2' ), true ) ? $atts['layout'] : 'featured';
$row_height  = isset( $atts['row_height'] ) ? max( 200, min( 480, (int) $atts['row_height'] ) ) : 280;
$overlay     = isset( $atts['overlay'] ) ? max( 0, min( 100, (int) $atts['overlay'] ) ) : 70;
$use_counter = ! isset( $atts['counter'] ) || 'no' !== $atts['counter'];

/**
 * Chuẩn hoá link: trả về array( href đã esc_url, chuỗi thuộc tính thêm, class thêm ).
 * Popup dùng cơ chế a.popup[href^="http"] có sẵn trong assets/js/main.js (giống [cta_banner]).
 */
$hv_wc_link = function ( $url, $open ) {
	$url  = trim( (string) $url );
	$href = '' !== $url ? esc_url( $url ) : '';
	if ( '' === $href ) {
		return array( '', '', '' );
	}
	if ( 'blank' === $open ) {
		return array( $href, ' target="_blank" rel="noopener"', '' );
	}
	if ( 'popup' === $open && preg_match( '~^https?://~i', $url ) ) {
		return array( $href, '', ' popup' );
	}
	return array( $href, '', '' );
};

/* ---------- Nút ở đầu khối ---------- */
$button_text = isset( $atts['button_text'] ) ? trim( (string) $atts['button_text'] ) : '';
list( $btn_href, $btn_attr, $btn_cls ) = $hv_wc_link(
	isset( $atts['button_url'] ) ? $atts['button_url'] : '',
	isset( $atts['button_open'] ) ? $atts['button_open'] : 'self'
);
$has_button = '' !== $button_text && '' !== $btn_href;

/* ---------- Khối ngoài ---------- */
$classes = array( 'hv-wc', 'hv-wc--' . $layout );
if ( $use_counter ) {
	$classes[] = 'hv-wc--counter';
}
$style = sprintf(
	'--hv-wc-row-h:%dpx;--hv-wc-overlay:%s;',
	$row_height,
	number_format( $overlay / 100, 2, '.', '' )
);

/*
 * sizes cho srcset: thẻ lớn ~40% màn hình desktop, thẻ nhỏ ~60% (featured) hoặc 1/3 – 1/2 (grid).
 * Ghi sát thực tế để trình duyệt không tải ảnh quá to.
 */
$sizes_map = array(
	'featured' => array( '(min-width: 992px) 42vw, (min-width: 768px) 100vw, 100vw', '(min-width: 992px) 60vw, (min-width: 768px) 50vw, 100vw' ),
	'grid-3'   => array( '(min-width: 992px) 33vw, (min-width: 768px) 100vw, 100vw', '(min-width: 992px) 33vw, (min-width: 768px) 50vw, 100vw' ),
	'grid-2'   => array( '(min-width: 768px) 50vw, 100vw', '(min-width: 768px) 50vw, 100vw' ),
);

$arrow_svg = '<svg class="hv-wc__arrow-svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 12h16M14 6l6 6-6 6"/></svg>';
?>
<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" style="<?php echo esc_attr( $style ); ?>">

	<?php if ( '' !== $title || $has_button ) : ?>
		<div class="hv-wc__head d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 mb-lg-5">
			<?php if ( '' !== $title ) : ?>
				<<?php echo $title_tag; // whitelist h2|h3|p ?> class="hv-wc__title mb-0"><?php echo esc_html( $title ); ?></<?php echo $title_tag; ?>>
			<?php endif; ?>

			<?php if ( $has_button ) : ?>
				<a class="hv-wc__btn button button-capsule button-outline text-decoration-none flex-shrink-0<?php echo esc_attr( $btn_cls ); ?>" href="<?php echo $btn_href; // đã esc_url() ?>"<?php echo $btn_attr; // chuỗi cố định ?>><span><?php echo esc_html( $button_text ); ?></span></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<div class="hv-wc__grid">
		<?php
		foreach ( array_values( $items ) as $i => $item ) :
			$image_id = ! empty( $item['image']['attachment_id'] ) ? absint( $item['image']['attachment_id'] ) : 0;
			$number   = isset( $item['number'] ) ? trim( (string) $item['number'] ) : '';
			$text     = isset( $item['text'] ) ? trim( (string) $item['text'] ) : '';

			if ( ! $image_id && '' === $number && '' === $text ) {
				continue;
			}

			list( $href, $link_attr, $link_cls ) = $hv_wc_link(
				isset( $item['link_url'] ) ? $item['link_url'] : '',
				isset( $item['link_open'] ) ? $item['link_open'] : 'self'
			);

			$is_first = 0 === $i;
			$card_tag = '' !== $href ? 'a' : 'div';
			$card_cls = 'hv-wc__card position-relative overflow-hidden d-block text-white text-decoration-none' . ( $is_first ? ' hv-wc__card--lead' : '' ) . ( '' !== $href ? ' hv-wc__card--link' : '' ) . $link_cls;

			$img_html = '';
			if ( $image_id && wp_attachment_is_image( $image_id ) ) {
				$img_attr = array(
					'class'    => 'hv-wc__img position-absolute top-0 start-0 w-100 h-100 object-fit-cover',
					'loading'  => 'lazy',
					'decoding' => 'async',
					'sizes'    => $sizes_map[ $layout ][ $is_first ? 0 : 1 ],
				);
				// Ảnh trang trí (chữ đã nằm trên thẻ) → alt rỗng nếu Thư viện chưa đặt alt, tránh đọc trùng
				if ( '' === trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ) ) {
					$img_attr['alt'] = '';
				}
				$img_html = wp_get_attachment_image( $image_id, 'full', false, $img_attr );
			}
			?>
			<<?php echo $card_tag; // a|div ?> class="<?php echo esc_attr( $card_cls ); ?>"<?php
			if ( '' !== $href ) {
				echo ' href="' . $href . '"' . $link_attr; // $href đã esc_url(), $link_attr chuỗi cố định
			}
			?>>
				<?php echo $img_html; // HTML do wp_get_attachment_image() tạo, đã escape ?>
				<span class="hv-wc__overlay position-absolute top-0 start-0 w-100 h-100 pe-none" aria-hidden="true"></span>

				<span class="hv-wc__body position-absolute bottom-0 start-0 w-100 d-flex align-items-end gap-3">
					<span class="hv-wc__content d-block flex-grow-1">
						<?php if ( '' !== $number ) : ?>
							<span class="hv-wc__number d-block"<?php echo $use_counter ? ' data-hv-count' : ''; ?>><?php echo esc_html( $number ); ?></span>
						<?php endif; ?>
						<?php if ( '' !== $text ) : ?>
							<span class="hv-wc__text d-block"><?php echo nl2br( esc_html( $text ) ); ?></span>
						<?php endif; ?>
					</span>
					<?php if ( '' !== $href ) : ?>
						<span class="hv-wc__arrow flex-shrink-0"><?php echo $arrow_svg; // SVG cố định ?></span>
					<?php endif; ?>
				</span>
			</<?php echo $card_tag; ?>>
		<?php endforeach; ?>
	</div>
</div>
