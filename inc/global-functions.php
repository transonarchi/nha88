<?php
/**
 * Rút gọn số dạng thân thiện (nghìn, triệu, tỷ)
 * Dùng cho hiển thị lượt xem video, view post, ...
 *
 * @param int|float $number   Số cần rút gọn
 * @param int       $decimals Số chữ số thập phân
 * @return string
 */
function format_k_number($num) {
    // Chỉ giữ nguyên những số <= 100 (không chuyển sang "k")
    if ($num < 10) {
    	return (string)$num;
    }
    
    // Chia /100 rồi floor để cắt phần thập phân, sau đó /10 để có 1 chữ số thập phân
    $value = floor($num / 10) / 100;

    if($num < 100) {
    	return number_format($value, 2, '.', '') . 'k';
    }

    // Chia /100 rồi floor để cắt phần thập phân, sau đó /10 để có 1 chữ số thập phân
    $value = floor($num / 100) / 10;

    // Trả về dạng "x.yk" (luôn có 1 chữ số sau dấu thập phân)
    return number_format($value, 1, '.', '') . 'k';
}

function hash_sha256($value) {
    return hash('sha256', strtolower(trim($value)));
}

function phone_8420($phone_no) {
	return preg_replace('/^\+?84/', '0', $phone_no);
}

function phone_0284($phone_no) {
	return preg_replace('/^0/', '+84', $phone_no);
}

function phone_number_format($phone_no, $sep=' ') {
	$phone_no = phone_8420($phone_no);
	$format_phone =
    substr($phone_no, -10, -7) . $sep .
    substr($phone_no, -7, -4) . $sep .
    substr($phone_no, -4);
	return $format_phone;
}

function sanitize_phone_number($number) {
	$number = preg_replace('/\D/', '', $number);
	$number = phone_8420($number);
	if(preg_match('/^0\d{9}$/', $number)) {
		return $number;
	}
	return '';
}

function debug($var) {
	?>
	<pre><?php print_r($var); ?></pre>
	<?php
}

function debug_log($var) {
	error_log(print_r($var,true));
}

function unyson_exists() {
	return (defined('FW')) ? true : false;
}

function elementor_exists() {
	return did_action( 'elementor/loaded' );
}

function base64url_encode( $data ){
  return rtrim( strtr( base64_encode( $data ), '+/', '-_'), '=');
}

function base64url_decode( $data ){
  return base64_decode( strtr( $data, '-_', '+/') . str_repeat('=', 3 - ( 3 + strlen( $data )) % 4 ));
}

function wp_current_url() {
	global $wp;
	return home_url( add_query_arg( array(), $wp->request ) );
}

function unparse_url($parsed_url) {

	$scheme   = isset($parsed_url['scheme']) ? $parsed_url['scheme'] . '://' : 'https://';

	$host     = isset($parsed_url['host']) ? $parsed_url['host'] : '';

	$port     = isset($parsed_url['port']) ? ':' . $parsed_url['port'] : '';

	$user     = isset($parsed_url['user']) ? $parsed_url['user'] : '';

	$pass     = isset($parsed_url['pass']) ? ':' . $parsed_url['pass']  : '';

	$pass     = ($user || $pass) ? "$pass@" : '';

	$path     = isset($parsed_url['path']) ? $parsed_url['path'] : '';

	$query    = isset($parsed_url['query']) ? '?' . $parsed_url['query'] : '';

	$fragment = isset($parsed_url['fragment']) ? '#' . $parsed_url['fragment'] : '';

	return "$scheme$user$pass$host$port$path$query$fragment";

}

function get_user_agent() {
	if ( isset( $_SERVER['HTTP_USER_AGENT'] ) ) {
		return sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) );
	}
	return '';
}

/**
 * IP của khách = REMOTE_ADDR.
 * Không đọc X-Forwarded-For / Client-IP...: khách tự đặt được các header đó nên vượt qua rate limit
 * (/fb/event, form nhà phố) bằng cách đổi header mỗi lần. Web không chạy sau Cloudflare/proxy
 * (anh Sơn xác nhận 2026-12-18) nên REMOTE_ADDR chính là IP thật. Nếu sau này dùng proxy thì chỉ
 * tin header của proxy khi REMOTE_ADDR thuộc dải IP của proxy đó.
 */
