<?php
declare(strict_types=1);

namespace Nha88\Content\Taxonomy;

use Nha88\Content\PostType\Design;
use Nha88\Contracts\Service;

/** Danh mục tên phong cách (Hiện đại, Japandi…) để chọn khi nhập phương án của loại căn hộ. Không có trang công khai. */
final class Style implements Service {

	public const TAXONOMY = 'phong_cach';
	public const DEFAULT  = 'hien-dai'; // phong cách mở sẵn ở trang dự án

	public function register(): void {
		add_action( 'init', [ $this, 'register_taxonomy' ], 5 );
	}

	/** Có loại căn hộ nào (kể cả bản nháp, trong Thùng rác) đang dùng phong cách này không. */
	public static function is_used( int $term_id ): bool {
		$ids = get_objects_in_term( $term_id, self::TAXONOMY );

		return is_array( $ids ) && [] !== $ids;
	}

	public function register_taxonomy(): void {
		register_taxonomy(
			self::TAXONOMY,
			[ Design::TYPE ],
			[
				'labels'            => [
					'name'          => 'Phong cách',
					'singular_name' => 'Phong cách',
					'search_items'  => 'Tìm phong cách',
					'all_items'     => 'Tất cả phong cách',
					'edit_item'     => 'Sửa phong cách',
					'update_item'   => 'Cập nhật phong cách',
					'add_new_item'  => 'Thêm phong cách',
					'new_item_name' => 'Tên phong cách',
					'menu_name'     => 'Phong cách',
				],
				'public'            => false,
				'show_ui'           => true,
				'hierarchical'      => true,
				'meta_box_cb'       => false, // gán tự động theo các tab phương án khi lưu
				'show_admin_column' => true,
				'show_in_rest'      => false,
				'rewrite'           => false,
			]
		);
	}
}
