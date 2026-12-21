<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }

/**
 * Option type: media-gallery
 *
 * - Chọn nhiều ảnh + video từ Media Library
 * - Thêm link ngoài (YouTube, Vimeo, ... — bất kỳ URL nào WordPress oEmbed hỗ trợ)
 * - Tất cả nằm chung 1 danh sách dạng list (trái: ảnh/video, phải: ô nhập mô tả),
 *   kéo thả sắp xếp thứ tự, xoá từng mục
 *
 * Giá trị lưu (mảng theo đúng thứ tự hiển thị):
 * array(
 *     array( 'type' => 'image', 'attachment_id' => 12, 'url' => 'https://.../a.jpg', 'mime' => 'image/jpeg', 'caption' => 'Mô tả ảnh' ),
 *     array( 'type' => 'video', 'attachment_id' => 34, 'url' => 'https://.../b.mp4', 'mime' => 'video/mp4', 'caption' => '' ),
 *     array( 'type' => 'link',  'attachment_id' => 0,  'url' => 'https://youtu.be/xxxxxxxxxxx', 'mime' => '', 'caption' => '' ),
 * )
 * Format này tương thích ngược với multi-upload (cũng có 'attachment_id' + 'url').
 * 'caption' là văn bản thuần (không HTML), tối đa CAPTION_MAX ký tự. Dữ liệu cũ chưa có 'caption' → coi như rỗng.
 * 'poster_id' (chỉ khi bật allow_poster): ID ảnh poster gắn riêng cho mục video / link ngay trong danh sách,
 * không cần vào Media Library sửa Featured image. 0 = chưa gắn. Dữ liệu cũ chưa có → 0.
 *
 * Cách dùng trong options.php:
 * 'medias' => array(
 *     'type'        => 'media-gallery',
 *     'label'       => 'Ảnh & Video',
 *     'media_types' => array( 'image', 'video' ), // loại file được chọn từ Media Library
 *     'allow_links' => true,                       // hiện ô nhập link
 *     'allow_poster'=> false,                      // true: mỗi mục video / link có nút "Chọn poster"
 *     'value'       => array(),
 * )
 */
class FW_Option_Type_Media_Gallery extends FW_Option_Type {

	/** Số ký tự tối đa của mô tả mỗi ảnh/video (chặn dữ liệu quá dài làm phình shortcode lưu trong DB) */
	const CAPTION_MAX = 500;

	public function get_type() {
		return 'media-gallery';
	}

	/**
	 * @internal
	 */
	protected function _get_defaults() {
		return array(
			'value'       => array(),
			'media_types' => array( 'image', 'video' ),
			'allow_links' => true,
			'allow_poster' => false,
			'texts'       => array(),
		);
	}

	/**
	 * @internal
	 */
	public function _get_backend_width_type() {
		return 'full';
	}

	/**
	 * @internal
	 */
	protected function _get_data_for_js( $id, $option, $data = array() ) {
		return false;
	}

	/**
	 * URI thư mục option-type, tự tính theo vị trí file trong theme.
	 * wp_normalize_path() để chạy đúng cả trên Windows (Laragon: D:\...) lẫn Linux (hosting).
	 */
	private function get_base_uri() {
		$theme_dir = wp_normalize_path( get_template_directory() );
		$this_dir  = wp_normalize_path( dirname( __FILE__ ) );

		return get_template_directory_uri() . str_replace( $theme_dir, '', $this_dir );
	}

	/**
	 * @internal
	 */
	protected function _enqueue_static( $id, $option, $data ) {
		wp_enqueue_media();

		$dir = dirname( __FILE__ );
		$uri = $this->get_base_uri();

		wp_enqueue_style(
			'fw-option-type-' . $this->get_type(),
			$uri . '/static/css/styles.css',
			array( 'dashicons' ),
			filemtime( $dir . '/static/css/styles.css' ) // version = thời điểm sửa file → không bị cache
		);

		wp_enqueue_script(
			'fw-option-type-' . $this->get_type(),
			$uri . '/static/js/scripts.js',
			array( 'jquery', 'underscore', 'fw-events', 'jquery-ui-sortable' ),
			filemtime( $dir . '/static/js/scripts.js' ),
			true
		);
	}

