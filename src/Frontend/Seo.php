<?php
declare(strict_types=1);

namespace Nha88\Frontend;

use Nha88\Content\PostType\Project as ProjectType;
use Nha88\Contracts\Service;
use Nha88\Core\Settings;
use Nha88\Support\Request;

/**
 * SEO cơ bản: tiêu đề, mô tả, Open Graph, JSON-LD breadcrumb, noindex trang kết quả tìm.
 * Nếu cài Yoast SEO / Rank Math thì nhường phần mô tả + Open Graph cho plugin.
 */
final class Seo implements Service {

	public function register(): void {
		add_filter( 'document_title_separator', static fn (): string => '|' );
		add_filter( 'document_title_parts', [ $this, 'title_parts' ] );
		add_filter( 'wp_robots', [ $this, 'robots' ] );
		add_filter( 'get_canonical_url', [ $this, 'canonical' ] );
		add_action( 'wp_head', [ $this, 'head' ], 5 );
	}

	private static function has_seo_plugin(): bool {
		return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'SEOPRESS_VERSION' );
	}

	/** @param array<string, string> $parts */
	public function title_parts( array $parts ): array {
		if ( is_singular( ProjectType::TYPE ) ) {
			$parts['title'] = single_post_title( '', false ) . ' – Thiết kế nội thất căn hộ';
		}

		if ( is_front_page() ) {
			$parts['title']   = Settings::text( 'company_name' ) ?: get_bloginfo( 'name' );
			$parts['tagline'] = Settings::lines( 'company_info' )[0] ?? get_bloginfo( 'description' );
			unset( $parts['site'] );
		}

		if ( self::is_paged_view() ) {
			$parts['page'] = 'Trang ' . Request::page();
		}

		return $parts;
	}

	/** Trang chủ hay trang dự án đang ở trang 2 trở đi. */
	private static function is_paged_view(): bool {
		return ( is_front_page() || is_singular( ProjectType::TYPE ) ) && Request::page() > 1;
	}

	/** Kết quả tìm dự án: không lập chỉ mục, vẫn theo link. */
	public function robots( array $robots ): array {
		if ( is_front_page() && '' !== Request::keyword() ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}

		return $robots;
	}

	/** Trang 2 trở đi có nội dung riêng nên giữ ?trang= trong canonical. */
	public function canonical( string $url ): string {
		return self::is_paged_view() ? add_query_arg( 'trang', Request::page(), $url ) : $url;
	}

	public function head(): void {
		$this->breadcrumb_schema();

		if ( self::has_seo_plugin() ) {
			return;
		}

		$description = $this->description();
		$image       = $this->image();

		if ( '' !== $description ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
		}

		$tags = [
			'og:type'        => is_singular() && ! is_front_page() ? 'article' : 'website',
			'og:site_name'   => Settings::text( 'brand_name' ) ?: get_bloginfo( 'name' ),
			'og:title'       => wp_get_document_title(),
			'og:description' => $description,
			'og:url'         => $this->current_url(),
			'og:image'       => $image,
			'og:locale'      => 'vi_VN',
		];

		foreach ( array_filter( $tags ) as $property => $content ) {
			printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( $content ) );
		}

		if ( '' !== $image ) {
			echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		}
	}

	private function description(): string {
		$text = '';

		if ( is_singular( ProjectType::TYPE ) ) {
			$text = sprintf( 'Thiết kế nội thất %s: ảnh theo phong cách, mặt bằng, 3D, 360° và dự toán cho từng loại căn hộ.', single_post_title( '', false ) );
		} elseif ( is_singular() && ! is_front_page() ) {
			$post = get_queried_object();
			$text = $post instanceof \WP_Post ? ( $post->post_excerpt ?: $post->post_content ) : '';
		} elseif ( is_category() || is_tag() ) {
			$text = term_description();
		}

		if ( '' === trim( wp_strip_all_tags( $text ) ) ) {
			$text = Settings::lines( 'company_info' )[0] ?? get_bloginfo( 'description' );
		}

		return wp_html_excerpt( trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( $text ) ) ) ?? '' ), 160, '…' );
	}

	private function image(): string {
		$id = is_singular() ? (int) get_post_thumbnail_id( get_queried_object_id() ) : 0;
		$id = $id ?: (int) Settings::get( 'logo' );

		return $id ? (string) wp_get_attachment_image_url( $id, 'large' ) : '';
	}

	private function current_url(): string {
		if ( is_singular() ) {
			return (string) get_permalink( get_queried_object_id() );
		}

		global $wp;

		return home_url( trailingslashit( (string) $wp->request ) );
	}

	private function breadcrumb_schema(): void {
		if ( is_front_page() ) {
			return;
		}

		$items    = Breadcrumbs::items();
		$elements = [];

		foreach ( $items as $i => [ $label, $url ] ) {
			$element = [ '@type' => 'ListItem', 'position' => $i + 1, 'name' => wp_strip_all_tags( $label ) ];
			if ( '' !== $url ) {
				$element['item'] = $url;
			}
			$elements[] = $element;
		}

		$schema = [ '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $elements ];

		printf(
			'<script type="application/ld+json">%s</script>' . "\n",
			wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}
}
