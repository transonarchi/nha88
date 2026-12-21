<?php
declare(strict_types=1);

namespace Nha88\Frontend;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design;
use Nha88\Content\PostType\Project;
use Nha88\Content\Taxonomy\Style;
use Nha88\Core\Assets;

/**
 * Menu chính: danh sách link phẳng như prototype. Lấy từ vị trí menu "Menu chính";
 * chưa gán menu thì dùng menu mặc định (Trang chủ · Dự án · Thiết kế · Công trình thực tế · Báo giá).
 */
final class Menu {

	public static function print_primary(): void {
		foreach ( self::items() as [ $label, $url ] ) {
			printf(
				'<a href="%s"%s>%s</a>',
				esc_url( $url ),
				self::key_of_url( $url ) === self::current_key() && '' !== self::current_key() ? ' class="active" aria-current="page"' : '',
				esc_html( $label )
			);
		}
	}

	/** @return list<array{0:string, 1:string}> */
	public static function items(): array {
		$locations = get_nav_menu_locations();

		if ( ! empty( $locations['primary'] ) ) {
			$items = wp_get_nav_menu_items( $locations['primary'] );

			if ( is_array( $items ) && $items ) {
				$top = array_filter( $items, static fn ( $item ): bool => 0 === (int) $item->menu_item_parent );

				return array_values( array_map( static fn ( $item ): array => [ (string) $item->title, (string) $item->url ], $top ) );
			}
		}

		return self::default_items();
	}

	/** @return list<array{0:string, 1:string}> */
	public static function default_items(): array {
		$designs = (string) get_post_type_archive_link( Design::TYPE );
		$items   = [
			[ 'Trang chủ', home_url( '/' ) ],
			[ 'Dự án', (string) get_post_type_archive_link( Project::TYPE ) ],
			[ 'Thiết kế', $designs ],
			[ 'Công trình thực tế', add_query_arg( 'loai', Meta::LOAI_THUC_TE, $designs ) ],
		];

		$quote = self::quote_page_url();
		if ( '' !== $quote ) {
			$items[] = [ 'Báo giá', $quote ];
		}

		return $items;
	}

	/** Link trang dùng template Báo giá (trang đầu tiên tìm thấy). */
	public static function quote_page_url(): string {
		$pages = get_pages( [ 'meta_key' => '_wp_page_template', 'meta_value' => Assets::QUOTE_TEMPLATE, 'number' => 1 ] );

		return $pages ? (string) get_permalink( $pages[0] ) : '';
	}

	/** Trang hiện tại thuộc mục nào của menu. */
	private static function current_key(): string {
		static $key = null;

		if ( null !== $key ) {
			return $key;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$real = isset( $_GET['loai'] ) && Meta::LOAI_THUC_TE === $_GET['loai'];

		return $key = match ( true ) {
			is_front_page() => 'home',
			is_post_type_archive( Project::TYPE ), is_singular( Project::TYPE ) => 'projects',
			is_post_type_archive( Design::TYPE ) && $real => 'real',
			is_post_type_archive( Design::TYPE ), is_singular( Design::TYPE ), is_tax( Style::TAXONOMY ) => 'designs',
			is_page_template( Assets::QUOTE_TEMPLATE ) => 'quote',
			is_singular() => 'url:' . untrailingslashit( (string) get_permalink() ),
			default => '',
		};
	}

	/** Mục menu của một URL, để so với trang hiện tại. */
	private static function key_of_url( string $url ): string {
		$clean = untrailingslashit( strtok( $url, '?#' ) ?: '' );

		return match ( true ) {
			untrailingslashit( home_url( '/' ) ) === $clean => 'home',
			untrailingslashit( (string) get_post_type_archive_link( Project::TYPE ) ) === $clean => 'projects',
			untrailingslashit( (string) get_post_type_archive_link( Design::TYPE ) ) === $clean => str_contains( $url, 'loai=' . Meta::LOAI_THUC_TE ) ? 'real' : 'designs',
			'' !== self::quote_page_url() && untrailingslashit( self::quote_page_url() ) === $clean => 'quote',
			default => 'url:' . $clean,
		};
	}
}