	/**
	 * @internal
	 */
	protected function _render( $id, $option, $data ) {
		$types       = $this->sanitize_media_types( $option['media_types'] );
		$allow_links  = (bool) $option['allow_links'];
		$allow_poster = (bool) $option['allow_poster'];
		$items        = $this->rows_to_items( $this->value_to_rows( $data['value'] ), $types, $allow_links, $allow_poster );

		$l10n = array_merge(
			array(
				'button_add'          => 'Thêm ảnh / video',
				'button_edit'         => 'Thêm / bớt ảnh, video',
				'button_clear'        => 'Xoá tất cả',
				'modal_title'         => 'Chọn ảnh / video',
				'modal_button'        => 'Dùng các file đã chọn',
				'remove'              => 'Xoá khỏi danh sách',
				'link_placeholder'    => 'Dán link YouTube, Vimeo… rồi bấm Enter',
				'link_add'            => 'Thêm link',
				'link_invalid'        => 'Link không hợp lệ (phải bắt đầu bằng http:// hoặc https://)',
				'link_duplicate'      => 'Link này đã có trong danh sách',
				'caption_placeholder' => 'Mô tả — hiện ra khi rê chuột / chạm vào ảnh, video ở trang ngoài',
				'poster_set'          => 'Chọn poster',
				'poster_change'       => 'Đổi poster',
				'poster_remove'       => 'Bỏ poster',
				'poster_modal_title'  => 'Chọn ảnh poster cho video',
				'poster_modal_button' => 'Dùng ảnh này',
				'poster_missing'      => 'Chưa có poster — trang ngoài phải tải video để lấy khung hình (chậm hơn)',
			),
			(array) $option['texts']
		);

		// Input hidden: JSON các dòng theo thứ tự, ví dụ [{"id":12},{"url":"https://youtu.be/..."}]
		$input_attr = array(
			'type'  => 'hidden',
			'name'  => $option['attr']['name'],
			'value' => wp_json_encode( $this->items_to_rows( $items, $allow_poster ) ),
		);

		unset( $option['attr']['name'], $option['attr']['value'] );

		$wrapper_attr                     = $option['attr'];
		$wrapper_attr['class']           .= empty( $items ) ? ' empty' : '';
		$wrapper_attr['data-media-types'] = wp_json_encode( $types );
		$wrapper_attr['data-l10n']        = wp_json_encode( $l10n );
		$wrapper_attr['data-caption-max'] = self::CAPTION_MAX; // JS dùng cho maxlength của ô mô tả (mục thêm mới)
		$wrapper_attr['data-allow-poster'] = $allow_poster ? '1' : '0';

		return fw_render_view( dirname( __FILE__ ) . '/views/view.php', array(
			'wrapper_attr' => $wrapper_attr,
			'input_attr'   => $input_attr,
			'items'        => $items,
			'allow_links'  => $allow_links,
			'allow_poster' => $allow_poster,
			'l10n'         => $l10n,
			'caption_max'  => self::CAPTION_MAX,
		) );
	}

	/**
	 * Input (JSON string từ form / array từ page builder) → value lưu DB.
	 * Mọi dữ liệu đều được kiểm tra lại ở đây, không tin dữ liệu từ JS.
	 * @internal
	 */
	protected function _get_value_from_input( $option, $input_value ) {
		if ( is_null( $input_value ) || '' === $input_value ) {
			return $option['value'];
		}

		$allow_poster = (bool) $option['allow_poster'];

		$items = $this->rows_to_items(
			$this->value_to_rows( $input_value ),
			$this->sanitize_media_types( $option['media_types'] ),
			(bool) $option['allow_links'],
			$allow_poster
		);

		$value = array();

		foreach ( $items as $item ) {
			$row = array(
				'type'          => $item['type'],
				'attachment_id' => $item['id'],
				'url'           => $item['url'],
				'mime'          => $item['mime'],
				'caption'       => $item['caption'],
			);

			// Chỉ thêm khoá khi bật allow_poster → value của option cũ (hv-gallery) giữ nguyên format
			if ( $allow_poster ) {
				$row['poster_id'] = $item['poster_id'];
			}

			$value[] = $row;
		}

		return $value;
	}

	/* ------------------------------------------------------------------ */
	/* Helpers                                                              */
	/* ------------------------------------------------------------------ */

