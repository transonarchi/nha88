<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Hàm hỗ trợ cho shortcode hv-gallery.
 * Được require_once trong views/view.php (chỉ load khi shortcode thực sự render).
 */

if ( ! function_exists( 'hv_gallery_prepare_items' ) ) :

	/**
	 * Lấy mô tả (caption) của 1 mục trong value media-gallery.
	 * Dữ liệu cũ chưa có 'caption' → chuỗi rỗng. Văn bản thuần, CHƯA escape:
	 * nơi in ra (views/view.php) phải esc_html().
	 *
	 * @param mixed $media
	 * @return string
	 */
	function hv_gallery_get_caption( $media ) {
		if ( ! is_array( $media ) || empty( $media['caption'] ) || ! is_string( $media['caption'] ) ) {
			return '';
		}

		return trim( $media['caption'] );
	}

	/**
	 * ID ảnh poster gắn riêng cho 1 mục video / link (khoá 'poster_id' của media-gallery khi bật allow_poster).
	 * Không có, hoặc ảnh đã bị xoá khỏi Media Library → 0.
	 *
	 * @param mixed $media
	 * @return int
	 */
	function hv_gallery_get_poster_id( $media ) {
		$id = ( is_array( $media ) && ! empty( $media['poster_id'] ) ) ? absint( $media['poster_id'] ) : 0;

		return ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;
	}

	/**
	 * Chuyển value của option media-gallery → danh sách item sẵn sàng render.
	 *
	 * Mỗi item:
	 *  kind    : 'image' | 'video' | 'embed' | 'link' (link = không nhúng được, mở tab mới)
	 *  href    : URL khi click (cũng là fallback nếu JS lỗi)
	 *  src     : URL video / URL iframe để mở trong lightbox
	 *  w, h    : kích thước thật (cho PhotoSwipe + giữ chỗ tránh nhảy layout)
	 *  thumb   : HTML thumbnail (img / video)
	 *  label   : aria-label
	 *  caption : mô tả hiện khi hover / chạm (văn bản thuần, rỗng nếu không có)
	 *
	 * @param array  $medias Value của option media-gallery
	 * @param string $sizes  Thuộc tính sizes cho <img> (ảnh responsive đúng kích thước cột)
	 * @return array
	 */
	function hv_gallery_prepare_items( $medias, $sizes ) {
		$items = array();

		foreach ( (array) $medias as $media ) {
			$type = isset( $media['type'] ) ? $media['type'] : '';

			// Poster gắn riêng trong danh sách (option 'medias' của hv-gallery bật allow_poster).
			// Ưu tiên hơn Featured image của video và ảnh thumbnail YouTube/Vimeo.
			$poster_id = hv_gallery_get_poster_id( $media );

			/* ---------- Link ngoài ---------- */
			if ( 'link' === $type ) {
				$url = isset( $media['url'] ) ? esc_url_raw( $media['url'], array( 'http', 'https' ) ) : '';
				if ( ! $url ) {
					continue;
				}

				$data  = hv_gallery_get_link_data( $url );
				$thumb = $poster_id
					? wp_get_attachment_image( $poster_id, 'large', false, array(
						'class'   => 'attachment-large size-large object-fit-cover',
						'loading' => 'lazy',
						'sizes'   => $sizes,
						'alt'     => $data['title'],
					) )
					: '';
				$thumb = $thumb ? $thumb : ( $data['thumb']
					? '<img src="' . esc_url( $data['thumb'] ) . '" alt="' . esc_attr( $data['title'] ) . '" class="object-fit-cover" loading="lazy" decoding="async">'
					: '<span class="hv-gallery__placeholder d-flex align-items-end justify-content-center px-3 pb-3 small text-secondary">' . esc_html( wp_parse_url( $url, PHP_URL_HOST ) ) . '</span>' );

				$items[] = array(
					'kind'    => $data['embed'] ? 'embed' : 'link',
					'href'    => $url,
					'src'     => $data['embed'],
					'w'       => $data['width'],
					'h'       => $data['height'],
					'thumb'   => $thumb,
					'label'   => $data['title'] ? $data['title'] : __( 'Xem video', 'homeviet' ),
					'caption' => hv_gallery_get_caption( $media ),
				);
				continue;
			}

			/* ---------- File trong Media Library ---------- */
			$id = isset( $media['attachment_id'] ) ? absint( $media['attachment_id'] ) : 0;
			if ( ! $id || 'attachment' !== get_post_type( $id ) ) {
				continue;
			}

			$mime = (string) get_post_mime_type( $id );

			// Ảnh
			if ( 0 === strpos( $mime, 'image/' ) ) {
				$full = wp_get_attachment_image_src( $id, 'full' ); // WP đã tự giới hạn ~2560px (bản -scaled)
				if ( ! $full ) {
					continue;
				}

				$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );

				$items[] = array(
					'kind'    => 'image',
					'href'    => $full[0],
					'src'     => '',
					'w'       => (int) $full[1],
					'h'       => (int) $full[2],
					'thumb'   => wp_get_attachment_image( $id, 'large', false, array(
						'class'   => 'attachment-large size-large object-fit-cover', // giữ class mặc định của WP + object-fit của Bootstrap
						'loading' => 'lazy',
						'sizes'   => $sizes,
					) ),
					'label'   => $alt ? $alt : __( 'Xem ảnh', 'homeviet' ),
					'caption' => hv_gallery_get_caption( $media ),
				);
				continue;
			}

			// Video
			if ( 0 === strpos( $mime, 'video/' ) ) {
				$url  = wp_get_attachment_url( $id );
				$meta = wp_get_attachment_metadata( $id );
				$w    = ! empty( $meta['width'] ) ? (int) $meta['width'] : 1920;
				$h    = ! empty( $meta['height'] ) ? (int) $meta['height'] : 1080;

				// Poster gắn riêng trong danh sách → nếu không có thì Featured image của video (Media Library)
				if ( ! $poster_id ) {
					$poster_id = get_post_thumbnail_id( $id );
				}
				if ( $poster_id ) {
					$thumb = wp_get_attachment_image( $poster_id, 'large', false, array(
						'class'   => 'attachment-large size-large object-fit-cover',
						'loading' => 'lazy',
						'sizes'   => $sizes,
						'alt'     => get_the_title( $id ),
					) );
				} else {
					// Không có poster: trình duyệt tự lấy khung hình ở giây 0.5.
					// Dùng data-hv-thumb-src thay vì src: JS chỉ gán src khi item ở trang đang xem,
					// tránh video của các trang ẩn vẫn tải metadata (preload chạy kể cả khi display:none).
					$thumb = '<video class="object-fit-cover" data-hv-thumb-src="' . esc_url( $url ) . '#t=0.5" preload="metadata" muted playsinline tabindex="-1"></video>';
				}

				$items[] = array(
					'kind'    => 'video',
					'href'    => $url,
					'src'     => $url,
					'w'       => $w,
					'h'       => $h,
					'thumb'   => $thumb,
					'label'   => get_the_title( $id ) ? get_the_title( $id ) : __( 'Xem video', 'homeviet' ),
					'caption' => hv_gallery_get_caption( $media ),
				);
			}
		}

		return $items;
	}

	/**
	 * Thông tin để nhúng 1 link: URL iframe, thumbnail, kích thước, tiêu đề.
	 * - YouTube: tự dựng, không cần gọi HTTP.
	 * - Vimeo và nguồn khác: hỏi oEmbed (chỉ provider trong whitelist của WordPress),
	 *   CACHE bằng transient 7 ngày để không gọi HTTP mỗi lần tải trang.
	 *
	 * @param string $url
	 * @return array embed, thumb, width, height, title
	 */
	function hv_gallery_get_link_data( $url ) {
		$data = array(
			'embed'  => '',
			'thumb'  => '',
			'width'  => 1600,
			'height' => 900,
			'title'  => '',
		);

		// YouTube: watch?v=, youtu.be/, shorts/, embed/, live/
		if ( preg_match( '~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m ) ) {
			$is_short = false !== strpos( $url, '/shorts/' );

			$data['embed']  = 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0&playsinline=1';
			$data['thumb']  = 'https://i.ytimg.com/vi/' . $m[1] . '/hqdefault.jpg';
			$data['width']  = $is_short ? 900 : 1600;  // Shorts là video dọc 9:16
			$data['height'] = $is_short ? 1600 : 900;

			return $data;
		}

		$cache_key = 'hv_gal_oe_' . md5( $url );
		$cached    = get_transient( $cache_key );

		if ( is_array( $cached ) ) {
			return array_merge( $data, $cached );
		}

		$oembed = _wp_oembed_get_object()->get_data( $url, array(
			'width'    => 1600,
			'discover' => false, // chỉ dùng provider có sẵn trong WordPress, không dò site lạ
		) );

		if ( ! $oembed ) {
			set_transient( $cache_key, array(), DAY_IN_SECONDS ); // lỗi → thử lại sau 1 ngày
			return $data;
		}

		$found = array();

		if ( ! empty( $oembed->html ) && preg_match( '~<iframe[^>]+src=["\']([^"\']+)["\']~i', $oembed->html, $m ) ) {
			$src = html_entity_decode( $m[1] );
			if ( 0 === strpos( $src, '//' ) ) {
				$src = 'https:' . $src;
			}
			if ( 0 === strpos( $src, 'https://' ) ) {
				$found['embed'] = esc_url_raw( $src );
			}
		}
		if ( ! empty( $oembed->thumbnail_url ) ) {
			$found['thumb'] = esc_url_raw( $oembed->thumbnail_url );
		}
		if ( ! empty( $oembed->width ) && ! empty( $oembed->height ) && is_numeric( $oembed->width ) && is_numeric( $oembed->height ) ) {
			$found['width']  = (int) $oembed->width;
			$found['height'] = (int) $oembed->height;
		}
		if ( ! empty( $oembed->title ) ) {
			$found['title'] = sanitize_text_field( $oembed->title );
		}

		set_transient( $cache_key, $found, WEEK_IN_SECONDS );

		return array_merge( $data, $found );
	}

endif;