function get_user_ip_address() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? trim( sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) ) : '';
	return false !== filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) ? $ip : '';
}

function get_youtube_id($url) {
	$pattern = '#^(?:https?://)?(?:www\.)?(?:youtu\.be/|youtube(?:-nocookie)?\.com(?:/embed/|/v/|/watch\?v=))([\w-]{10,12})#';
	$result = preg_match($pattern, $url, $matches);
	if (false !== boolval($result)) {
		return $matches[1];
	}
	return sanitize_text_field($url);
}

function unescape( $str ) {
	// return str_replace(
	// 	array ( '&lt;', '&gt;', '&quot;', '&amp;', '&nbsp;', '&amp;nbsp;' ),
	// 	array ( '<', '>', '"', '&', ' ', ' ' ),
	// 	$str
	// );
	return html_entity_decode( $str, ENT_QUOTES, 'UTF-8' );
}

function wp_format_content($raw_string='') {
	global $wp_embed;
	
	$content = wp_kses_post( $raw_string );

	$content = do_blocks($content);
	$content = wptexturize($content);
	$content = convert_smilies($content);
	$content = convert_chars($content);
	$wp_embed->run_shortcode($content);
	$content = wpautop($content);
	$content = shortcode_unautop($content);
	$content = prepend_attachment($content);
	$content = wp_filter_content_tags($content);
	$content = do_shortcode($content);
	$content = wp_replace_insecure_home_url($content);
	$content = $wp_embed->autoembed($content);

	return $content;
}

function wp_get_the_content($content) {
	return apply_filters( 'the_content', $content );
}

/**
 * Chặn nhúng vòng cho các shortcode hiển thị nội dung bài khác (content, page).
 *
 * Giữ danh sách ID bài đang được dựng. Bài đang dựng hoặc chính bài đang xem (main query)
 * mà bị nhúng lại thì từ chối → tránh lặp vô hạn (A nhúng A, A nhúng B rồi B nhúng lại A).
 * Dùng chung một danh sách cho mọi shortcode nên chặn được cả vòng chéo content ↔ page.
 *
 * Cách dùng: if ( hv_embed_enter( $id ) ) { ...render...; hv_embed_leave(); }
 *
 * @param int $post_id
 * @return bool true = được phép dựng (đã đưa vào danh sách, phải gọi hv_embed_leave() sau khi dựng xong)
 */
function hv_embed_enter( $post_id ) {
	$post_id = absint( $post_id );

	if ( ! $post_id || in_array( $post_id, hv_embed_stack(), true ) || get_queried_object_id() === $post_id ) {
		return false;
	}

	hv_embed_stack( $post_id );

	return true;
}

/** Gỡ bài vừa dựng xong khỏi danh sách. */
function hv_embed_leave() {
	hv_embed_stack( null, true );
}

/**
 * Danh sách ID bài đang được dựng (static của hàm thật, không phụ thuộc scope của file view).
 *
 * @param int|null $push Thêm ID này vào danh sách
 * @param bool     $pop  Bỏ ID cuối khỏi danh sách
 * @return int[]
 */
function hv_embed_stack( $push = null, $pop = false ) {
	static $stack = array();

	if ( null !== $push ) {
		$stack[] = (int) $push;
	}
	if ( $pop ) {
		array_pop( $stack );
	}

	return $stack;
}

/**
 * HTML của một bài "Nội dung" (content_builder) để nhúng vào nơi khác.
 *
 * Chỉ nhận bài đã đăng, không đặt mật khẩu; chặn nhúng vòng bằng hv_embed_enter().
 *
 * @param int $post_id
 * @return string|WP_Error HTML đã qua filter the_content, hoặc lỗi kèm lý do để báo cho người biên tập.
 */