	/**
	 * Chuẩn hoá mọi dạng giá trị về danh sách "dòng":
	 * array('id' => int, 'caption' => string) hoặc array('url' => string, 'caption' => string).
	 * Chấp nhận:
	 *  - JSON string: '[12, {"id":34,"caption":"..."}, {"url":"https://..."}]'
	 *  - Value đã lưu của option này hoặc của multi-upload: array( array('attachment_id'=>12, 'url'=>..., 'caption'=>...) )
	 *  - Mảng ID thuần: array( 12, 34 )
	 * Dòng không có caption (dữ liệu cũ) → caption rỗng.
	 */
	private function value_to_rows( $value ) {
		if ( is_string( $value ) ) {
			/*
			 * KHÔNG wp_unslash() trước khi decode: Unyson đọc input qua FW_Request::POST(),
			 * hàm này đã stripslashes 1 lần. Gỡ thêm lần nữa sẽ làm hỏng các ký tự escape
			 * của JSON: "\n" (xuống dòng trong mô tả) thành chữ "n", "\"" làm JSON lỗi.
			 * Chỉ fallback sang wp_unslash() khi chuỗi vẫn còn dính magic quotes
			 * (nguồn gọi trực tiếp từ $_POST chưa gỡ slash) → decode lần đầu thất bại.
			 */
			$decoded = json_decode( $value, true );
			if ( ! is_array( $decoded ) ) {
				$decoded = json_decode( wp_unslash( $value ), true );
			}
			$value = $decoded;
		}

		if ( ! is_array( $value ) ) {
			return array();
		}

		$rows = array();

		foreach ( $value as $row ) {
			if ( is_numeric( $row ) ) {
				$rows[] = array( 'id' => absint( $row ), 'caption' => '', 'poster' => 0 );
				continue;
			}

			if ( ! is_array( $row ) ) {
				continue;
			}

			$caption = $this->sanitize_caption( isset( $row['caption'] ) ? $row['caption'] : '' );

			// Poster: JS gửi 'poster', value đã lưu dùng 'poster_id'
			$poster = 0;
			if ( ! empty( $row['poster_id'] ) ) {
				$poster = absint( $row['poster_id'] );
			} elseif ( ! empty( $row['poster'] ) ) {
				$poster = absint( $row['poster'] );
			}

			$id = 0;
			if ( ! empty( $row['attachment_id'] ) ) {
				$id = absint( $row['attachment_id'] );
			} elseif ( ! empty( $row['id'] ) ) {
				$id = absint( $row['id'] );
			}

			if ( $id ) {
				$rows[] = array( 'id' => $id, 'caption' => $caption, 'poster' => $poster );
			} elseif ( ! empty( $row['url'] ) && is_string( $row['url'] ) ) {
				$rows[] = array( 'url' => $row['url'], 'caption' => $caption, 'poster' => $poster );
			}
		}

		return $rows;
	}

	private function items_to_rows( $items, $allow_poster = false ) {
		$rows = array();

		foreach ( $items as $item ) {
			$row = 'link' === $item['type']
				? array( 'url' => $item['url'], 'caption' => $item['caption'] )
				: array( 'id' => $item['id'], 'caption' => $item['caption'] );

			if ( $allow_poster ) {
				$row['poster'] = $item['poster_id'];
			}

			$rows[] = $row;
		}

		return $rows;
	}

	/**
	 * Mô tả = văn bản thuần: bỏ thẻ HTML, giữ xuống dòng, cắt gọn khoảng trắng đầu/cuối,
	 * giới hạn CAPTION_MAX ký tự. Chạy cả lúc lưu lẫn lúc hiển thị lại trong admin.
	 * Khi in ra trang ngoài vẫn escape thêm một lần nữa (esc_html) — không tin dữ liệu đã lưu.
	 */
	private function sanitize_caption( $caption ) {
		if ( ! is_scalar( $caption ) ) {
			return '';
		}

		$caption = sanitize_textarea_field( (string) $caption );

		return mb_substr( $caption, 0, self::CAPTION_MAX );
	}

	private function sanitize_media_types( $types ) {
		$types = array_values( array_intersect( (array) $types, array( 'image', 'video', 'audio' ) ) );

		return empty( $types ) ? array( 'image', 'video' ) : $types;
	}

	/**
	 * Chỉ nhận http/https, URL đúng định dạng.
	 * Không dùng wp_http_validate_url() vì hàm đó còn tra DNS → chậm khi lưu.
	 */
	private function sanitize_link( $url ) {
		$url = esc_url_raw( trim( (string) $url ), array( 'http', 'https' ) );

		return ( $url && filter_var( $url, FILTER_VALIDATE_URL ) ) ? $url : '';
	}

