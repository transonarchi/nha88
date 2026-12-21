<?php
declare(strict_types=1);

namespace Nha88\Content\PostType;

use Nha88\Contracts\Service;

/** Mẫu thiết kế (phương án): /thiet-ke/ và /thiet-ke/{slug}/. Mỗi mẫu thuộc một dự án, có ô chữ Tòa. */
final class Design implements Service {

	public const TYPE = 'thiet_ke';
	public const SLUG = 'thiet-ke';

	public function register(): void {
		add_action( 'init', [ $this, 'register_post_type' ] );
	}

	public function register_post_type(): void {
		register_post_type(
			self::TYPE,
			[
				'labels'        => [
					'name'               => 'Thiết kế',
					'singular_name'      => 'Thiết kế',
					'add_new'            => 'Thêm thiết kế',
					'add_new_item'       => 'Thêm thiết kế mới',
					'edit_item'          => 'Sửa thiết kế',
					'new_item'           => 'Thiết kế mới',
					'view_item'          => 'Xem thiết kế',
					'search_items'       => 'Tìm thiết kế',
					'not_found'          => 'Chưa có thiết kế nào',
					'not_found_in_trash' => 'Không có thiết kế nào trong Thùng rác',
					'all_items'          => 'Tất cả thiết kế',
					'menu_name'          => 'Thiết kế',
				],
				'public'        => true,
				'has_archive'   => true,
				'menu_position' => 6,
				'menu_icon'     => 'dashicons-admin-customizer',
				'rewrite'       => [ 'slug' => self::SLUG, 'with_front' => false ],
				'supports'      => [ 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ],
				'show_in_rest'  => true,
			]
		);
	}
}
