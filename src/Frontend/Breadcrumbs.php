<?php
declare(strict_types=1);

namespace Nha88\Frontend;

use Nha88\Content\PostType\Design as DesignType;
use Nha88\Content\PostType\Project as ProjectType;
use Nha88\Content\Taxonomy\Style;
use Nha88\Model\Design;
use Nha88\Model\Project;
use Nha88\Query\ArchiveQuery;

/** Đường dẫn breadcrumb của trang hiện tại (dùng cho cả hiển thị và JSON-LD). */
final class Breadcrumbs {

	/** @return list<array{0:string, 1:string}> [nhãn, link]; mục cuối không có link. */
	public static function items(): array {
		$items = [ [ 'Trang chủ', home_url( '/' ) ] ];
		$projects = [ 'Dự án', (string) get_post_type_archive_link( ProjectType::TYPE ) ];
		$designs  = [ 'Thiết kế', (string) get_post_type_archive_link( DesignType::TYPE ) ];

		if ( is_singular( DesignType::TYPE ) ) {
			$design  = Design::from( get_queried_object_id() );
			$project = $design?->project();
			$items[] = $projects;

			if ( $design && $project ) {
				$items[] = [ $project->name(), $project->url() ];
				$items[] = [ 'Tòa ' . $design->tower_label(), $project->url( \Nha88\Query\TowerSorter::to_param( $design->tower() ) ) ];
			}

			$items[] = [ single_post_title( '', false ), '' ];
		} elseif ( is_singular( ProjectType::TYPE ) ) {
			$items[] = $projects;
			$items[] = [ single_post_title( '', false ), '' ];
		} elseif ( is_post_type_archive( ProjectType::TYPE ) ) {
			$items[] = [ 'Dự án', '' ];
		} elseif ( is_post_type_archive( DesignType::TYPE ) ) {
			$items[] = [ ArchiveQuery::filter()?->is_real_works() ? 'Công trình thực tế' : 'Thiết kế', '' ];
		} elseif ( is_tax( Style::TAXONOMY ) ) {
			$items[] = $designs;
			$items[] = [ single_term_title( '', false ), '' ];
		} elseif ( is_singular( 'post' ) ) {
			$blog = (int) get_option( 'page_for_posts' );
			if ( $blog ) {
				$items[] = [ get_the_title( $blog ), (string) get_permalink( $blog ) ];
			}
			$items[] = [ single_post_title( '', false ), '' ];
		} elseif ( is_page() ) {
			foreach ( array_reverse( get_post_ancestors( get_queried_object_id() ) ) as $ancestor ) {
				$items[] = [ get_the_title( $ancestor ), (string) get_permalink( $ancestor ) ];
			}
			$items[] = [ single_post_title( '', false ), '' ];
		} elseif ( is_home() ) {
			$items[] = [ (int) get_option( 'page_for_posts' ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : 'Cẩm nang', '' ];
		} elseif ( is_search() ) {
			$items[] = [ 'Tìm kiếm', '' ];
		} elseif ( is_archive() ) {
			$items[] = [ wp_strip_all_tags( get_the_archive_title() ), '' ];
		} elseif ( is_404() ) {
			$items[] = [ 'Không tìm thấy trang', '' ];
		}

		return $items;
	}

	public static function print( string $class = 'breadcrumb' ): void {
		Template::partial( 'layout/breadcrumbs', [ 'items' => self::items(), 'class' => $class ] );
	}
}
