<?php
declare(strict_types=1);

namespace Nha88\Demo;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design;
use Nha88\Content\PostType\Project;
use Nha88\Content\Taxonomy\Style;
use Nha88\Core\Settings;

/**
 * Nhập / xoá bộ dữ liệu mẫu giống bản dựng tĩnh.
 *
 * Chạy theo từng bước nhỏ (run_step) để nút trong admin không quá thời gian chờ của PHP:
 *   vài bước đầu: mỗi bước IMAGES_PER_STEP ảnh · sau đó: mỗi bước một dự án · bước cuối: cài đặt, trang.
 * Mọi bài/term/ảnh tạo ra đều có meta _nha88_demo = 1. Nhập lại không tạo trùng (tìm theo slug / tên file ảnh).
 * Xoá chỉ xoá những gì có dấu này.
 */
final class Importer {

	private const IMAGES_PER_STEP = 5;
	private const IMAGE_META      = '_nha88_demo_src';
	private const OLD_MENU_OPTION = 'nha88_demo_menu'; // menu do dữ liệu mẫu bản cũ tạo, chỉ còn dùng khi xoá

	/** @var list<list<string>> Tên file ảnh, chia theo bước. */
	private array $image_steps;

	/** @var list<array{name: string, slug: string, image: string, units: list<int>}> */
	private array $projects;

	/** @var list<string> */
	private array $log = [];

	public function __construct() {
		$this->image_steps = array_chunk( DemoData::images(), self::IMAGES_PER_STEP );
		$this->projects    = DemoData::projects();

		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
	}

	public function total_steps(): int {
		return count( $this->image_steps ) + count( $this->projects ) + 1;
	}

	/** @return list<string> */
	public function log(): array {
		return $this->log;
	}

	public function run_step( int $step ): void {
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors -- hosting có thể chặn hàm này.
		}

		$images = count( $this->image_steps );

