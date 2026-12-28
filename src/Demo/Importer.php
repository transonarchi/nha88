<?php
declare(strict_types=1);

namespace Nha88\Demo;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design;
use Nha88\Content\PostType\Project;
use Nha88\Content\Taxonomy\Style;
use Nha88\Core\Settings;
use Nha88\Model\Design as DesignModel;
use Nha88\Repository\DesignRepository;

/**
 * Nhập / xoá bộ dữ liệu mẫu giống bản dựng tĩnh.
 *
 * Chạy theo từng bước nhỏ (run_step) để nút trong admin không quá thời gian chờ của PHP:
 *   vài bước đầu: mỗi bước IMAGES_PER_STEP ảnh · sau đó: mỗi bước một dự án · bước cuối: cài đặt, trang.
 * Mọi bài/term/ảnh tạo ra đều có meta _nha88_demo = 1. Nhập lại chỉ thêm mục còn thiếu, không sửa bài đã có.
 * Xoá chỉ xoá những gì có dấu này mà chưa được sửa và không còn nội dung thật nào dùng.
 */
final class Importer {

	private const IMAGES_PER_STEP = 5;
	private const IMAGE_META      = '_nha88_demo_src';
	private const OLD_MENU_OPTION = 'nha88_demo_menu'; // menu do dữ liệu mẫu bản cũ tạo, chỉ còn dùng khi xoá

	private const ANY_STATUS = [ 'publish', 'draft', 'pending', 'private', 'future', 'trash', 'inherit' ];

