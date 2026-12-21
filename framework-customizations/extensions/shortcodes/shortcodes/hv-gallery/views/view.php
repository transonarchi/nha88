<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode [hv_gallery] — masonry Bootstrap 5 + PhotoSwipe 5
 *
 * @var array  $atts
 * @var string $content
 * @var string $tag
 */
require_once dirname( dirname( __FILE__ ) ) . '/includes/helpers.php';

$medias = ( ! empty( $atts['medias'] ) && is_array( $atts['medias'] ) ) ? $atts['medias'] : array();
if ( empty( $medias ) ) {
	return;
}

/*
 * Cột Bootstrap + sizes cho ảnh responsive.
 * sizes giúp trình duyệt tải đúng bản ảnh vừa với cột (không tải ảnh 1024px cho cột 300px).
 */
$columns = isset( $atts['columns'] ) ? (string) $atts['columns'] : '4';
$layouts = array(
	'2' => array( 'col-12 col-md-6', '(min-width: 768px) 50vw, 100vw' ),
	'3' => array( 'col-6 col-lg-4', '(min-width: 992px) 33vw, 50vw' ),
	'4' => array( 'col-6 col-md-4 col-lg-3', '(min-width: 992px) 25vw, (min-width: 768px) 33vw, 50vw' ),
);
if ( ! isset( $layouts[ $columns ] ) ) {
	$columns = '4';
}
list( $col_class, $sizes ) = $layouts[ $columns ];

$gap = isset( $atts['gap'] ) && in_array( (string) $atts['gap'], array( '0', '1', '2', '3', '4' ), true ) ? (string) $atts['gap'] : '3';

/*
 * Kiểu hiển thị: masonry (mặc định, giữ nguyên như cũ) hoặc so le (3 mức).
 * Shortcode cũ chưa có option này → masonry.
 */
$layout  = isset( $atts['layout'] ) ? (string) $atts['layout'] : 'masonry';
$stagger = '';
if ( in_array( $layout, array( 'stagger_soft', 'stagger_normal', 'stagger_strong' ), true ) ) {
	$stagger = substr( $layout, 8 ); // soft | normal | strong
}

$grid_class = 'hv-gallery row g-' . $gap;
if ( $stagger ) {
	$grid_class .= ' hv-gallery--stagger hv-gallery--stagger-' . $stagger . ' hv-gallery--cols-' . $columns;
}

$items = hv_gallery_prepare_items( $medias, $sizes );
if ( empty( $items ) ) {
	return;
}

/*
 * "Xem thêm": 0 = hiện tất cả.
 * PHP in đủ mọi item nhưng ẩn sẵn (d-none) các item sau N mục đầu → không "nháy" cả gallery
 * trước khi JS chạy, ảnh lazy của item ẩn chưa bị tải. Mỗi lần bấm nút, JS bỏ d-none cho N mục tiếp theo.
 *
 * Tắt nút (pagination = no): chỉ in N mục đầu, KHÔNG in phần còn lại → HTML nhẹ hơn.
 */
$per_page  = isset( $atts['per_page'] ) ? absint( $atts['per_page'] ) : 12;
$load_more = ! isset( $atts['pagination'] ) || 'no' !== $atts['pagination'];

if ( $per_page && ! $load_more ) {
	$items = array_slice( $items, 0, $per_page );
}
if ( count( $items ) <= $per_page ) {
	$per_page = 0; // đủ hiện hết trong 1 lượt → không cần nút
}

