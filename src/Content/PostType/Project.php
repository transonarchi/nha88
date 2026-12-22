<?php
declare(strict_types=1);

namespace Nha88\Content\PostType;

use Nha88\Contracts\Service;

/** Dự án: /du-an/{slug}/. Mỗi dự án trên web là MỘT TÒA, vd. "S1.03 Vinhomes Smart City". */
final class Project implements Service {

	public const TYPE = 'du_an';
	public const SLUG = 'du-an';

	public function register(): void {
		add_action( 'init', [ $this, 'register_post_type' ] );
	}

	public function register_post_type(): void {
		register_post_type(
			self::TYPE,
			[
				'labels'        => [
					'name'               => 'Dự án',
					'singular_name'      => 'Dự án',
					'add_new'            => 'Thêm dự án',
					'add_new_item'       => 'Thêm dự án mới',
					'edit_item'          => 'Sửa dự án',
					'new_item'           => 'Dự án mới',
					'view_item'          => 'Xem dự án',
					'search_items'       => 'Tìm dự án',
					'not_found'          => 'Chưa có dự án nào',
					'not_found_in_trash' => 'Không có dự án nào trong Thùng rác',
					'all_items'          => 'Tất cả dự án',
					'menu_name'          => 'Dự án',
				],
				'public'        => true,
				'has_archive'   => false,
				'menu_position' => 5,
				'menu_icon'     => 'dashicons-building',
				'rewrite'       => [ 'slug' => self::SLUG, 'with_front' => false ],
				'supports'      => [ 'title', 'thumbnail', 'page-attributes' ],
				'show_in_rest'  => true,
			]
		);
	}
}
