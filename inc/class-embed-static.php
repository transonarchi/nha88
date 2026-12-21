<?php
namespace HomeViet;

/**
 * Nạp sớm CSS/JS (static.php) của các shortcode nằm trong nội dung được nhúng bởi [content] / [page] / [service].
 *
 * VẤN ĐỀ: Unyson quét shortcode trong post_content của TRANG ĐANG XEM để nạp static vào <head>
 * (FW_Extension_Shortcodes::_action_enqueue_shortcodes_static_in_frontend_head). Shortcode nằm trong
 * content_builder / page được nhúng không có trong post_content đó → static chỉ được nạp lúc render
 * (in ở chân trang), sai thứ tự so với shortcode của trang cha: CSS nạp muộn, trang bị nháy.
 *
 * CÁCH XỬ LÝ: Unyson bắn action fw_ext_shortcodes_enqueue_static:{tag} đúng lúc gặp shortcode trong lúc quét.
 * Ở đây bắt action của [content], [page] và [service], lấy nội dung được chọn rồi cho Unyson quét tiếp nội dung đó
 * ngay tại vị trí ấy → static của shortcode trong trang nhúng được nạp xen đúng thứ tự xuất hiện,
 * kể cả nhúng nhiều tầng. Chặn vòng bằng hv_embed_enter() (dùng chung với view của hai shortcode).
 *
 * Điều kiện chọn nội dung phải khớp views/view.php của shortcode content và page
 * (đúng loại bài, đã đăng, không đặt mật khẩu). Với [service] khớp hv_get_content_builder_html().
 */
class Embed_Static {

	private static $instance = null;

	/** tag shortcode => [ loại bài được nhúng, tên option chứa ID bài đã chọn, option danh sách (nếu ID nằm trong từng mục) ] */
	const EMBEDS = [
		'content' => [ 'content_builder', 'content_id', '' ],
		'page'    => [ 'page', 'page_id', '' ],
		'service' => [ 'content_builder', 'content_id', 'services' ],
	];

	private function __construct() {
		foreach ( array_keys( self::EMBEDS ) as $tag ) {
			add_action( 'fw_ext_shortcodes_enqueue_static:' . $tag, function ( $data ) use ( $tag ) {
				$this->enqueue_embedded( $tag, is_array( $data ) ? $data : [] );
			} );
		}
	}

	/**
	 * @param string $tag  'content' | 'page' | 'service'
	 * @param array  $data atts_string (chuỗi thuộc tính thô) và post (bài chứa shortcode lúc quét)
	 */
	private function enqueue_embedded( $tag, array $data ) {
		$shortcodes = function_exists( 'fw_ext' ) ? fw_ext( 'shortcodes' ) : null;
		if ( ! $shortcodes ) {
			return;
		}

		list( $post_type, $att_key, $list_key ) = self::EMBEDS[ $tag ];

		$atts = shortcode_parse_atts( isset( $data['atts_string'] ) ? (string) $data['atts_string'] : '' );
		if ( ! is_array( $atts ) || ! $atts ) {
			return;
		}

		// Bài chứa shortcode này: đang quét nội dung nhúng thì là bài nhúng gần nhất, ngoài cùng là trang đang xem
		$stack     = hv_embed_stack();
		$container = $stack ? (int) end( $stack ) : ( ( isset( $data['post'] ) && $data['post'] instanceof \WP_Post ) ? $data['post']->ID : 0 );

		$atts = fw_ext_shortcodes_decode_attr( $atts, $tag, $container );
		if ( is_wp_error( $atts ) || ! is_array( $atts ) ) {
			return;
		}

		$items = '' === $list_key ? [ $atts ] : ( isset( $atts[ $list_key ] ) ? (array) $atts[ $list_key ] : [] );

		foreach ( $items as $item ) {
			if ( ! is_array( $item ) || empty( $item[ $att_key ] ) ) {
				continue;
			}

			$ids = (array) $item[ $att_key ];
			$this->enqueue_post( $shortcodes, $post_type, absint( reset( $ids ) ) );
		}
	}

	/** Cho Unyson quét nội dung của một bài được nhúng. */
	private function enqueue_post( $shortcodes, $post_type, $post_id ) {
		$xpost = $post_id ? get_post( $post_id ) : null;

		if ( ! $xpost || $post_type !== $xpost->post_type || 'publish' !== $xpost->post_status || post_password_required( $xpost ) ) {
			return;
		}

		if ( ! hv_embed_enter( $xpost->ID ) ) {
			return;
		}

		// Cùng nguồn nội dung với view shortcode (page builder trả chuỗi shortcode)
		$content = $xpost->post_content;
		if ( function_exists( 'fw_ext_page_builder_get_post_content' ) ) {
			$content = fw_ext_page_builder_get_post_content( $xpost );
		}

		$shortcodes->enqueue_shortcodes_static( (string) $content );

		hv_embed_leave();
	}

	public static function instance() {
		if ( empty( self::$instance ) ) {
			self::$instance = new self;
		}

		return self::$instance;
	}
}
Embed_Static::instance();
