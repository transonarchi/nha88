<?php
declare(strict_types=1);

namespace Nha88\Demo;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design;
use Nha88\Content\PostType\Project;
use Nha88\Content\Taxonomy\Style;
use Nha88\Content\Taxonomy\UnitType;
use Nha88\Core\Assets;
use Nha88\Core\Settings;
use Nha88\Repository\DesignIndex;

/**
 * Nhập / xoá bộ dữ liệu mẫu giống bản dựng tĩnh.
 *
 * Chạy theo từng bước nhỏ (run_step) để nút trong admin không quá thời gian chờ của PHP:
 *   bước 0: loại căn, phong cách, dự án, cài đặt · bước 1..n: mỗi bước DESIGNS_PER_STEP thiết kế · bước cuối: trang + menu.
 * Mọi bài/term/ảnh tạo ra đều có meta _nha88_demo = 1. Nhập lại không tạo trùng (tìm theo slug / mã ảnh).
 * Xoá chỉ xoá những gì có dấu này.
 */
final class Importer {

	public const DESIGNS_PER_STEP = 3;
	private const IMAGE_META      = '_nha88_demo_src';
	private const MENU_OPTION     = 'nha88_demo_menu';

	/** @var array<string, mixed> */
	private array $data;

	/** @var list<string> */
	private array $log = [];

	public function __construct() {
		$this->data = DemoData::get();

		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
	}

	public function total_steps(): int {
		return 2 + (int) ceil( count( $this->data['designs'] ) / self::DESIGNS_PER_STEP );
	}

	/** @return list<string> */
	public function log(): array {
		return $this->log;
	}

	public function run_step( int $step ): void {
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors -- hosting có thể chặn hàm này.
		}