$load_more_text = isset( $atts['load_more_text'] ) ? trim( (string) $atts['load_more_text'] ) : '';
if ( '' === $load_more_text ) {
	$load_more_text = __( 'Xem thêm', 'homeviet' );
}
?>
<div class="hv-gallery-wrap">
<div class="<?php echo esc_attr( $grid_class ); ?>" data-hv-gallery data-per-page="<?php echo esc_attr( $per_page ); ?>">
	<?php foreach ( $items as $index => $item ) :
		$is_lightbox = in_array( $item['kind'], array( 'image', 'video', 'embed' ), true );
		$pswp_type   = array( 'video' => 'hv-video', 'embed' => 'hv-embed' );
		$is_hidden   = $per_page && $index >= $per_page;
		$has_caption = '' !== $item['caption'];
		$caption_id  = $has_caption ? wp_unique_id( 'hv-gallery-caption-' ) : '';
		// Tỉ lệ cao/rộng (%) cho .ratio của Bootstrap. number_format() với '.' để không bị dấu phẩy theo locale
		$ratio_pct   = $item['w'] > 0 ? $item['h'] / $item['w'] * 100 : 56.25;
		/*
		 * So le: biến thể 1–8 theo thứ tự item trong cả danh sách → khi bấm "Xem thêm",
		 * mẫu lệch nối tiếp liền mạch thay vì bắt đầu lại từ biến thể 1.
		 */
		$stagger_class = $stagger ? ' hv-stg-' . ( $index % 8 + 1 ) : '';
		?>
		<div class="hv-gallery__col <?php echo esc_attr( $col_class . $stagger_class ); ?><?php echo $is_hidden ? ' d-none' : ''; // d-none = item chưa hiện; JS bỏ class này khi bấm "Xem thêm" ?>">
			<a class="hv-gallery__item hv-gallery__item--<?php echo esc_attr( $item['kind'] ); ?> position-relative d-block overflow-hidden text-reset text-decoration-none"
				href="<?php echo esc_url( $item['href'] ); ?>"
				aria-label="<?php echo esc_attr( $item['label'] ); ?>"
				<?php if ( $has_caption ) : // data-hv-caption: JS dùng để nhận biết item có mô tả (chạm 1 lần hiện mô tả trên mobile) ?>
					data-hv-caption
					aria-describedby="<?php echo esc_attr( $caption_id ); ?>"
				<?php endif; ?>
				<?php if ( $is_lightbox ) : ?>
					data-pswp-width="<?php echo esc_attr( $item['w'] ); ?>"
					data-pswp-height="<?php echo esc_attr( $item['h'] ); ?>"
					<?php if ( isset( $pswp_type[ $item['kind'] ] ) ) : ?>
						data-pswp-type="<?php echo esc_attr( $pswp_type[ $item['kind'] ] ); ?>"
						data-hv-src="<?php echo esc_url( $item['src'] ); ?>"
					<?php endif; ?>
				<?php else : ?>
					target="_blank" rel="noopener"
				<?php endif; ?>
			>
				<?php // .ratio (Bootstrap) giữ đúng chiều cao ngay từ đầu → Masonry xếp đúng kể cả khi ảnh lazy chưa tải.
				// Phần tử con trực tiếp (img / video / placeholder) tự được Bootstrap phủ kín khung. ?>
				<span class="hv-gallery__media ratio d-block" style="--bs-aspect-ratio: <?php echo esc_attr( number_format( $ratio_pct, 4, '.', '' ) ); ?>%;">
					<?php echo $item['thumb']; // HTML đã escape trong hv_gallery_prepare_items() / wp_get_attachment_image() ?>
				</span>

				<?php if ( 'image' !== $item['kind'] ) : ?>
					<span class="hv-gallery__play position-absolute top-50 start-50 translate-middle z-1 rounded-circle pe-none" aria-hidden="true"></span>
				<?php endif; ?>

				<?php if ( $has_caption ) : ?>
					<?php // Mô tả: lớp phủ dưới khung (position-absolute bottom-0), mặc định ẩn — hiện bằng CSS khi hover / JS khi chạm.
					// esc_html() trước, nl2br() sau → chỉ có thẻ <br> do mình thêm, không có HTML nào từ người nhập. ?>
					<span class="hv-gallery__caption position-absolute start-0 end-0 bottom-0 z-2 d-block pe-none text-white text-start small lh-base pt-4 px-2 pb-2 pt-sm-5 px-sm-3 pb-sm-3" id="<?php echo esc_attr( $caption_id ); ?>"><span class="hv-gallery__caption-text text-break"><?php echo nl2br( esc_html( $item['caption'] ) ); ?></span></span>
				<?php endif; ?>
			</a>
		</div>
	<?php endforeach; ?>
</div>

<?php if ( $per_page ) : ?>
	<?php // Nút dùng style chung của theme (button button-capsule button-outline – assets/css/main.css).
	// hidden: JS bỏ thuộc tính này khi khởi tạo → JS lỗi thì không hiện nút "chết" không bấm được.
	// aria-live: đọc cho trình đọc màn hình biết đã hiện bao nhiêu mục sau mỗi lần bấm. ?>
	<div class="hv-gallery__more text-center mt-4" hidden><?php // KHÔNG dùng d-flex: display:flex !important của Bootstrap sẽ đè thuộc tính hidden ?>
		<button type="button" class="hv-gallery__more-btn button button-capsule button-outline"
			data-l10n-status="<?php esc_attr_e( 'Đang hiển thị %1$d / %2$d mục', 'homeviet' ); ?>">
			<span><?php echo esc_html( $load_more_text ); ?></span>
		</button>
	</div>
	<p class="hv-gallery__more-status visually-hidden" aria-live="polite"></p>
<?php endif; ?>
</div>
