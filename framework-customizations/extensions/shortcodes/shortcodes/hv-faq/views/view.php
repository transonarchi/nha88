<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode [hv_faq] — hỏi đáp dạng đóng/mở (accordion)
 *
 * Mẫu WAI-ARIA Accordion: <hN><button aria-expanded aria-controls></hN> + <div role="region">.
 * Nội dung trả lời luôn có trong HTML (Google đọc được), chỉ thu gọn bằng CSS.
 *
 * @var array  $atts
 * @var string $content
 * @var string $tag
 */

$raw_items = ( ! empty( $atts['items'] ) && is_array( $atts['items'] ) ) ? $atts['items'] : array();

// Bỏ các dòng chưa nhập câu hỏi
$items = array();
foreach ( $raw_items as $raw ) {
	$question = isset( $raw['question'] ) ? trim( (string) $raw['question'] ) : '';
	if ( '' === $question ) {
		continue;
	}
	$items[] = array(
		'question' => $question,
		// wp-editor của Unyson đã chạy wpautop khi lưu → chỉ cần lọc HTML an toàn rồi chạy shortcode lồng bên trong
		'answer'   => do_shortcode( wp_kses_post( isset( $raw['answer'] ) ? (string) $raw['answer'] : '' ) ),
	);
}

if ( empty( $items ) ) {
	return;
}

// Thẻ tiêu đề + thẻ câu hỏi (nhỏ hơn 1 cấp)
$title_tags = array( 'h2' => 'h3', 'h3' => 'h4', 'h4' => 'h5' );
$title_tag  = isset( $atts['title_tag'], $title_tags[ $atts['title_tag'] ] ) ? $atts['title_tag'] : 'h2';
$q_tag      = $title_tags[ $title_tag ];

$title       = isset( $atts['title'] ) ? trim( (string) $atts['title'] ) : '';
$open_first  = ! isset( $atts['open_first'] ) || 'yes' === $atts['open_first'];
$single_open = ! isset( $atts['single_open'] ) || 'yes' === $atts['single_open'];
$use_schema  = ! isset( $atts['schema'] ) || 'yes' === $atts['schema'];

$uid = wp_unique_id( 'hv-faq-' );
?>
<div class="hv-faq" data-hv-faq data-single="<?php echo $single_open ? '1' : '0'; ?>">
	<?php if ( '' !== $title ) : ?>
		<<?php echo $title_tag; // whitelist ở trên ?> class="hv-faq__title mb-4"><?php echo esc_html( $title ); ?></<?php echo $title_tag; ?>>
	<?php endif; ?>

	<div class="hv-faq__list d-flex flex-column gap-3">
		<?php foreach ( $items as $i => $item ) :
			$is_open  = $open_first && 0 === $i;
			$btn_id   = $uid . '-q' . $i;
			$panel_id = $uid . '-a' . $i;
			?>
			<div class="hv-faq__item<?php echo $is_open ? ' is-open' : ''; ?>">
				<<?php echo $q_tag; ?> class="hv-faq__heading m-0">
					<button type="button"
						class="hv-faq__toggle d-flex w-100 align-items-center justify-content-between gap-3 text-start border-0 bg-transparent"
						id="<?php echo esc_attr( $btn_id ); ?>"
						aria-controls="<?php echo esc_attr( $panel_id ); ?>"
						aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>">
						<span class="hv-faq__question"><?php echo esc_html( $item['question'] ); ?></span>
						<span class="hv-faq__icon flex-shrink-0 position-relative" aria-hidden="true"></span>
					</button>
				</<?php echo $q_tag; ?>>
				<div class="hv-faq__panel" id="<?php echo esc_attr( $panel_id ); ?>" role="region" aria-labelledby="<?php echo esc_attr( $btn_id ); ?>">
					<div class="hv-faq__panel-inner">
						<div class="hv-faq__answer">
							<?php echo $item['answer']; // đã lọc bằng wp_kses_post() ở trên ?>
						</div>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</div>
<?php
/*
 * JSON-LD FAQPage.
 * Google chỉ chấp nhận 1 FAQPage mỗi trang → dùng cờ toàn cục, chỉ shortcode đầu tiên (có bật schema) xuất.
 * JSON_HEX_TAG đổi < > thành < > → nội dung có "</script>" cũng không phá được thẻ script.
 */
if ( $use_schema && empty( $GLOBALS['hv_faq_schema_printed'] ) ) {
	$GLOBALS['hv_faq_schema_printed'] = true;

	$entities = array();
	foreach ( $items as $item ) {
		$answer_text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $item['answer'] ) ) );
		if ( '' === $answer_text ) {
			continue; // Question không có acceptedAnswer là markup lỗi
		}
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => $item['question'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $answer_text,
			),
		);
	}

	if ( $entities ) {
		$schema = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $entities,
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>';
	}
}
