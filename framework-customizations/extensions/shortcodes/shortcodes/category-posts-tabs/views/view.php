<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 *
 * Mỗi tab render lại CHÍNH view của shortcode lẻ ứng với "Loại bài" đã chọn (xem includes/sources.php),
 * với bộ lọc của tab đó. Không gọi $shortcode->render() vì hàm đó decode atts dạng chuỗi từ page builder,
 * còn atts ở đây đã là mảng; thay vào đó gọi _enqueue_static() + render view.
 */

require_once dirname( __DIR__ ) . '/includes/sources.php';

$raw_tabs = fw_akg( 'tabs', $atts, array() );
if ( empty( $raw_tabs ) || ! is_array( $raw_tabs ) ) {
	return;
}

$ext     = fw_ext( 'shortcodes' );
$sources = hv_cpt_sources();
if ( ! $ext ) {
	return;
}

/**
 * Chuẩn hoá từng tab → [ title, shortcode object, view file, atts ].
 * Bỏ qua tab có loại bài không hợp lệ để thanh tab và nội dung luôn khớp nhau.
 */
$tabs = array();
foreach ( array_values( $raw_tabs ) as $i => $tab ) {
	if ( ! is_array( $tab ) ) {
		continue;
	}

	$source = fw_akg( 'source', $tab, array() );

	if ( empty( $source['post_type'] ) ) {
		// Dữ liệu cũ (trước khi có "Loại bài"): bộ lọc nằm phẳng trong tab, luôn là Kiến trúc
		$post_type = 'post';
		$tab_atts  = $tab;
		unset( $tab_atts['tab_title'], $tab_atts['source'] );
	} else {
		$post_type = (string) $source['post_type'];
		$tab_atts  = ( isset( $source[ $post_type ] ) && is_array( $source[ $post_type ] ) ) ? $source[ $post_type ] : array();
	}

	if ( ! isset( $sources[ $post_type ] ) ) {
		continue;
	}

	$shortcode = $ext->get_shortcode( $sources[ $post_type ]['shortcode'] );
	$view_file = $shortcode ? $shortcode->locate_path( '/views/view.php' ) : false;
	if ( ! $view_file ) {
		continue;
	}

	$title = trim( (string) fw_akg( 'tab_title', $tab, '' ) );

	$tabs[] = array(
		'title'     => ( '' !== $title ) ? $title : $sources[ $post_type ]['label'],
		'shortcode' => $shortcode,
		'view_file' => $view_file,
		'atts'      => $tab_atts,
	);
}

if ( empty( $tabs ) ) {
	return;
}

$nav_align = fw_akg( 'nav_align', $atts, 'center' );
if ( ! in_array( $nav_align, array( 'center', 'start', 'end' ), true ) ) {
	$nav_align = 'center';
}

// ID duy nhất cho mỗi lần dùng shortcode (một trang có thể đặt nhiều khối tab).
$uid = wp_unique_id( 'hv-cpt-' );
?>
<div class="hv-cpt" id="<?php echo esc_attr( $uid ); ?>">

	<div class="hv-cpt__nav-wrap">
		<ul class="hv-cpt__nav nav flex-nowrap justify-content-<?php echo esc_attr( $nav_align ); ?>" role="tablist">
			<?php foreach ( $tabs as $i => $tab ) :
				$tab_id = $uid . '-' . $i;
				$active = ( 0 === $i );
				?>
				<li class="nav-item" role="presentation">
					<button type="button"
						class="hv-cpt__link nav-link<?php echo $active ? ' active' : ''; ?>"
						id="<?php echo esc_attr( $tab_id ); ?>-tab"
						data-bs-toggle="tab"
						data-bs-target="#<?php echo esc_attr( $tab_id ); ?>"
						role="tab"
						aria-controls="<?php echo esc_attr( $tab_id ); ?>"
						aria-selected="<?php echo $active ? 'true' : 'false'; ?>"><?php echo esc_html( $tab['title'] ); ?></button>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<div class="hv-cpt__content tab-content">
		<?php foreach ( $tabs as $i => $tab ) :
			$tab_id = $uid . '-' . $i;
			$active = ( 0 === $i );
			?>
			<div class="hv-cpt__pane tab-pane fade<?php echo $active ? ' show active' : ''; ?>"
				id="<?php echo esc_attr( $tab_id ); ?>"
				role="tabpanel"
				aria-labelledby="<?php echo esc_attr( $tab_id ); ?>-tab"
				tabindex="0">
				<?php
				$tab['shortcode']->_enqueue_static(); // nạp static.php của shortcode lẻ nếu có (hiện chưa loại nào có)
				echo fw_render_view( $tab['view_file'], array( // phpcs:ignore WordPress.Security.EscapeOutput -- view shortcode lẻ tự escape
					'atts'    => $tab['atts'],
					'content' => null,
					'tag'     => $tab['shortcode']->get_tag(),
				) );
				?>
			</div>
		<?php endforeach; ?>
	</div>

</div>
