<?php
declare(strict_types=1);

namespace Nha88\Frontend;

use Nha88\Content\PostType\Design as DesignType;
use Nha88\Contracts\Service;
use Nha88\Model\Design;

/**
 * Chuyển hướng 301 các trang của bố cục cũ:
 *   /thiet-ke/{slug}/ -> trang dự án chứa loại căn hộ đó
 *   /du-an/, /thiet-ke/, /phong-cach/…, /bao-gia/ -> trang chủ
 */
final class Redirects implements Service {

	private const OLD_QUOTE_TEMPLATE = 'page-templates/bao-gia.php';

	public function register(): void {
		// Trước redirect_canonical (10), nếu không WordPress sẽ tự đoán sang bài có slug gần giống.
		add_action( 'template_redirect', [ $this, 'redirect' ], 5 );
	}

	public function redirect(): void {
		$old_quote_page = is_page() && self::OLD_QUOTE_TEMPLATE === get_page_template_slug();

		if ( ! is_404() && ! $old_quote_page ) {
			return;
		}

		global $wp;

		$target = $old_quote_page ? home_url( '/' ) : $this->target( trim( (string) $wp->request, '/' ) );

		if ( '' !== $target ) {
			wp_safe_redirect( $target, 301 );
			exit;
		}
	}

	private function target( string $path ): string {
		if ( preg_match( '#^thiet-ke/([^/]+)$#', $path, $match ) ) {
			$post    = get_page_by_path( $match[1], OBJECT, DesignType::TYPE );
			$project = $post instanceof \WP_Post && 'publish' === $post->post_status ? Design::from( $post )?->project() : null;

			if ( $project && 'publish' === $project->post->post_status ) {
				return $project->url();
			}
		}

		return preg_match( '#^(du-an(/page/\d+)?|thiet-ke(/.*)?|phong-cach(/.*)?|bao-gia)$#', $path ) ? home_url( '/' ) : '';
	}
}
