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
	public const DU_AN          = '_nha88_du_an';
	public const PHONG_CACH_ANH = '_nha88_phong_cach_anh'; // [ {phong_cach: ID term, anh: [ID ảnh]} ]
	public const HIEN_TRANG     = '_nha88_hien_trang';
	public const MAT_BANG       = '_nha88_mat_bang';
	public const ANH_3D         = '_nha88_anh_3d';         // [ID ảnh]
	public const ANH_360        = '_nha88_anh_360';        // [ {ten, anh: ID ảnh} ]
	public const VIDEOS         = '_nha88_videos';         // [ {ten, url} ]
	public const THO_GIA        = '_nha88_tho_gia';
	public const THO_MO_TA      = '_nha88_tho_mo_ta';
	public const GO_GIA         = '_nha88_go_gia';
	public const GO_MO_TA       = '_nha88_go_mo_ta';

	// Đánh dấu dữ liệu mẫu (bài, term, ảnh)
	public const DEMO = '_nha88_demo';

	public function register(): void {
		add_action( 'init', [ $this, 'register_meta' ], 20 );
	}

	public function register_meta(): void {
		$auth  = static fn (): bool => current_user_can( 'edit_posts' );
		$types = [
			'integer' => [ self::DU_AN, self::HIEN_TRANG, self::MAT_BANG, self::THO_GIA, self::GO_GIA ],
			'string'  => [ self::THO_MO_TA, self::GO_MO_TA ],
			'array'   => [ self::PHONG_CACH_ANH, self::ANH_3D, self::ANH_360, self::VIDEOS ],
		];

		foreach ( $types as $type => $keys ) {
			foreach ( $keys as $key ) {
				$args = [ 'type' => $type, 'single' => true, 'show_in_rest' => 'array' !== $type, 'auth_callback' => $auth ];

				if ( 'array' !== $type ) {
					$args['sanitize_callback'] = 'integer' === $type ? 'absint' : 'sanitize_textarea_field';
				}

				register_post_meta( Design::TYPE, $key, $args );
			}
		}
	}
}
