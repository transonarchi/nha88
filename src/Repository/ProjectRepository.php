<?php
declare(strict_types=1);

namespace Nha88\Repository;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Project as ProjectType;
use Nha88\Model\Project;

/** Truy vấn dự án. Template chỉ nhận Model, không tự chạy WP_Query. */
final class ProjectRepository {

	/** @return list<Project> */
	public function all(): array {
		return $this->query( [] );
	}

	/** @return list<Project> */
	public function featured( int $limit = 4 ): array {
		$featured = $this->query(
			[
				'posts_per_page' => $limit,
				'meta_query'     => [ [ 'key' => Meta::NOI_BAT, 'value' => '1' ] ],
			]
		);

		return $featured ?: $this->query( [ 'posts_per_page' => $limit ] );
	}

	/** @return list<Project> */
	public function others( int $exclude_id, int $limit = 3 ): array {
		return $this->query( [ 'posts_per_page' => $limit, 'post__not_in' => [ $exclude_id ] ] );
	}

	public function find_by_slug( string $slug ): ?Project {
		$post = get_page_by_path( sanitize_title( $slug ), OBJECT, ProjectType::TYPE );

		return $post instanceof \WP_Post && 'publish' === $post->post_status ? Project::from( $post ) : null;
	}

	/**
	 * Các khu vực đang có, theo thứ tự chữ cái.
	 *
	 * @param list<Project> $projects
	 * @return list<string>
	 */
	public function regions( array $projects ): array {
		$regions = array_unique( array_filter( array_map( static fn ( Project $p ): string => $p->region(), $projects ) ) );
		sort( $regions, SORT_NATURAL | SORT_FLAG_CASE );

		return array_values( $regions );
	}

	/**
	 * Dữ liệu cho ô chọn Dự án ▸ Tòa (trang chủ, báo giá), in vào trang dạng JSON.
	 *
	 * @return list<array{id:int, name:string, url:string, towers:list<string>}>
	 */
	public function finder_data(): array {
		return array_map(
			static fn ( Project $p ): array => [
				'id'     => $p->id(),
				'name'   => $p->name(),
				'url'    => $p->url(),
				'towers' => array_values( array_filter( DesignIndex::towers( $p->id() ), 'strlen' ) ),
			],
			$this->all()
		);
	}

	/**
	 * @param array<string, mixed> $args
	 * @return list<Project>
	 */
	private function query( array $args ): array {
		$query = new \WP_Query(
			array_merge(
				[
					'post_type'           => ProjectType::TYPE,
					'post_status'         => 'publish',
					'posts_per_page'      => -1,
					'orderby'             => [ 'menu_order' => 'ASC', 'date' => 'DESC' ],
					'no_found_rows'       => true,
					'ignore_sticky_posts' => true,
				],
				$args
			)
		);

		return array_values( array_filter( array_map( [ Project::class, 'from' ], $query->posts ) ) );
	}
}
