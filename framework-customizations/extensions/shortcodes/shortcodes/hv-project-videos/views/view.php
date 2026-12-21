<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode [hv_project_videos] — Video công trình thực tế (như nhadepshouse.com)
 *
 * Cấu trúc:
 *   section.hv-pv               : desktop ≥ 992px chia 2 cột (trái ~25% / phải phần còn lại); mobile xếp dọc.
 *     .hv-pv__head              : nhãn nhỏ + tiêu đề + nút trước/sau (desktop: nút dồn xuống đáy cột trái).
 *     .hv-pv__slider .swiper    : mỗi slide là 1 <button> (ảnh 16:9 + nút play) + tên video bên dưới.
 *                                 Thẻ cuối bị cắt một phần ở mép phải để gợi ý vuốt tiếp.
 *   Hai nguồn video cho từng thẻ (option "Nguồn video"):
 *     - YouTube      : data-video-id  → popup chứa iframe youtube-nocookie tự phát.
 *     - Tải lên (mp4): data-video-src → popup chứa <video controls> tự phát.
 *   Bấm thẻ → scripts.js mở <dialog> (tạo 1 lần cho cả trang); đóng dialog thì gỡ iframe/video để dừng hẳn.
 *   Trong popup chuyển được video trước/sau của cùng khối, theo thứ tự data-index (thứ tự nhập trong admin).
 *
 * Không JS: slider vẫn cuộn ngang được bằng tay (overflow-x), bấm thẻ thì mở video ở tab mới
 * (thẻ là <a href> tới YouTube hoặc file mp4, JS chặn lại để mở popup).
 *
 * Đo lường: mỗi lần mở video, scripts.js đẩy sự kiện 'hv_video_open' vào dataLayer (GTM) kèm video_id, video_title.
 *
 * @var array $atts
 */

if ( ! function_exists( 'hv_pv_youtube_id' ) ) {
	/**
	 * Lấy mã video YouTube (11 ký tự) từ mọi dạng link thường gặp. Trả về '' nếu không hợp lệ.
	 */
	function hv_pv_youtube_id( $url ) {
		$url = trim( (string) $url );
		if ( preg_match( '~^[A-Za-z0-9_-]{11}$~', $url ) ) {
			return $url;
		}
		$pattern = '~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~i';
		return preg_match( $pattern, $url, $m ) ? $m[1] : '';
	}
}

if ( ! function_exists( 'hv_pv_youtube_title' ) ) {
	/**
	 * Lấy tên video qua oEmbed của YouTube (không cần API key), cache transient 1 tuần.
	 * Lỗi mạng / video riêng tư → cache chuỗi rỗng 1 ngày để không gọi lại liên tục.
	 */
	function hv_pv_youtube_title( $id ) {
		$key    = 'hv_pv_yt_' . $id;
		$cached = get_transient( $key );
		if ( false !== $cached ) {
			return (string) $cached;
		}
		$title = '';
		$data  = _wp_oembed_get_object()->get_data( 'https://www.youtube.com/watch?v=' . $id, array( 'discover' => false ) );
		if ( $data && ! empty( $data->title ) ) {
			$title = sanitize_text_field( $data->title );
		}
		set_transient( $key, $title, '' !== $title ? WEEK_IN_SECONDS : DAY_IN_SECONDS );
		return $title;
	}
}

