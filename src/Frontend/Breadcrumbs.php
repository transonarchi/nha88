<?php
declare(strict_types=1);

namespace Nha88\Frontend;

use Nha88\Content\PostType\Project as ProjectType;

/** Đường dẫn breadcrumb của trang hiện tại (dùng cho cả hiển thị và JSON-LD). */
final class Breadcrumbs {

	/** @return list<array{0:string, 1:string}> [nhãn, link]; mục cuối không có link. */
	public static function items(): array {
		$items = [ [ 'Trang chủ', home_url( '/' ) ] ];

		if ( is_singular( ProjectType::TYPE ) ) {
			$items[] = [ single_post_title( '', false ), '' ];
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