	/** @var list<int>|null Ảnh đang dùng ở loại căn hộ và ảnh đại diện, tính một lần khi xoá. */
	private ?array $used_ids = null;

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
		$id = $this->create_post( Project::TYPE, $project['slug'], [ 'post_title' => $project['name'], 'menu_order' => $order ], [ '_thumbnail_id' => $this->image( $project['image'] . '.jpg' ) ] );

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
				'anh_3d'     => $this->images( $variant['renders'] ),
				'anh_360'    => $panoramas,
				'videos'     => $videos,
				'tho_gia'    => $variant['rough'],
				'tho_mo_ta'  => $variant['rough_text'],
				'go_gia'     => $variant['wood'],
				'go_mo_ta'   => $variant['wood_text'],
			];
		}

		$id = $this->create_post(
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
	 * Tạo bài mẫu, trả về ID. Đã có bài mẫu chưa sửa thì dùng lại bài đó; có bài thật hoặc bài mẫu đã sửa thì trả 0.
	 *
	 * @param array<string, mixed> $post
	 * @param array<string, mixed> $meta
	 */
	private function create_post( string $type, string $slug, array $post, array $meta ): int {
		$existing = get_page_by_path( $slug, OBJECT, $type );

		if ( $existing ) {
			return get_post_meta( $existing->ID, Meta::DEMO, true ) && ! self::is_edited( $existing->ID ) ? $existing->ID : 0;
		}

		$args = array_merge( $post, [ 'post_type' => $type, 'post_name' => $slug, 'post_status' => 'publish' ] );
		$id   = wp_insert_post( wp_slash( $args ), true );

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
		$home = $this->create_post( 'page', 'trang-chu', [ 'post_title' => 'Trang chủ' ], [] );
		$blog = $this->create_post( 'page', 'cam-nang', [ 'post_title' => 'Cẩm nang' ], [] );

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

	/**
	 * Xoá dữ liệu mẫu, kể cả của dữ liệu mẫu bản cũ. Giữ lại những gì anh đã sửa hoặc nội dung thật đang dùng,
	 * và bỏ dấu dữ liệu mẫu ở các mục đó để lần sau không bị xoá.
	 *
	 * @return array{removed: int, kept: int}
	 */
	public function remove(): array {
		$removed = 0;
		$kept    = 0;

		// Loại căn hộ trước: dự án còn loại căn hộ thật thì phải giữ. Ảnh sau cùng, khi đã biết bài nào còn lại.
		foreach ( [ Design::TYPE, Project::TYPE, 'page', 'attachment' ] as $type ) {
			foreach ( $this->demo_posts( $type ) as $id ) {
				if ( $this->must_keep( $id, $type ) ) {
					delete_post_meta( $id, Meta::DEMO );
					++$kept;
					continue;
				}

				if ( 'page' === $type ) {
					$this->release_page( $id );
				}

				$removed += (int) (bool) ( 'attachment' === $type ? wp_delete_attachment( $id, true ) : wp_delete_post( $id, true ) );
			}
		}

		$terms = get_terms( [ 'taxonomy' => Style::TAXONOMY, 'hide_empty' => false, 'meta_key' => Meta::DEMO, 'meta_value' => '1' ] );
		foreach ( is_array( $terms ) ? $terms : [] as $term ) {
			if ( ! in_array( html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' ), DemoData::STYLES, true ) || Style::is_used( $term->term_id ) ) {
				delete_term_meta( $term->term_id, Meta::DEMO );
				++$kept;
			} else {
				$removed += (int) ( true === wp_delete_term( $term->term_id, Style::TAXONOMY ) );
			}
		}

		$menu = (int) get_option( self::OLD_MENU_OPTION );
		if ( $menu && wp_get_nav_menu_object( $menu ) ) {
			wp_delete_nav_menu( $menu );
			++$removed;
		}
		delete_option( self::OLD_MENU_OPTION );

		return [ 'removed' => $removed, 'kept' => $kept ];
	}

	/** @return list<int> */
	private function demo_posts( string $type ): array {
		return array_map(
			'intval',
			get_posts(
				[
					'post_type'      => $type,
					'post_status'    => self::ANY_STATUS,
					'posts_per_page' => -1,
					'fields'         => 'ids',
					'meta_key'       => Meta::DEMO,
					'meta_value'     => '1',
				]
			)
		);
	}

	private function must_keep( int $id, string $type ): bool {
		if ( self::is_edited( $id ) ) {
			return true;
		}

		return match ( $type ) {
			Project::TYPE => ( new DesignRepository() )->count_for_project( $id ) > 0,
			'attachment'  => $this->is_image_used( $id ),
			default       => false,
		};
	}

	/** Bài mẫu đã được lưu lại sau khi nhập: coi là nội dung thật. Dữ liệu mẫu không bao giờ tự sửa bài đã tạo. */
	private static function is_edited( int $id ): bool {
		$post = get_post( $id );

		return $post instanceof \WP_Post && $post->post_modified !== $post->post_date;
	}

	/** Ảnh mẫu còn được dùng ở bài, trang (cả khối Unyson) hoặc logo. */
	private function is_image_used( int $id ): bool {
		global $wpdb;

		if ( (int) Settings::get( 'logo' ) === $id ) {
			return true;
		}

		if ( null === $this->used_ids ) {
			$this->used_ids = array_map( 'intval', $wpdb->get_col( "SELECT DISTINCT meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_thumbnail_id'" ) );

			foreach ( get_posts( [ 'post_type' => Design::TYPE, 'post_status' => self::ANY_STATUS, 'posts_per_page' => -1 ] ) as $post ) {
				array_push( $this->used_ids, ...( DesignModel::from( $post )?->image_ids() ?? [] ) );
			}
		}

		if ( in_array( $id, $this->used_ids, true ) ) {
			return true;
		}

		// Nội dung bài và khối Unyson giữ link ảnh, tìm theo tên file (bỏ đuôi vì còn các cỡ ảnh thu nhỏ).
		$like = '%' . $wpdb->esc_like( pathinfo( (string) get_attached_file( $id ), PATHINFO_FILENAME ) ) . '%';

		return (bool) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT p.ID FROM {$wpdb->posts} p LEFT JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_value LIKE %s
				WHERE p.post_type NOT IN ( 'attachment', 'revision' ) AND ( p.post_content LIKE %s OR m.meta_id IS NOT NULL ) LIMIT 1",
				$like,
				$like
			)
		);
	}

	/** Trang sắp xoá đang là trang chủ hoặc trang bài viết: trả về mặc định. */
	private function release_page( int $id ): void {
		if ( (int) get_option( 'page_on_front' ) === $id ) {
			update_option( 'show_on_front', 'posts' );
			update_option( 'page_on_front', 0 );
		}

		if ( (int) get_option( 'page_for_posts' ) === $id ) {
			update_option( 'page_for_posts', 0 );
		}
	}

	public static function is_imported(): bool {
		return (bool) get_posts( [ 'post_type' => Design::TYPE, 'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => Meta::DEMO, 'meta_value' => '1', 'post_status' => 'any' ] );
	}
}