		if ( $step < $images ) {
			array_map( [ $this, 'image' ], $this->image_steps[ $step ] );
			$this->log[] = 'Ảnh: ' . implode( ', ', $this->image_steps[ $step ] );
		} elseif ( isset( $this->projects[ $step - $images ] ) ) {
			$this->import_project( $this->projects[ $step - $images ], $step - $images );
		} else {
			$this->import_settings();
			$this->import_pages();
			flush_rewrite_rules( false );
		}
	}

	/* ---------------- Dự án, loại căn hộ ---------------- */

	/** @param array{name: string, slug: string, image: string, units: list<int>} $project */
	private function import_project( array $project, int $order ): void {
		$id = $this->upsert_post( Project::TYPE, $project['slug'], [ 'post_title' => $project['name'], 'menu_order' => $order ], [ '_thumbnail_id' => $this->image( $project['image'] . '.jpg' ) ] );

		if ( ! $id ) {
			return;
		}

		$units = DemoData::units();
		foreach ( $project['units'] as $index ) {
			$this->import_unit( $units[ $index ], $id, $project['slug'], $index );
		}

		$this->log[] = sprintf( 'Dự án: %s (%d loại căn hộ)', $project['name'], count( $project['units'] ) );
	}

	/** @param array<string, mixed> $unit */
	private function import_unit( array $unit, int $project_id, string $project_slug, int $order ): void {
		$variants = [];

		foreach ( $unit['variants'] as $slug => $variant ) {
			$panoramas = [];
			$videos    = [];

			foreach ( $variant['panoramas'] as $name => $file ) {
				$panoramas[] = [ 'ten' => $name, 'anh' => $this->image( $file ) ];
			}
			foreach ( $variant['videos'] as $name => $url ) {
				$videos[] = [ 'ten' => $name, 'url' => $url ];
			}

			$variants[] = [
				'phong_cach' => $this->style( $slug ),
				'mat_bang'   => '' !== $variant['plan'] ? $this->image( $variant['plan'] ) : '',
				'anh'        => $this->images( $variant['images'] ),
				'anh_3d'     => $this->images( $variant['renders'] ),
				'anh_360'    => $panoramas,
				'videos'     => $videos,
				'tho_gia'    => $variant['rough'],
				'tho_mo_ta'  => $variant['rough_text'],
				'go_gia'     => $variant['wood'],
				'go_mo_ta'   => $variant['wood_text'],
			];
		}

		$id = $this->upsert_post(
			Design::TYPE,
			$project_slug . '-' . sanitize_title( $unit['name'] ),
			[ 'post_title' => $unit['name'], 'menu_order' => $order ],
			[
				Meta::DU_AN      => $project_id,
				Meta::HIEN_TRANG => $this->image( $unit['before'] ),
				Meta::PHUONG_AN  => $variants,
			]
		);

		if ( $id ) {
			wp_set_object_terms( $id, array_column( $variants, 'phong_cach' ), Style::TAXONOMY );
		}
	}

	/** ID term phong cách, tạo nếu chưa có. */
	private function style( string $slug ): int {
		$term = term_exists( $slug, Style::TAXONOMY );

		if ( ! $term ) {
			$term = wp_insert_term( DemoData::STYLES[ $slug ], Style::TAXONOMY, [ 'slug' => $slug ] );
			if ( is_array( $term ) ) {
				update_term_meta( (int) $term['term_id'], Meta::DEMO, 1 );
			}
		}

		return is_array( $term ) ? (int) $term['term_id'] : 0;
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
				update_post_meta( $id, $key, wp_slash( $value ) );
			}
		}

		return (int) $id;
	}

	/* ---------------- Cài đặt, trang ---------------- */

	/** Chỉ điền ô đang trống: không ghi đè cài đặt anh đã nhập. */
	private function import_settings(): void {
		$current = get_option( Settings::OPTION, [] );
		$current = is_array( $current ) ? $current : [];

		Settings::update( array_filter( DemoData::settings(), static fn ( string $key ): bool => empty( $current[ $key ] ), ARRAY_FILTER_USE_KEY ) );
	}

	private function import_pages(): void {
		$home = $this->upsert_post( 'page', 'trang-chu', [ 'post_title' => 'Trang chủ' ], [] );
		$blog = $this->upsert_post( 'page', 'cam-nang', [ 'post_title' => 'Cẩm nang' ], [] );

		if ( $home && 'page' !== get_option( 'show_on_front' ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home );
			if ( $blog ) {
				update_option( 'page_for_posts', $blog );
			}
		}

		if ( '' === (string) get_option( 'permalink_structure' ) ) {
			update_option( 'permalink_structure', '/%postname%/' );
		}
	}

	/* ---------------- Ảnh ---------------- */

	/**
	 * @param list<string> $files
	 * @return list<int>
	 */
	private function images( array $files ): array {
		return array_values( array_filter( array_map( [ $this, 'image' ], $files ) ) );
	}

	/** Chép ảnh trong assets/img/demo/ vào Thư viện Media (một lần cho mỗi file), trả về ID. */
	private function image( string $file ): int {
		$existing = $this->find_image( $file );

		if ( $existing ) {
			return $existing;
		}

		$source = NHA88_DIR . '/assets/img/demo/' . $file;
		$tmp    = wp_tempnam( $file );

		if ( ! is_file( $source ) || ! copy( $source, $tmp ) ) {
			$this->log[] = 'Không đọc được ảnh mẫu ' . $file;
			return 0;
		}

		return $this->sideload( $tmp, $file );
	}

	private function sideload( string $tmp, string $file ): int {
		$id = media_handle_sideload( [ 'name' => 'nha88-demo-' . $file, 'tmp_name' => $tmp ], 0, 'Ảnh mẫu ' . $file );

		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			$this->log[] = 'Lỗi lưu ảnh ' . $file . ': ' . $id->get_error_message();
			return 0;
		}

		update_post_meta( $id, Meta::DEMO, 1 );
		update_post_meta( $id, self::IMAGE_META, $file );

		return (int) $id;
	}

	private function find_image( string $file ): int {
		$ids = get_posts(
			[
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => self::IMAGE_META,
				'meta_value'     => $file,
			]
		);

		return $ids ? (int) $ids[0] : 0;
	}

	/* ---------------- Xoá ---------------- */

	/** Xoá toàn bộ dữ liệu mẫu (bài, ảnh, term), kể cả của dữ liệu mẫu bản cũ. Trả về số mục đã xoá. */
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

		$menu = (int) get_option( self::OLD_MENU_OPTION );
		if ( $menu && wp_get_nav_menu_object( $menu ) ) {
			wp_delete_nav_menu( $menu );
			++$count;
		}
		delete_option( self::OLD_MENU_OPTION );

		return $count;
	}

	public static function is_imported(): bool {
		return (bool) get_posts( [ 'post_type' => Design::TYPE, 'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => Meta::DEMO, 'meta_value' => '1', 'post_status' => 'any' ] );
	}
}
