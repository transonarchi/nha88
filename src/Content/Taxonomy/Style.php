<?php
declare(strict_types=1);

namespace Nha88\Content\Taxonomy;

use Nha88\Content\PostType\Design;
use Nha88\Contracts\Service;

/** Phong cách thiết kế: /phong-cach/{slug}/ (Hiện đại, Japandi, Indochine…). Mô tả dùng ô Mô tả của term. */
final class Style implements Service {

	public const TAXONOMY = 'phong_cach';
	public const SLUG     = 'phong-cach';

	public function register(): void {
		add_action( 'init', [ $this, 'register_taxonomy' ], 5 );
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
				'public'            => true,
				'hierarchical'      => true, // hộp chọn dạng checkbox trong trang sửa thiết kế
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => [ 'slug' => self::SLUG, 'with_front' => false ],
			]
		);
	}
}
