<?php
declare(strict_types=1);

namespace Nha88\Content;

use Nha88\Content\PostType\Design;
use Nha88\Content\PostType\Project;
use Nha88\Content\Taxonomy\Style;
use Nha88\Content\Taxonomy\UnitType;
use Nha88\Contracts\Service;

/**
 * Tên khoá meta dùng chung (prefix _nha88_, dấu _ đầu để ẩn khỏi hộp Custom Fields)
 * và đăng ký register_post_meta / register_term_meta.
 */
final class Meta implements Service {

	// Dự án (du_an)
	public const PHAN_KHU = '_nha88_phan_khu';
	public const DIA_CHI  = '_nha88_dia_chi';
	public const KHU_VUC  = '_nha88_khu_vuc';
	public const BAN_GIAO = '_nha88_ban_giao';
	public const NOI_BAT  = '_nha88_noi_bat';

	// Thiết kế (thiet_ke)
	public const DU_AN     = '_nha88_du_an';
	public const TOA       = '_nha88_toa';
	public const MA_CAN    = '_nha88_ma_can';
	public const DIEN_TICH = '_nha88_dien_tich';
	public const NGAN_SACH = '_nha88_ngan_sach';
	public const LOAI      = '_nha88_loai';
	public const MAT_BANG  = '_nha88_mat_bang';
	public const VIDEO     = '_nha88_video';
	public const CAC_PHONG = '_nha88_cac_phong';

	// Term
	public const ANH    = '_nha88_anh';    // phong_cach: ảnh đại diện
	public const THU_TU = '_nha88_thu_tu'; // loai_can: thứ tự sắp xếp

	// Đánh dấu dữ liệu mẫu (bài, term, ảnh)
	public const DEMO = '_nha88_demo';

	public const LOAI_MAU     = 'mau';
	public const LOAI_THUC_TE = 'thuc-te';

	public function register(): void {
		add_action( 'init', [ $this, 'register_meta' ], 20 );
	}

	public function register_meta(): void {
		$auth = static fn (): bool => current_user_can( 'edit_posts' );

		$strings = [
			Project::TYPE => [ self::PHAN_KHU, self::DIA_CHI, self::KHU_VUC, self::BAN_GIAO ],
			Design::TYPE  => [ self::TOA, self::MA_CAN, self::NGAN_SACH, self::LOAI, self::VIDEO ],
		];

		foreach ( $strings as $post_type => $keys ) {
			foreach ( $keys as $key ) {
				register_post_meta( $post_type, $key, [ 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'sanitize_text_field', 'auth_callback' => $auth ] );
			}
		}

		register_post_meta( Project::TYPE, self::NOI_BAT, [ 'type' => 'boolean', 'single' => true, 'show_in_rest' => true, 'auth_callback' => $auth ] );
		register_post_meta( Design::TYPE, self::DU_AN, [ 'type' => 'integer', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'absint', 'auth_callback' => $auth ] );
		register_post_meta( Design::TYPE, self::MAT_BANG, [ 'type' => 'integer', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'absint', 'auth_callback' => $auth ] );
		register_post_meta( Design::TYPE, self::DIEN_TICH, [ 'type' => 'number', 'single' => true, 'show_in_rest' => true, 'auth_callback' => $auth ] );
		register_post_meta( Design::TYPE, self::CAC_PHONG, [ 'type' => 'array', 'single' => true, 'show_in_rest' => false, 'auth_callback' => $auth ] );

		register_term_meta( Style::TAXONOMY, self::ANH, [ 'type' => 'integer', 'single' => true, 'sanitize_callback' => 'absint', 'auth_callback' => $auth ] );
		register_term_meta( UnitType::TAXONOMY, self::THU_TU, [ 'type' => 'integer', 'single' => true, 'sanitize_callback' => static fn ( $value ): int => (int) $value, 'auth_callback' => $auth ] );
	}
}