/* ---- Lọc video: YouTube cần mã hợp lệ, video tải lên cần link mp4 (file hoặc nhập tay) ---- */
$items  = ! empty( $atts['items'] ) && is_array( $atts['items'] ) ? $atts['items'] : array();
$videos = array();
foreach ( $items as $item ) {
	// Video lưu trước khi có ô "Nguồn video" không có khoá 'source' → mặc định YouTube
	$source = isset( $item['source'] ) && 'upload' === $item['source'] ? 'upload' : 'youtube';
	$title  = isset( $item['title'] ) ? trim( (string) $item['title'] ) : '';

	$thumb_id = ! empty( $item['thumb']['attachment_id'] ) ? absint( $item['thumb']['attachment_id'] ) : 0;
	if ( $thumb_id && ! wp_attachment_is_image( $thumb_id ) ) {
		$thumb_id = 0;
	}

	if ( 'youtube' === $source ) {
		$url = isset( $item['url'] ) ? (string) $item['url'] : '';
		$id  = hv_pv_youtube_id( $url );
		if ( '' === $id ) {
			continue;
		}
		if ( '' === $title ) {
			$title = hv_pv_youtube_title( $id );
		}
		$videos[] = array(
			'source'   => 'youtube',
			'id'       => $id,
			'src'      => '',
			'href'     => 'https://www.youtube.com/watch?v=' . $id,
			'title'    => $title,
			'thumb_id' => $thumb_id,
			'vertical' => false !== stripos( $url, '/shorts/' ), // Shorts → popup dọc 9:16
		);
		continue;
	}

	// Nguồn tải lên: link mp4 nhập tay được ưu tiên hơn file trong Thư viện
	$src    = '';
	$att_id = ! empty( $item['video']['attachment_id'] ) ? absint( $item['video']['attachment_id'] ) : 0;
	if ( ! empty( $item['video_url'] ) ) {
		$src = esc_url_raw( trim( (string) $item['video_url'] ), array( 'http', 'https' ) );
	}
	if ( '' === $src && $att_id ) {
		$att_url = wp_get_attachment_url( $att_id );
		$src     = $att_url ? esc_url_raw( $att_url ) : '';
	}
	if ( '' === $src ) {
		continue;
	}
	if ( '' === $title && $att_id && '' === trim( (string) ( $item['video_url'] ?? '' ) ) ) {
		$title = get_the_title( $att_id ); // tiêu đề file trong Thư viện
	}
	// Biết sẵn chiều video (metadata WP lưu lúc tải lên) → đặt khung popup đúng ngay, khỏi chờ JS đo
	$vertical = false;
	if ( $att_id ) {
		$meta     = wp_get_attachment_metadata( $att_id );
		$vertical = ! empty( $meta['width'] ) && ! empty( $meta['height'] ) && (int) $meta['height'] > (int) $meta['width'];
	}
	$videos[] = array(
		'source'   => 'upload',
		'id'       => '',
		'src'      => $src,
		'href'     => $src,
		'title'    => $title,
		'thumb_id' => $thumb_id,
		'vertical' => $vertical,
	);
}

if ( ! $videos ) {
	if ( current_user_can( 'edit_posts' ) ) {
		echo '<p class="text-warning small">' . esc_html__( '[Video công trình thực tế] Chưa có video hợp lệ (cần link YouTube, hoặc file/link mp4 với nguồn tải lên).', 'homeviet' ) . '</p>';
	}
	return;
}

$eyebrow   = isset( $atts['eyebrow'] ) ? trim( (string) $atts['eyebrow'] ) : '';
$title     = isset( $atts['title'] ) ? trim( (string) $atts['title'] ) : '';
$title_tag = isset( $atts['title_tag'] ) && in_array( $atts['title_tag'], array( 'h2', 'h3', 'p' ), true ) ? $atts['title_tag'] : 'h2';
$scheme    = isset( $atts['scheme'] ) && 'light' === $atts['scheme'] ? 'light' : 'dark';
$per_view  = isset( $atts['per_view'] ) && in_array( (string) $atts['per_view'], array( '1.5', '2', '2.3', '2.5', '3' ), true ) ? (string) $atts['per_view'] : '2.3';
$loop      = isset( $atts['loop'] ) && 'yes' === $atts['loop'] && count( $videos ) > 2;
$has_nav   = count( $videos ) > 1;

// id duy nhất khi 1 trang có nhiều khối
static $hv_pv_instance = 0;
$hv_pv_instance++;
$uid = 'hv-pv-' . $hv_pv_instance;

$settings = array(
	'perView' => (float) $per_view,
	'loop'    => $loop,
);

$icon_prev = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m15 18-6-6 6-6"/></svg>';
$icon_next = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m9 18 6-6-6-6"/></svg>';
$icon_play = '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M8 5.5v13a.5.5 0 0 0 .77.42l10.2-6.5a.5.5 0 0 0 0-.84L8.77 5.08A.5.5 0 0 0 8 5.5z"/></svg>';

