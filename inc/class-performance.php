<?php
namespace HomeViet;

/**
 * Tối ưu truy vấn chung cho frontend.
 *
 * Gom ảnh gallery (lỗi N+1):
 *   Các template loop (post-loop.php, interior-loop.php, construction-loop.php...) và trang chi tiết in ảnh gallery
 *   (meta "_images") bằng fw_get_attachment_image() / wp_get_attachment_image_src() cho TỪNG ảnh. Mỗi ảnh chưa có
 *   trong cache thì WordPress chạy riêng câu lấy bài attachment + câu lấy meta (_wp_attachment_metadata...).
 *   12 bài x 15 ảnh = khoảng 180 x 2 câu SQL cho một trang danh sách (endpoint "Xem thêm" cũng vậy).
 *
 *   Cách xử lý: ngay khi WP_Query lấy xong danh sách bài (filter "the_posts"), gom ID ảnh đại diện + toàn bộ ảnh
 *   gallery của các bài đó rồi nạp vào object cache bằng _prime_post_caches() => còn khoảng 2 câu SQL cho cả trang.
 *   Không đổi HTML, không đổi giao diện: các hàm lấy ảnh phía sau chỉ đọc từ cache thay vì hỏi database.
 */
class Performance {

	private static $instance = null;

	// Số ID tối đa mỗi câu SQL "WHERE ID IN (...)" khi nạp cache (tránh câu quá dài với query lớn)
	const PRIME_CHUNK = 500;

	private function __construct() {
		add_filter( 'the_posts', [ __CLASS__, 'prime_gallery_attachments' ], 10, 2 );
	}

	/**
	 * Filter "the_posts": chạy sau khi WP_Query lấy danh sách bài, trước khi template lặp qua từng bài.
	 *
	 * @param \WP_Post[]|int[] $posts
	 * @param \WP_Query        $query
	 * @return array Trả nguyên $posts (chỉ nạp cache, không sửa dữ liệu).
	 */
	public static function prime_gallery_attachments( $posts, $query ) {
		// Trang quản trị không cần; admin-ajax (wp_doing_ajax) và REST "Xem thêm" thì vẫn chạy
		if ( empty( $posts ) || ( is_admin() && ! wp_doing_ajax() ) ) {
			return $posts;
		}

		$post_ids = [];
		foreach ( $posts as $p ) {
			// fields => 'ids' trả số nguyên, attachment thì không có gallery: bỏ qua
			if ( $p instanceof \WP_Post && 'attachment' !== $p->post_type && 'nav_menu_item' !== $p->post_type ) {
				$post_ids[] = (int) $p->ID;
			}
		}
		if ( ! $post_ids ) {
			return $posts;
		}

		// Nạp meta của các bài trong 1 câu (bài nào đã có trong cache thì WP tự bỏ qua, không query lại)
		update_meta_cache( 'post', $post_ids );

		$attachment_ids = [];
		foreach ( $post_ids as $id ) {
			$thumb = (int) get_post_meta( $id, '_thumbnail_id', true );
			if ( $thumb ) {
				$attachment_ids[] = $thumb;
			}

			// "_images" (Unyson multi-upload): mảng [ ['attachment_id' => 123, 'url' => '...'], ... ] hoặc mảng ID
			$images = get_post_meta( $id, '_images', true );
			if ( is_array( $images ) ) {
				foreach ( $images as $img ) {
					$aid = is_array( $img ) ? ( $img['attachment_id'] ?? 0 ) : $img;
					$aid = absint( $aid );
					if ( $aid ) {
						$attachment_ids[] = $aid;
					}
				}
			}
		}

		$attachment_ids = array_values( array_unique( $attachment_ids ) );

		// _prime_post_caches( ids, cập nhật term cache, cập nhật meta cache ): chỉ query những ID chưa có trong cache.
		// Attachment không cần term cache => false; cần meta (_wp_attachment_metadata cho kích thước/srcset) => true.
		foreach ( array_chunk( $attachment_ids, self::PRIME_CHUNK ) as $chunk ) {
			_prime_post_caches( $chunk, false, true );
		}

		return $posts;
	}

	public static function instance() {
		if ( empty( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}
}

Performance::instance();
