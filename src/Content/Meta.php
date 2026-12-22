<?php
declare(strict_types=1);

namespace Nha88\Content;

use Nha88\Content\PostType\Design;
use Nha88\Contracts\Service;

/**
 * Tên khoá meta dùng chung (prefix _nha88_, dấu _ đầu để ẩn khỏi hộp Custom Fields)
 * và đăng ký register_post_meta. Dự án (du_an) chỉ dùng tiêu đề và ảnh đại diện nên không có meta.
 */
final class Meta implements Service {

	// Loại căn hộ (thiet_ke)
	public const DU_AN      = '_nha88_du_an';
	public const HIEN_TRANG = '_nha88_hien_trang'; // ID ảnh, dùng chung cho mọi phong cách
	/**
	 * Phương án, mỗi phong cách một dòng: [ {phong_cach: ID term, anh: [ID ảnh], mat_bang: ID ảnh, anh_3d: [ID ảnh],
	 * anh_360: [ {ten, anh: ID ảnh} ], videos: [ {ten, url} ], tho_gia, tho_mo_ta, go_gia, go_mo_ta} ]
	 */
	public const PHUONG_AN  = '_nha88_phuong_an';

	// Đánh dấu dữ liệu mẫu (bài, term, ảnh)
	public const DEMO = '_nha88_demo';

	public function register(): void {
		add_action( 'init', [ $this, 'register_meta' ], 20 );
	}

	public function register_meta(): void {
		$auth = static fn (): bool => current_user_can( 'edit_posts' );

		foreach ( [ self::DU_AN, self::HIEN_TRANG ] as $key ) {
			register_post_meta( Design::TYPE, $key, [ 'type' => 'integer', 'single' => true, 'show_in_rest' => true, 'auth_callback' => $auth, 'sanitize_callback' => 'absint' ] );
		}

		register_post_meta( Design::TYPE, self::PHUONG_AN, [ 'type' => 'array', 'single' => true, 'show_in_rest' => false, 'auth_callback' => $auth ] );
	}
}
