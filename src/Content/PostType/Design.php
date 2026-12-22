<?php
declare(strict_types=1);

namespace Nha88\Content\PostType;

use Nha88\Contracts\Service;

/** Loại căn hộ của một dự án (vd. "Căn 2PN 63 m²"). Không có trang riêng, chỉ hiện trong trang dự án. */
final class Design implements Service {

	public const TYPE = 'thiet_ke';

	public function register(): void {
		add_action( 'init', [ $this, 'register_post_type' ] );
	}

	public function register_post_type(): void {
		register_post_type(
			self::TYPE,
			[
				'labels'        => [
					'name'               => 'Loại căn hộ',
					'singular_name'      => 'Loại căn hộ',
					'add_new'            => 'Thêm loại căn hộ',
					'add_new_item'       => 'Thêm loại căn hộ mới',
					'edit_item'          => 'Sửa loại căn hộ',
					'new_item'           => 'Loại căn hộ mới',
					'search_items'       => 'Tìm loại căn hộ',
					'not_found'          => 'Chưa có loại căn hộ nào',
					'not_found_in_trash' => 'Không có loại căn hộ nào trong Thùng rác',
					'all_items'          => 'Tất cả loại căn hộ',
					'menu_name'          => 'Loại căn hộ',
				],
				'public'        => false,
				'show_ui'       => true,
				'menu_position'       => 6,
				'menu_icon'     => 'dashicons-admin-customizer',
				'rewrite'       => false,
				'supports'      => [ 'title', 'page-attributes', 'revisions' ],
				'show_in_rest'  => true,
			]
		);
	}
}
