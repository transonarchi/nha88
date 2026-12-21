<?php
declare(strict_types=1);

namespace Nha88\Frontend;

use Nha88\Content\PostType\Design as DesignType;
use Nha88\Content\PostType\Project as ProjectType;
use Nha88\Content\Taxonomy\Style;
use Nha88\Contracts\Service;
use Nha88\Core\Settings;
use Nha88\Model\Design;
use Nha88\Model\Project;
use Nha88\Query\ArchiveQuery;

/**
 * SEO cơ bản: tiêu đề, mô tả, Open Graph, JSON-LD breadcrumb, noindex trang lọc.
 * Nếu cài Yoast SEO / Rank Math thì nhường phần mô tả + Open Graph cho plugin.
 */
final class Seo implements Service {

	public function register(): void {
		add_filter( 'document_title_separator', static fn (): string => '|' );
		add_filter( 'document_title_parts', [ $this, 'title_parts' ] );
		add_filter( 'wp_robots', [ $this, 'robots' ] );
		add_action( 'wp_head', [ $this, 'head' ], 5 );
	}

	private static function has_seo_plugin(): bool {
		return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'SEOPRESS_VERSION' );
	}

	/** @param array<string, string> $parts */
	public function title_parts( array $parts ): array {
		if ( is_post_type_archive( DesignType::TYPE ) && ArchiveQuery::filter()?->is_real_works() ) {
			$parts['title'] = 'Công trình thực tế';
		} elseif ( is_post_type_archive( DesignType::TYPE ) ) {
			$parts['title'] = 'Thư viện thiết kế nội thất chung cư';
		} elseif ( is_post_type_archive( ProjectType::TYPE ) ) {
			$parts['title'] = 'Dự án chung cư';
		} elseif ( is_singular( ProjectType::TYPE ) ) {
			$parts['title'] = single_post_title( '', false ) . ' – Thiết kế nội thất theo tòa';
		} elseif ( is_singular( DesignType::TYPE ) ) {
			$project = Design::from( get_queried_object_id() )?->project();
			if ( $project ) {
				$parts['title'] = single_post_title( '', false ) . ' – ' . $project->name();
			}
		} elseif ( is_tax( Style::TAXONOMY ) ) {
			$parts['title'] = 'Thiết kế nội thất chung cư phong cách ' . single_term_title( '', false );
		}

		if ( is_front_page() ) {
			$parts['title']   = Settings::text( 'hero_title' ) ?: get_bloginfo( 'name' );
			$parts['tagline'] = Settings::text( 'brand_name' );
			unset( $parts['site'] );
		}

		return $parts;
	}

	/** Trang thư viện có lọc: không lập chỉ mục (tránh hàng trăm URL trùng nội dung), vẫn theo link. */
	public function robots( array $robots ): array {
		$filter = ArchiveQuery::filter();

		if ( $filter && $filter->is_filtered( is_tax( Style::TAXONOMY ) ) && ! ( $filter->is_real_works() && 1 === count( $filter->params() ) ) ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}

		return $robots;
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

		if ( is_singular() && ! is_front_page() ) {
			$post = get_queried_object();
			$text = $post instanceof \WP_Post ? ( $post->post_excerpt ?: $post->post_content ) : '';
		} elseif ( is_tax() || is_category() ) {
			$text = term_description();
		} elseif ( is_post_type_archive( ProjectType::TYPE ) ) {
			$text = 'Chọn dự án bạn đang sở hữu căn hộ để xem các phương án thiết kế nội thất chia theo từng tòa.';
		} elseif ( is_post_type_archive( DesignType::TYPE ) ) {
			$text = 'Thư viện phương án thiết kế nội thất chung cư, lọc theo dự án, tòa, phong cách và loại căn.';
		}

		if ( '' === trim( wp_strip_all_tags( $text ) ) ) {
			$text = Settings::text( 'hero_lead' ) ?: get_bloginfo( 'description' );
		}

		return wp_html_excerpt( trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( $text ) ) ) ?? '' ), 160, '…' );
	}

	private function image(): string {
		$id = 0;

		if ( is_singular( DesignType::TYPE ) ) {
			$id = Design::from( get_queried_object_id() )?->cover_id() ?? 0;
		} elseif ( is_singular() ) {
			$id = (int) get_post_thumbnail_id( get_queried_object_id() );
		}

		if ( ! $id ) {
			$id = (int) Settings::get( 'hero_image' );
		}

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
