<?php
declare(strict_types=1);

namespace Nha88\Core;

use Nha88\Content\PostType\Design;
use Nha88\Content\PostType\Project;
use Nha88\Content\Taxonomy\Style;
use Nha88\Contracts\Service;

/**
 * CSS/JS phía khách. JS thuần, nạp kiểu defer; trang nào chỉ nạp JS của trang đó.
 * reCAPTCHA không nạp ở đây: main.js chỉ tải khi khách bắt đầu điền form.
 */
final class Assets implements Service {

	public const QUOTE_TEMPLATE = 'page-templates/bao-gia.php';

	public function register(): void {
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue' ] );
		add_filter( 'wp_resource_hints', [ $this, 'resource_hints' ], 10, 2 );
	}

	public function enqueue(): void {
		wp_enqueue_style( 'nha88-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:wght@500;600&display=swap', [], null );
		wp_enqueue_style( 'nha88-main', self::url( 'assets/css/main.css' ), [ 'nha88-fonts' ], self::version( 'assets/css/main.css' ) );

		$this->script( 'nha88-main', 'assets/js/main.js' );
		wp_localize_script(
			'nha88-main',
			'NHA88',
			[
				'restUrl'   => esc_url_raw( rest_url( 'nha88/v1/leads' ) ),
				'siteKey'   => Settings::text( 'recaptcha_site' ),
				'action'    => 'lead',
				'success'   => Settings::text( 'form_success' ),
				'errorText' => 'Chưa gửi được, anh/chị vui lòng thử lại hoặc gọi hotline.',
			]
		);

		if ( is_front_page() ) {
			$this->script( 'nha88-home', 'assets/js/home.js' );
		}

		if ( is_post_type_archive( Project::TYPE ) ) {
			$this->script( 'nha88-projects', 'assets/js/projects.js' );
		}

		if ( is_singular( Project::TYPE ) ) {
			$this->script( 'nha88-project', 'assets/js/project.js' );
		}

		if ( is_post_type_archive( Design::TYPE ) || is_tax( Style::TAXONOMY ) ) {
			$this->script( 'nha88-library', 'assets/js/library.js' );
		}

		if ( is_singular( Design::TYPE ) ) {
			wp_enqueue_style( 'photoswipe', self::url( 'assets/vendor/photoswipe/photoswipe.css' ), [], '5.4.3' );
			wp_register_script( 'photoswipe', self::url( 'assets/vendor/photoswipe/photoswipe.umd.min.js' ), [], '5.4.3', [ 'strategy' => 'defer' ] );
			$this->script( 'nha88-design', 'assets/js/design.js', [ 'nha88-main', 'photoswipe' ] );
		}

		if ( is_page_template( self::QUOTE_TEMPLATE ) ) {
			$this->script( 'nha88-quote', 'assets/js/quote.js' );
		}
	}

	/** @param list<string> $deps */
	private function script( string $handle, string $path, array $deps = [ 'nha88-main' ] ): void {
		if ( 'nha88-main' === $handle ) {
			$deps = [];
		}

		wp_enqueue_script( $handle, self::url( $path ), $deps, self::version( $path ), [ 'strategy' => 'defer', 'in_footer' => true ] );
	}

	/** @param array<int, mixed> $urls */
	public function resource_hints( array $urls, string $relation ): array {
		if ( 'preconnect' === $relation ) {
			$urls[] = [ 'href' => 'https://fonts.gstatic.com', 'crossorigin' ];
		}

		return $urls;
	}

	public static function url( string $path ): string {
		return NHA88_URI . '/' . ltrim( $path, '/' );
	}

	/** Version theo thời gian sửa file: sửa CSS/JS là trình duyệt tải bản mới. */
	public static function version( string $path ): string {
		$file = NHA88_DIR . '/' . ltrim( $path, '/' );

		return is_file( $file ) ? (string) filemtime( $file ) : NHA88_VERSION;
	}
}