function hv_get_content_builder_html( $post_id ) {
	$xpost = $post_id ? get_post( absint( $post_id ) ) : null;

	if ( ! $xpost || 'content_builder' !== $xpost->post_type || 'publish' !== $xpost->post_status || post_password_required( $xpost ) ) {
		return new WP_Error( 'hv_embed_invalid', 'Bài nội dung đã chọn chưa đăng, đặt mật khẩu hoặc không còn tồn tại.' );
	}

	if ( ! hv_embed_enter( $xpost->ID ) ) {
		return new WP_Error( 'hv_embed_loop', 'Không thể nhúng nội dung vào chính nó (hoặc nhúng vòng tròn).' );
	}

	$content = $xpost->post_content;
	if ( function_exists( 'fw_ext_page_builder_get_post_content' ) ) {
		$content = fw_ext_page_builder_get_post_content( $xpost );
	}

	$html = wp_get_the_content( $content );
	hv_embed_leave();

	return $html;
}

function wp_do_shortcode( $tag, array $atts = array(), $content = null ) {
	global $shortcode_tags;

	if ( ! isset( $shortcode_tags[$tag] ) ) {
		return false;
	}

	return call_user_func( $shortcode_tags[$tag], $atts, $content, $tag );
}

function has_role($role, $user=null) {
	if($user==null) $user = wp_get_current_user();
	if($user instanceof WP_User) {
		return in_array($role, (array) $user->roles);
	} else {
		return false;
	}
}

function fw_get_attachment_image_url( $upload, $size = 'thumbnail', $icon = false ) {
	$src = fw_get_attachment_image_src( $upload, $size, $icon );
	return isset( $src[0] ) ? $src[0] : false;
}

function fw_get_attachment_image_src( $upload, $size = 'thumbnail', $icon = false) {
	$src = [];
	if ( $upload ) {
		if(isset($upload['sizes']) && isset($upload['sizes'][$size])) {
			$src = [$upload['sizes'][$size]['url'], $upload['sizes'][$size]['width'], $upload['sizes'][$size]['height'], false];
		} else {
			$src = wp_get_attachment_image_src( $upload['attachment_id'], $size, $icon );
		}
	}

	return $src;
}

/**
 * Chuẩn bị danh sách ảnh cho PhotoSwipe (a.pswp-item): chỉ giữ ảnh còn lấy được bản 'full'.
 *
 * Vì sao cần: ảnh bị xoá khỏi Thư viện nhưng vẫn còn trong option bài viết → src rỗng → href=""
 * → PhotoSwipe tải chính URL trang làm ảnh → "The image cannot be loaded" (PHP 8 còn báo warning
 * "array offset on value of type bool"). Lọc trước để vòng lặp dùng $key == 0 (nút hiển thị) luôn rơi vào ảnh hợp lệ.
 *
 * Dùng: foreach ( hv_pswp_items( $images ) as $key => $_pswp ) { $value = $_pswp['upload']; $src_full = $_pswp['src']; … }
 *
 * @param array $uploads Mảng upload Unyson (có 'attachment_id', có thể có 'sizes').
 * @return array [ [ 'upload' => array, 'src' => [ url, width, height ] ], … ] — key liên tiếp từ 0.
 */
function hv_pswp_items( $uploads ) {
	$items = array();
	if ( empty( $uploads ) || ! is_array( $uploads ) ) {
		return $items;
	}
	foreach ( $uploads as $upload ) {
		if ( empty( $upload ) || ! is_array( $upload ) || ( empty( $upload['attachment_id'] ) && empty( $upload['sizes']['full'] ) ) ) {
			continue;
		}
		$src = fw_get_attachment_image_src( $upload, 'full' );
		if ( empty( $src[0] ) ) {
			continue;
		}
		$items[] = array(
			'upload' => $upload,
			'src'    => array( $src[0], absint( $src[1] ), absint( $src[2] ) ),
		);
	}
	return $items;
}