	/**
	 * Poster hợp lệ = attachment tồn tại và là ảnh. Sai → 0 (ảnh đã bị xoá khỏi Media Library cũng về 0).
	 */
	private function sanitize_poster( $id ) {
		$id = absint( $id );

		return ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;
	}

	/**
	 * Ảnh đại diện cho link: YouTube lấy được trực tiếp, các nguồn khác để trống (JS hiện icon).
	 */
	public static function get_link_thumb( $url ) {
		if ( preg_match( '~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m ) ) {
			return 'https://i.ytimg.com/vi/' . $m[1] . '/hqdefault.jpg';
		}

		return '';
	}

	/**
	 * Dòng → item đầy đủ thông tin. Bỏ qua: ID không tồn tại, sai loại file, link sai, trùng lặp.
	 * Mỗi dòng đi qua value_to_rows() trước nên 'caption' đã được làm sạch.
	 */
	private function rows_to_items( $rows, $types, $allow_links, $allow_poster = false ) {
		$items     = array();
		$seen_ids  = array();
		$seen_urls = array();

		foreach ( $rows as $row ) {

			// Poster riêng chỉ khi option bật allow_poster (ảnh thường bị bỏ qua ở dưới)
			$poster_id = ( $allow_poster && ! empty( $row['poster'] ) ) ? $this->sanitize_poster( $row['poster'] ) : 0;

			/* ---- Link ngoài ---- */
			if ( isset( $row['url'] ) ) {
				if ( ! $allow_links ) {
					continue;
				}

				$url = $this->sanitize_link( $row['url'] );

				if ( ! $url || isset( $seen_urls[ $url ] ) ) {
					continue;
				}
				$seen_urls[ $url ] = true;

				$default_thumb = self::get_link_thumb( $url );

				$items[] = array(
					'id'            => 0,
					'url'           => $url,
					'type'          => 'link',
					'mime'          => '',
					'thumb'         => $poster_id ? (string) wp_get_attachment_image_url( $poster_id, 'thumbnail' ) : $default_thumb,
					'default_thumb' => $default_thumb, // JS dùng khi bấm "Bỏ poster"
					'poster_id'     => $poster_id,
					'name'          => (string) wp_parse_url( $url, PHP_URL_HOST ),
					'caption'       => isset( $row['caption'] ) ? $row['caption'] : '',
				);
				continue;
			}

			/* ---- File trong Media Library ---- */
			$id = absint( $row['id'] );

			if ( ! $id || isset( $seen_ids[ $id ] ) || 'attachment' !== get_post_type( $id ) ) {
				continue;
			}

			$mime = (string) get_post_mime_type( $id );
			$type = strtok( $mime, '/' ); // "video/mp4" → "video"

			if ( ! in_array( $type, $types, true ) ) {
				continue;
			}

			$url = wp_get_attachment_url( $id );

			if ( ! $url ) {
				continue;
			}
			$seen_ids[ $id ] = true;

			$default_thumb = '';
			if ( 'image' === $type ) {
				$poster_id = 0; // ảnh không có poster
				$thumb     = wp_get_attachment_image_url( $id, 'thumbnail' );
			} else {
				// Video/audio: ảnh đại diện (Featured image) gắn trong Media Library, nếu có
				$featured_id   = get_post_thumbnail_id( $id );
				$default_thumb = $featured_id ? (string) wp_get_attachment_image_url( $featured_id, 'thumbnail' ) : '';
				// Poster gắn riêng trong danh sách được ưu tiên hơn Featured image
				$thumb = $poster_id ? wp_get_attachment_image_url( $poster_id, 'thumbnail' ) : $default_thumb;
			}

			$items[] = array(
				'id'            => $id,
				'url'           => $url,
				'type'          => $type,
				'mime'          => $mime,
				'thumb'         => $thumb ? $thumb : '',
				'default_thumb' => $default_thumb, // JS dùng khi bấm "Bỏ poster"
				'poster_id'     => $poster_id,
				'name'          => wp_basename( get_attached_file( $id ) ),
				'caption'       => isset( $row['caption'] ) ? $row['caption'] : '', // đã sanitize ở value_to_rows()
			);
		}

		return $items;
	}
}

FW_Option_Type::register( 'FW_Option_Type_Media_Gallery' );
