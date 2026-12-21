<?php
declare(strict_types=1);

namespace Nha88\Repository;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design as DesignType;
use Nha88\Content\Taxonomy\Style;
use Nha88\Model\Design;
use Nha88\Query\TowerSorter;

/** Truy vấn mẫu thiết kế. */
final class DesignRepository {

	/** @return list<Design> Phương án mẫu mới nhất. */
	public function latest( int $limit = 8 ): array {
		return $this->query( [ 'posts_per_page' => $limit, 'meta_query' => [ $this->kind_clause( Meta::LOAI_MAU ) ] ] );
	}

	/** @return list<Design> Công trình thực tế mới nhất. */
	public function real_works( int $limit = 3 ): array {
		return $this->query( [ 'posts_per_page' => $limit, 'meta_query' => [ $this->kind_clause( Meta::LOAI_THUC_TE ) ] ] );
	}

	/**
	 * Mọi thiết kế của một dự án, gom theo tòa (đã sắp tự nhiên, tòa trống ở cuối với khoá "").
	 *
	 * @return array<string, list<Design>>
	 */
	public function by_project_grouped_by_tower( int $project_id ): array {
		$groups = [];

		foreach ( $this->query( [ 'meta_query' => [ [ 'key' => Meta::DU_AN, 'value' => $project_id, 'type' => 'NUMERIC' ] ] ] ) as $design ) {
			$groups[ $design->tower() ][] = $design;
		}

		uksort( $groups, static fn ( $a, $b ): int => TowerSorter::compare( (string) $a, (string) $b ) );

		return $groups;
	}

	/** @return list<Design> Phương án khác cùng dự án và cùng tòa. */
	public function same_tower( Design $design, int $limit = 4 ): array {
		if ( ! $design->project_id() ) {
			return [];
		}

		$tower_clause = '' === $design->tower()
			? [ 'relation' => 'OR', [ 'key' => Meta::TOA, 'compare' => 'NOT EXISTS' ], [ 'key' => Meta::TOA, 'value' => '' ] ]
			: [ 'key' => Meta::TOA, 'value' => $design->tower() ];

		return $this->query(
			[
				'posts_per_page' => $limit,
				'post__not_in'   => [ $design->id() ],
				'meta_query'     => [ [ 'key' => Meta::DU_AN, 'value' => $design->project_id(), 'type' => 'NUMERIC' ], $tower_clause ],
			]
		);
	}

	/**
	 * @param list<int> $exclude
	 * @return list<Design> Cùng phong cách, bỏ các bài trong $exclude.
	 */
	public function same_style( Design $design, array $exclude = [], int $limit = 4 ): array {
		$style = $design->style();

		if ( ! $style ) {
			return [];
		}

		return $this->query(
			[
				'posts_per_page' => $limit,
				'post__not_in'   => array_merge( [ $design->id() ], $exclude ),
				'tax_query'      => [ [ 'taxonomy' => Style::TAXONOMY, 'terms' => $style->term_id ] ],
			]
		);
	}

	/**
	 * Bọc kết quả của một WP_Query có sẵn (vd. truy vấn chính của trang thư viện).
	 *
	 * @param list<\WP_Post|int> $posts
	 * @return list<Design>
	 */
	public function wrap( array $posts ): array {
		$designs = array_values( array_filter( array_map( [ Design::class, 'from' ], $posts ) ) );
		self::prime_images( $designs );

		return $designs;
	}

	/**
	 * Nạp trước cache ảnh bìa + dự án của cả danh sách: tránh mỗi thẻ một truy vấn.
	 *
	 * @param list<Design> $designs
	 */
	public static function prime_images( array $designs ): void {
		$ids = [];

		foreach ( $designs as $design ) {
			$ids[] = $design->cover_id();
			$ids[] = $design->project_id();
		}

		$ids = array_values( array_unique( array_filter( $ids ) ) );

		if ( $ids ) {
			_prime_post_caches( $ids, false, true );
		}
	}

	/** @return array<string, string> */
	private function kind_clause( string $kind ): array {
		return [ 'key' => Meta::LOAI, 'value' => $kind ];
	}

	/**
	 * @param array<string, mixed> $args
	 * @return list<Design>
	 */
	private function query( array $args ): array {
		$query = new \WP_Query(
			array_merge(
				[
					'post_type'           => DesignType::TYPE,
					'post_status'         => 'publish',
					'posts_per_page'      => -1,
					'no_found_rows'       => true,
					'ignore_sticky_posts' => true,
				],
				$args
			)
		);

		return $this->wrap( $query->posts );
	}
}