// Ảnh tự tải lên: thẻ rộng ~ 40vw desktop, gần trọn bề ngang trên mobile
$thumb_sizes = '(min-width: 992px) 40vw, (min-width: 576px) 60vw, 100vw';
?>
<section class="hv-pv hv-pv--<?php echo esc_attr( $scheme ); ?>" id="<?php echo esc_attr( $uid ); ?>" data-hv-pv="<?php echo esc_attr( wp_json_encode( $settings ) ); ?>"<?php echo '' !== $title ? ' aria-labelledby="' . esc_attr( $uid ) . '-title"' : ''; ?>>
	<div class="hv-pv__inner">

		<div class="hv-pv__head d-flex flex-column">
			<?php if ( '' !== $eyebrow ) : ?>
				<p class="hv-pv__eyebrow mb-2"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $title ) : ?>
				<<?php echo $title_tag; // whitelist h2|h3|p ?> id="<?php echo esc_attr( $uid ); ?>-title" class="hv-pv__title mb-0"><?php echo esc_html( $title ); ?></<?php echo $title_tag; ?>>
			<?php endif; ?>

			<?php if ( $has_nav ) : ?>
				<div class="hv-pv__nav d-flex align-items-center gap-3">
					<button type="button" class="hv-pv__arrow hv-pv__prev d-inline-flex align-items-center justify-content-center" aria-controls="<?php echo esc_attr( $uid ); ?>-slider" aria-label="<?php esc_attr_e( 'Video trước', 'homeviet' ); ?>"><?php echo $icon_prev; // SVG cố định ?></button>
					<button type="button" class="hv-pv__arrow hv-pv__next d-inline-flex align-items-center justify-content-center" aria-controls="<?php echo esc_attr( $uid ); ?>-slider" aria-label="<?php esc_attr_e( 'Video tiếp theo', 'homeviet' ); ?>"><?php echo $icon_next; // SVG cố định ?></button>
				</div>
			<?php endif; ?>
		</div>

		<div class="hv-pv__slider">
			<div class="swiper" id="<?php echo esc_attr( $uid ); ?>-slider">
				<div class="swiper-wrapper">
					<?php foreach ( $videos as $i => $video ) : ?>
						<?php
						/* translators: %s: tên video */
						$aria = '' !== $video['title'] ? sprintf( __( 'Xem video: %s', 'homeviet' ), $video['title'] ) : __( 'Xem video', 'homeviet' );
						?>
						<div class="swiper-slide hv-pv__slide">
							<a class="hv-pv__card d-block text-decoration-none"
								href="<?php echo esc_url( $video['href'] ); ?>" target="_blank" rel="noopener"
								data-index="<?php echo esc_attr( $i ); ?>"
								data-source="<?php echo esc_attr( $video['source'] ); ?>"
								<?php if ( 'youtube' === $video['source'] ) : ?>
									data-video-id="<?php echo esc_attr( $video['id'] ); ?>"
								<?php else : ?>
									data-video-src="<?php echo esc_url( $video['src'] ); ?>"
								<?php endif; ?>
								data-video-title="<?php echo esc_attr( $video['title'] ); ?>"
								<?php echo $video['vertical'] ? 'data-vertical="1"' : ''; ?>
								aria-label="<?php echo esc_attr( $aria ); ?>">
								<span class="hv-pv__media d-block position-relative overflow-hidden">
									<?php
									if ( $video['thumb_id'] ) {
										echo wp_get_attachment_image(
											$video['thumb_id'],
											'large',
											false,
											array(
												'class'    => 'hv-pv__img position-absolute top-0 start-0 w-100 h-100 object-fit-cover',
												'alt'      => '',
												'loading'  => 'lazy',
												'decoding' => 'async',
												'sizes'    => $thumb_sizes,
											)
										);
									} elseif ( 'upload' === $video['source'] ) {
										// Không có ảnh: dùng khung hình ở giây 0.5 của chính video (#t=…). preload="metadata" chỉ tải phần đầu file,
										// nhưng vẫn tốn băng thông hơn ảnh → nên tải ảnh đại diện riêng.
										printf(
											'<video class="hv-pv__img position-absolute top-0 start-0 w-100 h-100 object-fit-cover pe-none" src="%s" preload="metadata" muted playsinline tabindex="-1" aria-hidden="true"></video>',
											esc_url( $video['src'] . '#t=0.5' )
										);
									} else {
										// maxresdefault không phải video nào cũng có → scripts.js đổi sang hqdefault khi ảnh trả về bản 120px
										printf(
											'<img class="hv-pv__img hv-pv__img--yt position-absolute top-0 start-0 w-100 h-100 object-fit-cover" src="%1$s" data-fallback="%2$s" alt="" width="1280" height="720" loading="lazy" decoding="async">',
											esc_url( 'https://i.ytimg.com/vi/' . $video['id'] . '/maxresdefault.jpg' ),
											esc_url( 'https://i.ytimg.com/vi/' . $video['id'] . '/hqdefault.jpg' )
										);
									}
									?>
									<span class="hv-pv__play position-absolute top-50 start-50 d-inline-flex align-items-center justify-content-center" aria-hidden="true"><?php echo $icon_play; // SVG cố định ?></span>
								</span>
								<?php if ( '' !== $video['title'] ) : ?>
									<span class="hv-pv__name d-block"><?php echo esc_html( $video['title'] ); ?></span>
								<?php endif; ?>
							</a>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

	</div>
</section>
