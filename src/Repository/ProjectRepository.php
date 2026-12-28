<?php
declare(strict_types=1);

namespace Nha88\Repository;

use Nha88\Content\PostType\Project as ProjectType;
use Nha88\Model\Project;
use Nha88\Support\Page;

/** Truy vấn dự án. Template chỉ nhận Model, không tự chạy WP_Query. */
final class ProjectRepository {

	public const PER_PAGE = 12;

	/**
	 * Tìm theo tên trên mọi dự án: không phân biệt dấu, chữ hoa; phải có đủ các từ đã gõ, thứ tự nào cũng được.
	 * So bằng PHP vì MySQL không coi "đ" là "d".
	 *
	 * @return Page<Project>
	 */
	public function search( string $keyword, int $page ): Page {
		$query = new \WP_Query(
			[
				'post_type'              => ProjectType::TYPE,
				'post_status'            => 'publish',
				'posts_per_page'         => -1,
				'orderby'                => [ 'menu_order' => 'ASC', 'date' => 'DESC' ],
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			]
		);

		$words = array_filter( explode( ' ', self::normalize( $keyword ) ), static fn ( string $text ): bool => '' !== $text );
		$found = array_values(
			array_filter(
				array_filter( array_map( [ Project::class, 'from' ], $query->posts ) ),
				static function ( Project $project ) use ( $words ): bool {
					$name = self::normalize( $project->name() );

					foreach ( $words as $word ) {
						if ( ! str_contains( $name, $word ) ) {
							return false;
						}
					}

					return true;
				}
			)
		);

		$total = max( 1, (int) ceil( count( $found ) / self::PER_PAGE ) );
		$page  = min( max( 1, $page ), $total );
		$items = array_slice( $found, ( $page - 1 ) * self::PER_PAGE, self::PER_PAGE );

		$this->prime_images( $items );

		return new Page( $items, count( $found ), $page, $total );
	}

	private static function normalize( string $text ): string {
		return trim( (string) preg_replace( '/\s+/u', ' ', strtolower( remove_accents( $text ) ) ) );
	}

	/** @param list<Project> $projects */
	private function prime_images( array $projects ): void {
		if ( ! $projects ) {
			return;
		}

		update_postmeta_cache( array_map( static fn ( Project $project ): int => $project->id(), $projects ) );
		$images = array_filter( array_map( static fn ( Project $project ): int => $project->image_id(), $projects ) );

		if ( $images ) {
			_prime_post_caches( $images, false, true );
		}
	}
}
