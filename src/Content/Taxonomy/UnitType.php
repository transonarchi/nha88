<?php
declare(strict_types=1);

namespace Nha88\Content\Taxonomy;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design;
use Nha88\Contracts\Service;

/** Loại căn: Studio, 1PN, 2PN… Không có trang riêng, chỉ dùng để lọc (?loai-can=2pn). */
final class UnitType implements Service {

	public const TAXONOMY = 'loai_can';

	/** Tạo sẵn lần đầu: slug => [tên, thứ tự]. */
	public const DEFAULT_TERMS = [
		'studio' => [ 'Studio', 0 ],
		'1pn'    => [ '1PN', 1 ],
		'2pn'    => [ '2PN', 2 ],
		'3pn'    => [ '3PN', 3 ],
		'4pn'    => [ '4PN', 4 ],
	];

	private const SEEDED_OPTION = 'nha88_unit_types_seeded';

	public function register(): void {
		add_action( 'init', [ $this, 'register_taxonomy' ], 5 );
		add_action( 'init', [ $this, 'seed' ], 30 );
	}

	public function register_taxonomy(): void {
		register_taxonomy(
			self::TAXONOMY,
			[ Design::TYPE ],
			[
				'labels'            => [
					'name'          => 'Loại căn',
					'singular_name' => 'Loại căn',
					'all_items'     => 'Tất cả loại căn',
					'edit_item'     => 'Sửa loại căn',
					'add_new_item'  => 'Thêm loại căn',
					'menu_name'     => 'Loại căn',
				],
				'public'            => false,
				'publicly_queryable' => false,
				'show_ui'           => true,
				'hierarchical'      => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => false,
			]
		);
	}

	public function seed(): void {
		if ( get_option( self::SEEDED_OPTION ) ) {
			return;
		}

		foreach ( self::DEFAULT_TERMS as $slug => [ $name, $order ] ) {
			$term = term_exists( $slug, self::TAXONOMY );

			if ( ! $term ) {
				$term = wp_insert_term( $name, self::TAXONOMY, [ 'slug' => $slug ] );
			}

			if ( is_array( $term ) ) {
				update_term_meta( (int) $term['term_id'], Meta::THU_TU, $order );
			}
		}

		update_option( self::SEEDED_OPTION, 1 );
	}

	/**
	 * Tất cả loại căn, sắp theo thứ tự.
	 *
	 * @return list<\WP_Term>
	 */
	public static function all(): array {
		$terms = get_terms( [ 'taxonomy' => self::TAXONOMY, 'hide_empty' => false ] );

		return is_array( $terms ) ? self::sort( $terms ) : [];
	}

	/**
	 * @param list<\WP_Term> $terms
	 * @return list<\WP_Term>
	 */
	public static function sort( array $terms ): array {
		usort( $terms, static fn ( \WP_Term $a, \WP_Term $b ): int => self::order( $a ) <=> self::order( $b ) ?: strnatcasecmp( $a->name, $b->name ) );

		return $terms;
	}

	public static function order( \WP_Term $term ): int {
		$order = get_term_meta( $term->term_id, Meta::THU_TU, true );

		return '' === $order ? 99 : (int) $order;
	}
}
