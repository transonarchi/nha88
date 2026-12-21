<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode [hv_success_cases] — Câu chuyện khách hàng, hiệu ứng "reveal banner" theo cuộn (như sunyaofurniture.com)
 *
 * Cấu trúc:
 *   section.hv-sc            : cao 150–250vh (option "Độ dài hiệu ứng cuộn") → tạo quãng cuộn cho hiệu ứng.
 *     .hv-sc__sticky         : position: sticky; top: 0; cao 100vh → ghim màn hình trong lúc cuộn qua khối.
 *       .hv-sc__stage        : lớp media phủ kín, bị cắt bằng clip-path theo biến --hv-sc-p1 (0 → 1):
 *                              p1 = 0 : cửa sổ hẹp giữa màn hình (cách trên 20%, hai bên 35%, bo góc)
 *                              p1 = 1 : mở ra toàn màn hình.
 *         .hv-sc__slide × n  : mỗi câu chuyện = ảnh nền làm mờ (hai bên) + video dọc ở giữa.
 *       .hv-sc__shade        : lớp phủ tối, opacity = --hv-sc-p2.
 *       .hv-sc__content      : tiêu đề, mô tả, nút (góc dưới trái), hiện dần theo --hv-sc-p2 (mờ → rõ, trượt lên).
 *
 * Mốc thời gian (giống mẫu): p1 chạy trong 60% đầu chiều cao khối (tính từ lúc mép trên khối chạm đáy màn hình),
 * p2 chạy trong 15% kế tiếp. scripts.js chỉ tính 2 biến này; mọi hình ảnh do CSS vẽ.
 * Không có JS / bật "giảm chuyển động": CSS mặc định p1 = p2 = 1 → hiện trạng thái cuối, không hiệu ứng.
 *
 * Video dùng class "lazyvideo" của theme: assets/js/main.js tự tải khi gần khung nhìn và tự phát/dừng (tắt tiếng).
 * Câu chuyện không chọn có thuộc tính hidden → video đó không giao khung nhìn nên không tải, không phát.
 *
 * @var array $atts
 */

$items = ! empty( $atts['items'] ) && is_array( $atts['items'] ) ? $atts['items'] : array();

/* Lọc trước: chỉ giữ câu chuyện có ảnh đại diện hợp lệ (ảnh là nền mờ + poster, thiếu thì bố cục vỡ) */
$cases = array();
foreach ( $items as $item ) {
	$poster_id = ! empty( $item['poster']['attachment_id'] ) ? absint( $item['poster']['attachment_id'] ) : 0;
	if ( ! $poster_id || ! wp_attachment_is_image( $poster_id ) ) {
		continue;
	}

	// Link mp4 nhập tay được ưu tiên hơn file tải lên
	$video_src = '';
	if ( ! empty( $item['video_url'] ) ) {
		$video_src = esc_url( trim( (string) $item['video_url'] ), array( 'http', 'https' ) );
	}
	if ( '' === $video_src && ! empty( $item['video']['attachment_id'] ) ) {
		$att_url   = wp_get_attachment_url( absint( $item['video']['attachment_id'] ) );
		$video_src = $att_url ? esc_url( $att_url ) : '';
	}

	$item['_poster_id'] = $poster_id;
	$item['_video_src'] = $video_src;
	$cases[]            = $item;
}

if ( ! $cases ) {
	if ( current_user_can( 'edit_posts' ) ) {
		echo '<p class="text-warning small">' . esc_html__( '[Câu chuyện khách hàng] Mỗi câu chuyện cần có ảnh đại diện.', 'homeviet' ) . '</p>';
	}
	return;
}

$title      = isset( $atts['title'] ) ? trim( (string) $atts['title'] ) : '';
$title_tag  = isset( $atts['title_tag'] ) && in_array( $atts['title_tag'], array( 'h2', 'h3', 'p' ), true ) ? $atts['title_tag'] : 'h2';
$ratio      = isset( $atts['ratio'] ) && in_array( $atts['ratio'], array( '9x16', '4x5', '1x1', '16x9' ), true ) ? $atts['ratio'] : '9x16';
$scroll     = isset( $atts['scroll'] ) && in_array( (string) $atts['scroll'], array( '150', '200', '250' ), true ) ? (int) $atts['scroll'] : 200;
$overlay    = isset( $atts['overlay'] ) ? max( 0, min( 95, (int) $atts['overlay'] ) ) : 55;
$show_sound = ! isset( $atts['sound'] ) || 'no' !== $atts['sound'];
$total      = count( $cases );