function fw_get_attachment_image( $upload, $size = 'thumbnail', $icon = false, $attr = '' ) {
	$html  = '';
	
	if ( $upload ) {
		if(isset($upload['sizes']) && isset($upload['sizes'][$size])) {
			$height = $upload['sizes'][$size]['height'];
			$width = $upload['sizes'][$size]['width'];
			$src = $upload['sizes'][$size]['url'];
		} else {
			$image = wp_get_attachment_image_src( $upload['attachment_id'], $size, $icon );
			list( $src, $width, $height ) = $image;
		}

		$size_class = $size;

		if ( is_array( $size_class ) ) {
			$size_class = implode( 'x', $size_class );
		}

		$default_attr = array(
			'src'   => $src,
			'class' => "attachment-$size_class size-$size_class",
			'alt'   => '',
		);

		/**
		 * Filters the context in which wp_get_attachment_image() is used.
		 *
		 * @since 6.3.0
		 *
		 * @param string $context The context. Default 'wp_get_attachment_image'.
		 */
		$context = apply_filters( 'wp_get_attachment_image_context', 'wp_get_attachment_image' );

		$attr = wp_parse_args( $attr, $default_attr );

		// Ensure that the `$width` doesn't overwrite an already valid user-provided width.
		if ( ! isset( $attr['width'] ) || ! is_numeric( $attr['width'] ) ) {
			$attr['width'] = $width;
		}

		// Ensure that the `$height` doesn't overwrite an already valid user-provided height.
		if ( ! isset( $attr['height'] ) || ! is_numeric( $attr['height'] ) ) {
			$attr['height'] = $height;
		}

		$loading_optimization_attr = wp_get_loading_optimization_attributes(
			'img',
			$attr,
			$context
		);

		// Add loading optimization attributes if not available.
		$attr = array_merge( $attr, $loading_optimization_attr );

		// Omit the `decoding` attribute if the value is invalid according to the spec.
		if ( empty( $attr['decoding'] ) || ! in_array( $attr['decoding'], array( 'async', 'sync', 'auto' ), true ) ) {
			unset( $attr['decoding'] );
		}

		/*
		 * If the default value of `lazy` for the `loading` attribute is overridden
		 * to omit the attribute for this image, ensure it is not included.
		 */
		if ( isset( $attr['loading'] ) && ! $attr['loading'] ) {
			unset( $attr['loading'] );
		}

		// If the `fetchpriority` attribute is overridden and set to false or an empty string.
		if ( isset( $attr['fetchpriority'] ) && ! $attr['fetchpriority'] ) {
			unset( $attr['fetchpriority'] );
		}

		if ( isset( $attr['width'] ) && is_numeric( $attr['width'] ) ) {
			$width = absint( $attr['width'] );
		}
		if ( isset( $attr['height'] ) && is_numeric( $attr['height'] ) ) {
			$height = absint( $attr['height'] );
		}
		unset( $attr['width'], $attr['height'] );

		$attr     = array_map( 'esc_attr', $attr );
		$hwstring = image_hwstring( $width, $height );
		$html     = rtrim( "<img $hwstring" );

		foreach ( $attr as $name => $value ) {
			$html .= " $name=" . '"' . $value . '"';
		}

		$html .= ' />';
	}

	/**
	 * Filters the HTML img element representing an image attachment.
	 *
	 * @since 5.6.0
	 *
	 * @param string       $html          HTML img element or empty string on failure.
	 * @param int          $attachment_id Image attachment ID.
	 * @param string|int[] $size          Requested image size. Can be any registered image size name, or
	 *                                    an array of width and height values in pixels (in that order).
	 * @param bool         $icon          Whether the image should be treated as an icon.
	 * @param string[]     $attr          Array of attribute values for the image markup, keyed by attribute name.
	 *                                    See wp_get_attachment_image().
	 */
	return apply_filters( 'wp_get_attachment_image', $html, $upload['attachment_id'], $size, $icon, $attr );
}

function get_image_sizes() {
	$all_sizes = wp_get_registered_image_subsizes();
	$medium_large = $all_sizes['medium_large'];
	unset($all_sizes['medium_large']);
	$sizes = [];
	foreach ($all_sizes as $key => $value) {
		$size_name = preg_replace('/[-|_]+/', ' ', $key);
		$width = absint( $value['width'] ); $width = ($width===0)?'Auto':$width;
		$height = absint( $value['height'] ); $height = ($height===0)?'Auto':$height;
		$sizes[$key] = $size_name.' - '.$width.' x '.$height;
		if($key=='large') {
			$width = absint( $medium_large['width'] ); $width = ($width===0)?'Auto':$width;
			$height = absint( $medium_large['height'] ); $height = ($height===0)?'Auto':$height;
			$sizes['medium_large'] = 'medium large - '.$width.' x '.$height;
		}
	}
	$sizes['full'] = 'Ảnh gốc';
	return $sizes;
}