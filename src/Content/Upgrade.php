<?php
declare(strict_types=1);

namespace Nha88\Content;

use Nha88\Content\PostType\Design;
use Nha88\Contracts\Service;

/**
 * Chuyển dữ liệu một lần khi đổi cấu trúc (tăng VERSION), chạy ở lượt truy cập đầu sau khi deploy.
 *
 * Bản 2: mặt bằng thiết kế, 3D, 360°, video, dự toán trước đây nhập chung cho loại căn, nay thuộc từng phong cách.
 * Chép dữ liệu chung vào mọi phong cách của loại căn đó. Khoá cũ giữ nguyên để quay lại theme cũ được.
 *
 * Bản 3: bỏ mục Ảnh thiết kế, ảnh của phong cách nằm ở mục 3D.
 */
final class Upgrade implements Service {

	private const VERSION = '3';
	private const OPTION  = 'nha88_data_version';

	private const OLD_STYLES = '_nha88_phong_cach_anh'; // [ {phong_cach, anh} ]
	private const OLD_SHARED = [ // khoá con mới => khoá meta cũ
		'mat_bang'  => '_nha88_mat_bang',
		'anh_3d'    => '_nha88_anh_3d',
		'anh_360'   => '_nha88_anh_360',
		'videos'    => '_nha88_videos',
		'tho_gia'   => '_nha88_tho_gia',
		'tho_mo_ta' => '_nha88_tho_mo_ta',
		'go_gia'    => '_nha88_go_gia',
		'go_mo_ta'  => '_nha88_go_mo_ta',
	];

	public function register(): void {
		add_action( 'init', [ $this, 'maybe_upgrade' ], 99 );
	}

	public function maybe_upgrade(): void {
		if ( self::VERSION === get_option( self::OPTION ) ) {
			return;
		}

		$ids = get_posts( [ 'post_type' => Design::TYPE, 'post_status' => [ 'publish', 'draft', 'pending', 'private', 'future', 'trash' ], 'posts_per_page' => -1, 'fields' => 'ids' ] );
		array_map( [ $this, 'to_variants' ], $ids );
		array_map( [ $this, 'merge_images' ], $ids );

		update_option( self::OPTION, self::VERSION );
	}

	private function to_variants( int $id ): void {
		if ( metadata_exists( 'post', $id, Meta::PHUONG_AN ) ) {
			return;
		}

		$shared = array_filter( array_map( static fn ( string $key ): mixed => get_post_meta( $id, $key, true ), self::OLD_SHARED ) );
		$rows   = get_post_meta( $id, self::OLD_STYLES, true );
		$rows   = is_array( $rows ) ? array_values( array_filter( $rows, 'is_array' ) ) : [];

		// Có dữ liệu chung mà chưa nhập phong cách nào: để dòng trống phong cách, màn hình nhập sẽ nhắc chọn.
		if ( ! $rows && $shared ) {
			$rows = [ [ 'phong_cach' => '' ] ];
		}

		if ( $rows ) {
			update_post_meta( $id, Meta::PHUONG_AN, wp_slash( array_map( static fn ( array $row ): array => $row + $shared, $rows ) ) );
		}
	}

	/** Chuyển ảnh ở khoá con "anh" của từng phong cách sang "anh_3d". */
	private function merge_images( int $id ): void {
		$rows   = get_post_meta( $id, Meta::PHUONG_AN, true );
		$shared = get_post_meta( $id, self::OLD_SHARED['anh_3d'], true );

		if ( ! is_array( $rows ) ) {
			return;
		}

		foreach ( $rows as &$row ) {
			$images  = array_filter( (array) ( $row['anh'] ?? [] ) );
			$renders = array_filter( (array) ( $row['anh_3d'] ?? [] ) );

			// Ảnh 3D chép từ dữ liệu chung (bản 2) lẫn nhiều phong cách: đã có ảnh riêng thì không dùng.
			if ( $images && $renders == $shared ) {
				$renders = [];
			}

			$row['anh_3d'] = array_values( array_unique( [ ...$images, ...$renders ] ) );
			unset( $row['anh'] );
		}
		unset( $row );

		update_post_meta( $id, Meta::PHUONG_AN, wp_slash( $rows ) );
	}
}
