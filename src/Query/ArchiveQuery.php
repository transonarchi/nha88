<?php
declare(strict_types=1);

namespace Nha88\Query;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design;
use Nha88\Content\PostType\Project;
use Nha88\Content\Taxonomy\Style;
use Nha88\Contracts\Service;

/** Chỉnh truy vấn chính của các trang danh sách (thư viện thiết kế, phong cách, dự án). */
final class ArchiveQuery implements Service {

	public const DESIGNS_PER_PAGE = 12;

	private static ?DesignFilter $filter = null;

	public function register(): void {
		add_action( 'pre_get_posts', [ $this, 'pre_get_posts' ] );
	}

	public function pre_get_posts( \WP_Query $query ): void {
		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}

		if ( $query->is_post_type_archive( Design::TYPE ) || $query->is_tax( Style::TAXONOMY ) ) {
			$term = $query->is_tax( Style::TAXONOMY ) ? get_term_by( 'slug', (string) $query->get( Style::TAXONOMY ), Style::TAXONOMY ) : null;

			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- bộ lọc công khai, chỉ đọc.
			self::$filter = DesignFilter::from_request( $_GET, $term instanceof \WP_Term ? $term : null );
			self::$filter->apply( $query );
			$query->set( 'post_type', Design::TYPE );
			$query->set( 'posts_per_page', self::DESIGNS_PER_PAGE );
			return;
		}

		if ( $query->is_post_type_archive( Project::TYPE ) ) {
			// Ít dự án: hiện tất cả, lọc khu vực + tìm tên bằng JS. ?khu-vuc= để link chia sẻ vẫn lọc khi chưa có JS.
			$query->set( 'posts_per_page', -1 );
			$query->set( 'orderby', [ 'menu_order' => 'ASC', 'date' => 'DESC' ] );

			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$region = isset( $_GET['khu-vuc'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['khu-vuc'] ) ) : '';
			if ( '' !== $region ) {
				$query->set( 'meta_query', [ [ 'key' => Meta::KHU_VUC, 'value' => $region ] ] );
			}
		}
	}

	/** Bộ lọc của trang thư viện hiện tại (null nếu không phải trang thư viện). */
	public static function filter(): ?DesignFilter {
		return self::$filter;
	}
}