// id duy nhất cho aria-controls / aria-labelledby khi 1 trang có nhiều khối
static $hv_sc_instance = 0;
$hv_sc_instance++;
$uid = 'hv-sc-' . $hv_sc_instance;

$classes = array( 'hv-sc', 'position-relative', 'text-white', 'hv-sc--r-' . $ratio );
$style   = sprintf(
	'--hv-sc-shade:%s;--hv-sc-len:%d;',
	number_format( $overlay / 100, 2, '.', '' ),
	$scroll
);

$icon_prev  = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 12H4M10 6l-6 6 6 6"/></svg>';
$icon_next  = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 12h16M14 6l6 6-6 6"/></svg>';
$icon_muted = '<svg class="hv-sc__ico-muted" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M11 5 6 9H3v6h3l5 4z"/><path d="m22 9-6 6M16 9l6 6"/></svg>';
$icon_sound = '<svg class="hv-sc__ico-sound" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M11 5 6 9H3v6h3l5 4z"/><path d="M15.5 8.5a5 5 0 0 1 0 7M18.5 5.5a9 9 0 0 1 0 13"/></svg>';

// Video ngang phủ kín màn hình → ảnh poster cần bản lớn; video dọc chỉ chiếm ~1/3 bề ngang
$poster_sizes = '16x9' === $ratio ? '100vw' : '(min-width: 992px) 34vw, 100vw';
?>
<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" style="<?php echo esc_attr( $style ); ?>" data-hv-sc<?php echo '' !== $title ? ' aria-labelledby="' . esc_attr( $uid ) . '-title"' : ''; ?>>
	<div class="hv-sc__sticky position-sticky top-0 overflow-hidden">

		<!-- Lớp media bị cắt bằng clip-path theo cuộn -->
		<div class="hv-sc__stage position-absolute top-0 start-0 w-100 h-100" id="<?php echo esc_attr( $uid ); ?>-media">
			<?php foreach ( $cases as $i => $case ) : ?>
				<div class="hv-sc__slide position-absolute top-0 start-0 w-100 h-100" data-index="<?php echo esc_attr( $i ); ?>"<?php echo 0 === $i ? '' : ' hidden'; ?>>
					<?php
					// Nền mờ hai bên: bản 'medium' cho nhẹ — đằng nào cũng blur
					echo wp_get_attachment_image(
						$case['_poster_id'],
						'medium',
						false,
						array(
							'class'       => 'hv-sc__bg position-absolute top-0 start-0 w-100 h-100 object-fit-cover pe-none',
							'alt'         => '',
							'aria-hidden' => 'true',
							'loading'     => 'lazy',
							'decoding'    => 'async',
						)
					);
					?>
					<div class="hv-sc__frame position-absolute top-0 start-50 h-100 overflow-hidden">
						<?php
						// Poster tĩnh nằm dưới video: hiện ngay (video lazy chưa có poster lúc đầu); không có video thì chỉ còn ảnh này
						$poster_attr = array(
							'class'    => 'hv-sc__poster position-absolute top-0 start-0 w-100 h-100 object-fit-cover',
							'loading'  => 'lazy',
							'decoding' => 'async',
							'sizes'    => $poster_sizes,
						);
						if ( '' !== $case['_video_src'] ) {
							$poster_attr['alt']         = '';
							$poster_attr['aria-hidden'] = 'true';
						}
						echo wp_get_attachment_image( $case['_poster_id'], 'large', false, $poster_attr );
						?>
						<?php if ( '' !== $case['_video_src'] ) : ?>
							<?php $poster_url = wp_get_attachment_image_url( $case['_poster_id'], 'large' ); ?>
							<video class="lazyvideo hv-sc__video position-absolute top-0 start-0 w-100 h-100"
								preload="none" muted loop playsinline
								data-src="<?php echo $case['_video_src']; // đã esc_url() ở trên ?>"
								<?php if ( $poster_url ) : ?>data-poster="<?php echo esc_url( $poster_url ); ?>"<?php endif; ?>
								<?php if ( ! empty( $case['label'] ) ) : ?>aria-label="<?php echo esc_attr( $case['label'] ); ?>"<?php endif; ?>></video>
							<?php if ( $show_sound ) : ?>
								<button type="button" class="hv-sc__sound position-absolute d-inline-flex align-items-center justify-content-center" aria-pressed="false" aria-label="<?php esc_attr_e( 'Bật tiếng video', 'homeviet' ); ?>" data-label-on="<?php esc_attr_e( 'Tắt tiếng video', 'homeviet' ); ?>" data-label-off="<?php esc_attr_e( 'Bật tiếng video', 'homeviet' ); ?>">
									<?php echo $icon_muted . $icon_sound; // SVG cố định ?>
								</button>
							<?php endif; ?>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<span class="hv-sc__shade position-absolute top-0 start-0 w-100 h-100 pe-none" aria-hidden="true"></span>

		<!-- Chữ: hiện dần sau khi khung đã mở hết -->
		<div class="hv-sc__content position-absolute bottom-0 start-0 w-100">
			<div class="hv-sc__box">
				<?php if ( '' !== $title ) : ?>
					<<?php echo $title_tag; // whitelist h2|h3|p ?> id="<?php echo esc_attr( $uid ); ?>-title" class="hv-sc__title"><?php echo esc_html( $title ); ?></<?php echo $title_tag; ?>>
				<?php endif; ?>

				<div class="hv-sc__cases" aria-live="polite">
					<?php
					foreach ( $cases as $i => $case ) :
						$label       = isset( $case['label'] ) ? trim( (string) $case['label'] ) : '';
						$description = isset( $case['description'] ) ? trim( (string) $case['description'] ) : '';
						$btn_text    = isset( $case['button_text'] ) ? trim( (string) $case['button_text'] ) : '';
						$btn_url     = isset( $case['button_url'] ) ? trim( (string) $case['button_url'] ) : '';
						$btn_href    = '' !== $btn_url ? esc_url( $btn_url ) : '';
						$btn_open    = isset( $case['button_open'] ) ? $case['button_open'] : 'self';
						$btn_attr    = '';
						// Nút chung của theme (assets/css/main.css), giống [cta_banner]
						$btn_cls = 'hv-sc__btn button button-capsule button-outline text-decoration-none';
						if ( 'blank' === $btn_open ) {
							$btn_attr = ' target="_blank" rel="noopener"';
						} elseif ( 'popup' === $btn_open && preg_match( '~^https?://~i', $btn_url ) ) {
							$btn_cls .= ' popup'; // main.js bắt a.popup[href^="http"]
						}
						?>
						<div class="hv-sc__case" data-index="<?php echo esc_attr( $i ); ?>"<?php echo 0 === $i ? '' : ' hidden'; ?>>
							<?php if ( '' !== $label ) : ?>
								<p class="hv-sc__label mb-2"><?php echo esc_html( $label ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $description ) : ?>
								<p class="hv-sc__desc mb-0"><?php echo nl2br( esc_html( $description ) ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $btn_text && '' !== $btn_href ) : ?>
								<a class="<?php echo esc_attr( $btn_cls ); ?>" href="<?php echo $btn_href; // đã esc_url() ?>"<?php echo $btn_attr; // chuỗi cố định ?>><span><?php echo esc_html( $btn_text ); ?></span></a>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>

				<?php if ( $total > 1 ) : ?>
					<div class="hv-sc__nav d-flex align-items-center gap-3">
						<button type="button" class="hv-sc__arrow d-inline-flex align-items-center justify-content-center" data-hv-sc-prev aria-controls="<?php echo esc_attr( $uid ); ?>-media" aria-label="<?php esc_attr_e( 'Câu chuyện trước', 'homeviet' ); ?>"><?php echo $icon_prev; // SVG cố định ?></button>
						<span class="hv-sc__count" aria-hidden="true"><span class="hv-sc__current">01</span> / <?php echo esc_html( str_pad( (string) $total, 2, '0', STR_PAD_LEFT ) ); ?></span>
						<button type="button" class="hv-sc__arrow d-inline-flex align-items-center justify-content-center" data-hv-sc-next aria-controls="<?php echo esc_attr( $uid ); ?>-media" aria-label="<?php esc_attr_e( 'Câu chuyện tiếp theo', 'homeviet' ); ?>"><?php echo $icon_next; // SVG cố định ?></button>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
