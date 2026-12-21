<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode [category_posts_side_tabs]
 *
 *  ┌ cột trái ─────────┐ ┌ cột phải ──────────────────────────────┐
 *  │ Tiêu đề            │ │ Lưới bài = giao diện loop của loại bài  │
 *  │ Mô tả              │ │ (post-loop, interior-loop, …) y như     │
 *  │ (tab) (tab) (tab)  │ │ shortcode lẻ category_posts, interiors… │
 *  │ Xem tất cả →       │ │                                         │
 *  └────────────────────┘ └─────────────────────────────────────────┘
 *
 * Mỗi tab render lại CHÍNH views/view.php của shortcode lẻ ứng với "Loại bài" đã chọn
 * (xem category-posts-tabs/includes/sources.php) với bộ lọc của tab → card, popup, "Xem thêm"
 * đồng bộ tuyệt đối với phần còn lại của website. Không gọi $shortcode->render() vì hàm đó decode
 * atts dạng chuỗi từ page builder, còn atts ở đây đã là mảng; thay vào đó gọi _enqueue_static() + render view.
 *
 * @var array $atts
 */

require_once dirname( dirname( __DIR__ ) ) . '/category-posts-tabs/includes/sources.php';

$raw_tabs = fw_akg( 'tabs', $atts, array() );
if ( empty( $raw_tabs ) || ! is_array( $raw_tabs ) ) {
	return;
}

$ext = fw_ext( 'shortcodes' );
if ( ! $ext ) {
	return;
}

$sources = hv_cpt_sources();

/* ---------- Chuẩn hoá tab + render nội dung từng tab ---------- */
$tabs = array();
foreach ( array_values( $raw_tabs ) as $tab ) {
	if ( ! is_array( $tab ) ) {
		continue;
	}

	$source    = fw_akg( 'source', $tab, array() );
	$post_type = isset( $source['post_type'] ) ? (string) $source['post_type'] : '';
	if ( ! isset( $sources[ $post_type ] ) ) {
		continue;
	}

	$tab_atts  = ( isset( $source[ $post_type ] ) && is_array( $source[ $post_type ] ) ) ? $source[ $post_type ] : array();
	$shortcode = $ext->get_shortcode( $sources[ $post_type ]['shortcode'] );
	$view_file = $shortcode ? $shortcode->locate_path( '/views/view.php' ) : false;
	if ( ! $view_file ) {
		continue;
	}

	$shortcode->_enqueue_static(); // nạp static.php của shortcode lẻ nếu có

	$html = fw_render_view( $view_file, array(
		'atts'    => $tab_atts,
		'content' => null,
		'tag'     => $shortcode->get_tag(),
	) );

	// Tab không có bài → view shortcode lẻ không in gì → bỏ tab, tránh bấm vào tab trống
	if ( '' === trim( $html ) ) {
		continue;
	}

	$title = trim( (string) fw_akg( 'tab_title', $tab, '' ) );

	$tabs[] = array(
		'title' => '' !== $title ? $title : $sources[ $post_type ]['label'],
		'html'  => $html,
	);
}

if ( empty( $tabs ) ) {
	return;
}

/* ---------- Tuỳ chọn hiển thị ---------- */
$title_tag = in_array( fw_akg( 'title_tag', $atts, 'h2' ), array( 'h2', 'h3' ), true ) ? $atts['title_tag'] : 'h2';

$heading    = trim( (string) fw_akg( 'title', $atts, '' ) );
$desc       = trim( (string) fw_akg( 'desc', $atts, '' ) );
$link       = trim( (string) fw_akg( 'link', $atts, '' ) );
$link_label = trim( (string) fw_akg( 'link_label', $atts, '' ) );
$link_label = '' !== $link_label ? $link_label : 'Xem tất cả';

// Số cột của lưới (từ lg trở lên). Dưới lg lưới theo cột mặc định của loop (md: 2 cột, mobile: 1 cột)
$columns = in_array( (string) fw_akg( 'columns', $atts, '2' ), array( '2', '3' ), true ) ? (string) $atts['columns'] : '2';

$sticky = 'no' !== fw_akg( 'sticky', $atts, 'yes' );

// ID duy nhất cho mỗi lần dùng shortcode (một trang có thể đặt nhiều khối)
$uid = wp_unique_id( 'hv-cpst-' );
?>
<div class="hv-cpst hv-cpst--cols-<?php echo esc_attr( $columns ); ?>" id="<?php echo esc_attr( $uid ); ?>">
	<div class="row gy-4 gx-lg-5">

		<?php /* ===== Cột trái ===== */ ?>
		<div class="col-lg-4 col-xl-3">
			<div class="hv-cpst__aside<?php echo $sticky ? ' hv-cpst__aside--sticky' : ''; ?>">
				<?php if ( '' !== $heading ) : ?>
					<<?php echo $title_tag; // whitelist h2/h3 ở trên ?> class="hv-cpst__title mb-2"><?php echo esc_html( $heading ); ?></<?php echo $title_tag; ?>>
				<?php endif; ?>

				<?php if ( '' !== $desc ) : ?>
					<p class="hv-cpst__desc mb-4"><?php echo nl2br( esc_html( $desc ) ); ?></p>
				<?php endif; ?>

				<div class="hv-cpst__nav nav gap-2" role="tablist" aria-orientation="horizontal">
					<?php foreach ( $tabs as $i => $tab ) :
						$tab_id = $uid . '-' . $i;
						$active = 0 === $i;
						?>
						<button type="button"
							class="hv-cpst__pill nav-link<?php echo $active ? ' active' : ''; ?>"
							id="<?php echo esc_attr( $tab_id ); ?>-tab"
							data-bs-toggle="tab"
							data-bs-target="#<?php echo esc_attr( $tab_id ); ?>"
							role="tab"
							aria-controls="<?php echo esc_attr( $tab_id ); ?>"
							aria-selected="<?php echo $active ? 'true' : 'false'; ?>"><?php echo esc_html( $tab['title'] ); ?></button>
					<?php endforeach; ?>
				</div>

				<?php if ( '' !== $link ) : ?>
					<a class="hv-cpst__more d-inline-flex align-items-center gap-2 mt-4" href="<?php echo esc_url( $link ); ?>">
						<?php echo esc_html( $link_label ); ?>
						<svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true" focusable="false"><path d="M2 8h11M9 4l4 4-4 4"/></svg>
					</a>
				<?php endif; ?>
			</div>
		</div>

		<?php /* ===== Cột phải: lưới loop của từng loại bài ===== */ ?>
		<div class="col-lg-8 col-xl-9">
			<div class="hv-cpst__content tab-content">
				<?php foreach ( $tabs as $i => $tab ) :
					$tab_id = $uid . '-' . $i;
					$active = 0 === $i;
					?>
					<div class="hv-cpst__pane tab-pane fade<?php echo $active ? ' show active' : ''; ?>"
						id="<?php echo esc_attr( $tab_id ); ?>"
						role="tabpanel"
						aria-labelledby="<?php echo esc_attr( $tab_id ); ?>-tab"
						tabindex="0">
						<?php echo $tab['html']; // phpcs:ignore WordPress.Security.EscapeOutput -- view shortcode lẻ tự escape ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

	</div>
</div>