		if ( 0 === $step ) {
			$this->import_unit_types();
			$this->import_styles();
			$this->import_projects();
			$this->import_settings();
		} elseif ( $step < $this->total_steps() - 1 ) {
			$designs = array_slice( $this->data['designs'], ( $step - 1 ) * self::DESIGNS_PER_STEP, self::DESIGNS_PER_STEP );
			foreach ( $designs as $index => $design ) {
				$this->import_design( $design, ( $step - 1 ) * self::DESIGNS_PER_STEP + $index );
			}
		} else {
			$this->import_pages_and_menu();
			DesignIndex::flush();
			flush_rewrite_rules( false );
		}
	}

	public function run_all(): void {
		for ( $step = 0; $step < $this->total_steps(); $step++ ) {
			$this->run_step( $step );
		}
	}

	/* ---------------- Term ---------------- */

	private function import_unit_types(): void {
		foreach ( UnitType::DEFAULT_TERMS as $slug => [ $name, $order ] ) {
			$term = term_exists( $slug, UnitType::TAXONOMY ) ?: wp_insert_term( $name, UnitType::TAXONOMY, [ 'slug' => $slug ] );
			if ( is_array( $term ) ) {
				update_term_meta( (int) $term['term_id'], Meta::THU_TU, $order );
			}
		}
	}

	private function import_styles(): void {
		foreach ( $this->data['styles'] as $style ) {
			$term = term_exists( $style['slug'], Style::TAXONOMY );

			if ( ! $term ) {
				$term = wp_insert_term( $style['name'], Style::TAXONOMY, [ 'slug' => $style['slug'], 'description' => $style['desc'] ] );
				if ( is_array( $term ) ) {
					update_term_meta( (int) $term['term_id'], Meta::DEMO, 1 );
				}
			}

			if ( is_array( $term ) && ! get_term_meta( (int) $term['term_id'], Meta::ANH, true ) ) {
				$image = $this->image( $style['img'], 900, $style['name'] );
				if ( $image ) {
					update_term_meta( (int) $term['term_id'], Meta::ANH, $image );
				}
			}
		}

		$this->log[] = 'Phong cách: ' . count( $this->data['styles'] );
	}

	/* ---------------- Bài ---------------- */

	private function import_projects(): void {
		foreach ( $this->data['projects'] as $order => $project ) {
			$id = $this->upsert_post(
				Project::TYPE,
				$project['slug'],
				[
					'post_title'   => $project['name'],
					'post_content' => $project['intro'],
					'post_excerpt' => $project['intro'],
					'menu_order'   => $order,
				],
				[
					Meta::PHAN_KHU => $project['sub'],
					Meta::KHU_VUC  => $project['area'],
					Meta::DIA_CHI  => $project['address'],
					Meta::BAN_GIAO => $project['handover'],
					Meta::NOI_BAT  => $project['featured'] ? 1 : '',
				]
			);

			if ( $id && ! has_post_thumbnail( $id ) ) {
				$image = $this->image( $project['img'], 2000, $project['name'] );
				if ( $image ) {
					set_post_thumbnail( $id, $image );
				}
			}
		}

		$this->log[] = 'Dự án: ' . count( $this->data['projects'] );
	}

	/** @param array<string, mixed> $design */
	private function import_design( array $design, int $index ): void {
		$project = get_page_by_path( $design['project'], OBJECT, Project::TYPE );

		$rooms = [];
		foreach ( $design['rooms'] as $room ) {
			$rooms[] = [
				'ten'   => $room['name'],
				'mo_ta' => $room['desc'],
				'anh'   => array_values( array_filter( array_map( fn ( string $img ): int => $this->image( $img, 1600, $design['title'] . ' – ' . $room['name'] ), $room['images'] ) ) ),
			];
		}

		$id = $this->upsert_post(
			Design::TYPE,
			$design['slug'],
			[
				'post_title'   => $design['title'],
				'post_content' => $design['summary'],
				'post_excerpt' => $design['summary'],
				// Giữ thứ tự như bản tĩnh: phương án đầu danh sách là mới nhất.
				'post_date'    => gmdate( 'Y-m-d H:i:s', time() - $index * HOUR_IN_SECONDS ),
			],
			[
				Meta::DU_AN     => $project ? $project->ID : '',
				Meta::TOA       => $design['toa'],
				Meta::MA_CAN    => $design['ma_can'],
				Meta::DIEN_TICH => (float) $design['area'],
				Meta::NGAN_SACH => $design['budget'],
				Meta::LOAI      => $design['kind'],
				Meta::CAC_PHONG => $rooms,
				Meta::MAT_BANG  => $this->local_image( $design['bedrooms'] >= 2 ? 'mat-bang-2pn.png' : 'mat-bang-1pn.png' ),
			]
		);

		if ( ! $id ) {
			return;
		}

		wp_set_object_terms( $id, $design['style'], Style::TAXONOMY );
		wp_set_object_terms( $id, 0 === (int) $design['bedrooms'] ? 'studio' : $design['bedrooms'] . 'pn', UnitType::TAXONOMY );

		$this->log[] = 'Thiết kế: ' . $design['title'];
	}

	/**
	 * Tạo hoặc cập nhật bài theo slug.
	 *
	 * @param array<string, mixed> $post
	 * @param array<string, mixed> $meta
	 */
	private function upsert_post( string $type, string $slug, array $post, array $meta ): int {
		$existing = get_page_by_path( $slug, OBJECT, $type );

		if ( $existing && ! get_post_meta( $existing->ID, Meta::DEMO, true ) ) {
			return 0; // bài thật trùng slug: không đụng vào
		}

		$args = array_merge( $post, [ 'post_type' => $type, 'post_name' => $slug, 'post_status' => 'publish' ] );
		if ( $existing ) {
			$args['ID'] = $existing->ID;
		}

		$id = wp_insert_post( wp_slash( $args ), true );

		if ( is_wp_error( $id ) ) {
			$this->log[] = 'Lỗi tạo ' . $slug . ': ' . $id->get_error_message();
			return 0;
		}

		update_post_meta( $id, Meta::DEMO, 1 );

		foreach ( $meta as $key => $value ) {
			if ( '' === $value || [] === $value || 0 === $value ) {
				delete_post_meta( $id, $key );
			} else {
				update_post_meta( $id, $key, is_array( $value ) ? $value : wp_slash( $value ) );
			}
		}

		return (int) $id;
	}

	/* ---------------- Cài đặt, trang, menu ---------------- */

	private function import_settings(): void {
		$brand   = $this->data['brand'];
		$current = get_option( Settings::OPTION, [] );
		$current = is_array( $current ) ? $current : [];

		$values = [
			'brand_name'    => $brand['name'],
			'brand_tagline' => $brand['tagline'],
			'hotline'       => $brand['hotline'],
			'zalo'          => $brand['zalo'],
			'email'         => $brand['email'],
			'address'       => $brand['address'],
			'stats'         => [
				[ 'number' => '40+', 'label' => 'dự án chung cư' ],
				[ 'number' => '1.200+', 'label' => 'căn hộ đã thi công' ],
				[ 'number' => '45 ngày', 'label' => 'thi công trọn gói' ],
			],
			'steps'         => [
				[ 'title' => 'Chọn căn & phương án', 'text' => 'Xem thiết kế có sẵn theo tòa, chọn phong cách ưng ý.' ],
				[ 'title' => 'Khảo sát thực tế', 'text' => 'Kiến trúc sư đo đạc căn hộ, trao đổi nhu cầu gia đình.' ],
				[ 'title' => 'Hiệu chỉnh 3D', 'text' => 'Điều chỉnh phương án, chốt vật liệu và báo giá chi tiết.' ],
				[ 'title' => 'Sản xuất & thi công', 'text' => 'Xưởng sản xuất đồ gỗ, thi công tại căn trong 30 – 45 ngày.' ],
				[ 'title' => 'Bàn giao & bảo hành', 'text' => 'Vệ sinh, bàn giao, bảo hành đồ gỗ 24 tháng.' ],
			],
			'testimonials'  => $this->data['testimonials'],
			'packages'      => array_map(
				static fn ( array $p ): array => [ 'name' => $p['name'], 'note' => $p['note'], 'min' => (int) $p['min'], 'max' => (int) $p['max'] ],
				$this->data['packages']
			),
		];

		// Chỉ điền ô đang trống: không ghi đè cài đặt anh đã nhập.
		$fill = array_filter( $values, static fn ( string $key ): bool => empty( $current[ $key ] ), ARRAY_FILTER_USE_KEY );
		Settings::update( $fill );
	}

	private function import_pages_and_menu(): void {
		$home  = $this->upsert_post( 'page', 'trang-chu', [ 'post_title' => 'Trang chủ', 'post_content' => '' ], [] );
		$quote = $this->upsert_post( 'page', 'bao-gia', [ 'post_title' => 'Dự toán chi phí nội thất', 'post_content' => '' ], [ '_wp_page_template' => Assets::QUOTE_TEMPLATE ] );
		$blog  = $this->upsert_post( 'page', 'cam-nang', [ 'post_title' => 'Cẩm nang', 'post_content' => '' ], [] );

		if ( $home && 'page' !== get_option( 'show_on_front' ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home );
			if ( $blog ) {
				update_option( 'page_for_posts', $blog );
			}
		}

		if ( '/%postname%/' !== get_option( 'permalink_structure' ) && '' === (string) get_option( 'permalink_structure' ) ) {
			update_option( 'permalink_structure', '/%postname%/' );
		}

		$locations = get_theme_mod( 'nav_menu_locations', [] );
		if ( ! empty( $locations['primary'] ) && wp_get_nav_menu_object( $locations['primary'] ) ) {
			return; // đã có menu chính: giữ nguyên
		}

		$menu_id = wp_create_nav_menu( 'Menu chính (mẫu)' );
		if ( is_wp_error( $menu_id ) ) {
			$menu    = wp_get_nav_menu_object( 'Menu chính (mẫu)' );
			$menu_id = $menu ? $menu->term_id : 0;
		}

		if ( ! $menu_id ) {
			return;
		}

		$designs = (string) get_post_type_archive_link( Design::TYPE );
		$items   = [
			[ 'Trang chủ', home_url( '/' ) ],
			[ 'Dự án', (string) get_post_type_archive_link( Project::TYPE ) ],
			[ 'Thiết kế', $designs ],
			[ 'Công trình thực tế', add_query_arg( 'loai', Meta::LOAI_THUC_TE, $designs ) ],
		];

		if ( ! wp_get_nav_menu_items( $menu_id ) ) {
			foreach ( $items as [ $title, $url ] ) {
				wp_update_nav_menu_item( $menu_id, 0, [ 'menu-item-title' => $title, 'menu-item-url' => $url, 'menu-item-type' => 'custom', 'menu-item-status' => 'publish' ] );
			}
			if ( $quote ) {
				wp_update_nav_menu_item( $menu_id, 0, [ 'menu-item-title' => 'Báo giá', 'menu-item-object' => 'page', 'menu-item-object-id' => $quote, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ] );
			}
		}

		$locations['primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
		update_option( self::MENU_OPTION, $menu_id );
	}

	/* ---------------- Ảnh ---------------- */

	/** Tải ảnh Unsplash về Thư viện Media (một lần cho mỗi mã ảnh). */
	private function image( string $unsplash_id, int $width, string $alt ): int {
		$existing = $this->find_image( $unsplash_id );

		if ( $existing ) {
			return $existing;
		}

		$url = sprintf( 'https://images.unsplash.com/photo-%s?auto=format&fit=crop&w=%d&q=75&fm=jpg', $unsplash_id, $width );
		/** Đổi nguồn ảnh mẫu (vd. máy không ra được Internet). */
		$url = (string) apply_filters( 'nha88/demo/image_url', $url, $unsplash_id, $width );
		$tmp = download_url( $url, 60 );

		if ( is_wp_error( $tmp ) ) {
			$this->log[] = 'Không tải được ảnh ' . $unsplash_id . ': ' . $tmp->get_error_message();
			return 0;
		}

		return $this->sideload( $tmp, 'nha88-demo-' . $unsplash_id . '.jpg', $unsplash_id, $alt );
	}

	/** Ảnh có sẵn trong theme (mặt bằng minh họa). */
	private function local_image( string $file ): int {
		$existing = $this->find_image( $file );

		if ( $existing ) {
			return $existing;
		}

		$source = NHA88_DIR . '/assets/img/demo/' . $file;
		$tmp    = wp_tempnam( $file );

		if ( ! is_file( $source ) || ! copy( $source, $tmp ) ) {
			return 0;
		}

		return $this->sideload( $tmp, 'nha88-demo-' . $file, $file, 'Mặt bằng bố trí nội thất (minh họa)' );
	}

	private function sideload( string $tmp, string $name, string $source_key, string $alt ): int {
		$id = media_handle_sideload( [ 'name' => $name, 'tmp_name' => $tmp ], 0, $alt );

		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			$this->log[] = 'Lỗi lưu ảnh ' . $name . ': ' . $id->get_error_message();
			return 0;
		}

		update_post_meta( $id, Meta::DEMO, 1 );
		update_post_meta( $id, self::IMAGE_META, $source_key );
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );

		return (int) $id;
	}

	private function find_image( string $source_key ): int {
		$ids = get_posts(
			[
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => self::IMAGE_META,
				'meta_value'     => $source_key,
			]
		);

		return $ids ? (int) $ids[0] : 0;
	}

	/* ---------------- Xoá ---------------- */

	/** Xoá toàn bộ dữ liệu mẫu (bài, ảnh, term, menu). Trả về số mục đã xoá. */
	public function remove(): int {
		$count = 0;

		$posts = get_posts(
			[
				'post_type'      => [ Project::TYPE, Design::TYPE, 'page', 'attachment' ],
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_key'       => Meta::DEMO,
				'meta_value'     => '1',
			]
		);

		foreach ( $posts as $id ) {
			if ( (int) get_option( 'page_on_front' ) === (int) $id ) {
				update_option( 'show_on_front', 'posts' );
				update_option( 'page_on_front', 0 );
			}
			if ( (int) get_option( 'page_for_posts' ) === (int) $id ) {
				update_option( 'page_for_posts', 0 );
			}

			$count += 'attachment' === get_post_type( $id ) ? (int) (bool) wp_delete_attachment( $id, true ) : (int) (bool) wp_delete_post( $id, true );
		}

		$terms = get_terms( [ 'taxonomy' => Style::TAXONOMY, 'hide_empty' => false, 'meta_key' => Meta::DEMO, 'meta_value' => '1' ] );
		foreach ( is_array( $terms ) ? $terms : [] as $term ) {
			$count += (int) ( true === wp_delete_term( $term->term_id, Style::TAXONOMY ) );
		}

		$menu = (int) get_option( self::MENU_OPTION );
		if ( $menu && wp_get_nav_menu_object( $menu ) ) {
			wp_delete_nav_menu( $menu );
			++$count;
		}
		delete_option( self::MENU_OPTION );

		DesignIndex::flush();

		return $count;
	}

	public static function is_imported(): bool {
		return (bool) get_posts( [ 'post_type' => Design::TYPE, 'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => Meta::DEMO, 'meta_value' => '1', 'post_status' => 'any' ] );
	}
}
