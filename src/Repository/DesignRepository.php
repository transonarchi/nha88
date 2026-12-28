<?php
declare(strict_types=1);

namespace Nha88\Repository;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design as DesignType;
use Nha88\Model\Design;
use Nha88\Support\Page;

/** Truy vấn loại căn hộ. */
final class DesignRepository {

	public const PER_PAGE = 5;

	/**
	 * Loại căn hộ của một dự án, theo ô Thứ tự rồi tới thứ tự nhập.
	 *
	 * @return Page<Design>
	 */
	public function for_project( int $project_id, int $page ): Page {
		$query = $this->query( $project_id, max( 1, $page ) );

		// ?trang= lớn hơn số trang đang có: hiện trang cuối.
		// WP_Query không đếm tổng số khi trang rỗng nên phải hỏi lại từ trang 1.
		if ( ! $query->posts && $page > 1 ) {
			$query = $this->query( $project_id, 1 );

			if ( $query->max_num_pages > 1 ) {
				$query = $this->query( $project_id, (int) $query->max_num_pages );
			}
		}

		$designs = array_values( array_filter( array_map( [ Design::class, 'from' ], $query->posts ) ) );
		$images  = array_merge( [], ...array_map( static fn ( Design $design ): array => $design->image_ids(), $designs ) );

		// Nạp ảnh của cả trang bằng một truy vấn, không để mỗi ảnh một truy vấn.
		if ( $images ) {
			_prime_post_caches( array_values( array_unique( $images ) ), false, true );
		}

		return new Page( $designs, (int) $query->found_posts, (int) $query->get( 'paged' ), max( 1, (int) $query->max_num_pages ) );
	}

	/** Số loại căn hộ của một dự án, gồm cả bản nháp (dùng trong quản trị). */
	public function count_for_project( int $project_id ): int {
		$query = new \WP_Query(
			[
				'post_type'      => DesignType::TYPE,
				'post_status'    => [ 'publish', 'draft', 'pending', 'private', 'future' ],
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_query'     => [ self::project_clause( $project_id ) ],
			]
		);

		return (int) $query->found_posts;
	}

	/** @return array<string, string|int> */
	public static function project_clause( int $project_id ): array {
		return [ 'key' => Meta::DU_AN, 'value' => $project_id, 'type' => 'NUMERIC' ];
	}

	private function query( int $project_id, int $page ): \WP_Query {
		return new \WP_Query(
			[
				'post_type'      => DesignType::TYPE,
				'post_status'    => 'publish',
				'posts_per_page' => self::PER_PAGE,
				'paged'          => $page,
				'orderby'        => [ 'menu_order' => 'ASC', 'date' => 'ASC', 'ID' => 'ASC' ],
				'meta_query'     => [ self::project_clause( $project_id ) ],
			]
		);
	}
}
