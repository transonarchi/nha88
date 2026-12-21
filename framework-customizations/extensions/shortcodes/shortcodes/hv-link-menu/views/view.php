<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode [hv_link_menu] — Menu nút link
 *
 * Cấu trúc:
 *  <div.hv-lm [.hv-lm--framed]>          ← khung: nền tối + viền (giống .modal-content của modal survey)
 *    <nav.hv-lm__panel>                  ← danh sách nút (không viền)
 *      <a.hv-lm__item [.is-bold] [.popup]> ← 1 link = 1 thẻ <a>; .popup = mở trong modal popup của theme (main.js)
 *        <span.hv-lm__label>Chữ</span>   ← nút chữ (nền be)
 *        <span.hv-lm__arrow>>>></span>   ← nút >>> (nền xanh)
 *      </a>
 *    </nav>
 *  </div>
 *  Tắt "Đóng khung" thì không có class hv-lm--framed => chỉ còn các nút, không nền, không viền.
 *
 * Đo lường GA4: trong GTM dùng trigger "Click - Just Links" với điều kiện Click Classes chứa "hv-lm__item";
 * chữ của link nằm ở biến Click Text, link ở Click URL.
 *
 * @var array $atts
 */

$rows  = ! empty( $atts['items'] ) && is_array( $atts['items'] ) ? $atts['items'] : array();
$items = array();

foreach ( $rows as $row ) {
	if ( ! is_array( $row ) ) {
		continue;
	}
	$label = isset( $row['label'] ) ? trim( sanitize_text_field( $row['label'] ) ) : '';
	// esc_url() trả '' với giao thức không cho phép (javascript:, data:...) => loại luôn dòng đó
	$href = isset( $row['url'] ) ? esc_url( trim( (string) $row['url'] ) ) : '';

	if ( '' === $label || '' === $href ) {
		continue;
	}

	// Popup: main.js chỉ bắt a.popup[href^="http"] → link nội bộ dạng /duong-dan/ đổi thành URL đầy đủ.
	// Link neo (#...) không có trang để mở → không bật popup. Dòng cũ chưa có key 'popup' => tắt.
	$popup = isset( $row['popup'] ) && 'yes' === $row['popup'] && '#' !== $href[0];
	if ( $popup && '/' === $href[0] && ( ! isset( $href[1] ) || '/' !== $href[1] ) ) {
		$href = home_url( $href );
	}

	$items[] = array(
		'label' => $label,
		'href'  => $href,
		'popup' => $popup,
		// Popup mở trong modal của trang, không mở tab mới
		'blank' => ! $popup && isset( $row['open'] ) && 'blank' === $row['open'],
		'bold'  => isset( $row['bold'] ) && 'yes' === $row['bold'],
	);
}

if ( ! $items ) {
	// Chỉ người biên tập thấy nhắc nhở, khách không thấy gì
	if ( current_user_can( 'edit_posts' ) ) {
		echo '<p class="text-warning small">' . esc_html__( '[Menu nút link] Chưa có link nào (cần đủ chữ và link).', 'homeviet' ) . '</p>';
	}
	return;
}

$max_width = isset( $atts['max_width'] ) && '' !== trim( (string) $atts['max_width'] ) ? (int) $atts['max_width'] : 580;
$max_width = max( 200, min( 1200, $max_width ) );

// Shortcode tạo trước khi có tùy chọn này (không có key 'frame') => mặc định đóng khung
$framed = ! isset( $atts['frame'] ) || 'no' !== $atts['frame'];

$arrow_svg = '<svg width="30" height="14" viewBox="0 0 30 14" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
	. '<polyline points="3,2 8,7 3,12"/><polyline points="12,2 17,7 12,12"/><polyline points="21,2 26,7 21,12"/></svg>';
?>
<div class="hv-lm<?php echo $framed ? ' hv-lm--framed' : ''; ?>" style="<?php echo esc_attr( '--hv-lm-max-w:' . $max_width . 'px;' ); ?>">
	<nav class="hv-lm__panel">
		<?php foreach ( $items as $item ) : ?>
			<a class="hv-lm__item<?php echo $item['bold'] ? ' is-bold' : ''; ?><?php echo $item['popup'] ? ' popup' : ''; ?>" href="<?php echo $item['href']; // đã esc_url ở trên ?>"<?php echo $item['blank'] ? ' target="_blank" rel="noopener"' : ''; ?>>
				<span class="hv-lm__label"><?php echo esc_html( $item['label'] ); ?></span>
				<span class="hv-lm__arrow"><?php echo $arrow_svg; // phpcs:ignore WordPress.Security.EscapeOutput -- SVG tĩnh ?></span>
			</a>
		<?php endforeach; ?>
	</nav>
</div>
