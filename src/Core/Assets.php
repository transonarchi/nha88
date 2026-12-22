<?php
declare(strict_types=1);

namespace Nha88\Core;

use Nha88\Content\PostType\Project;
use Nha88\Contracts\Service;

/**
 * CSS/JS phía khách. JS thuần, nạp kiểu defer; trang nào chỉ nạp CSS, JS của trang đó.
 */
final class Assets implements Service {

	public function register(): void {
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue' ] );
		add_filter( 'wp_resource_hints', [ $this, 'resource_hints' ], 10, 2 );
	}

	public function enqueue(): void {
		wp_enqueue_style( 'nha88-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:wght@500;600&display=swap', [], null );
		$this->style( 'nha88-main', 'assets/css/main.css', [ 'nha88-fonts' ] );

		if ( is_front_page() ) {
			$this->style( 'nha88-home', 'assets/css/home.css' );
			$this->script( 'nha88-home', 'assets/js/home.js' );
		} elseif ( is_singular( Project::TYPE ) ) {
			wp_enqueue_style( 'photoswipe', self::url( 'assets/vendor/photoswipe/photoswipe.css' ), [], '5.4.3' );
			wp_register_script( 'photoswipe', self::url( 'assets/vendor/photoswipe/photoswipe.umd.min.js' ), [], '5.4.3', [ 'strategy' => 'defer' ] );
			$this->style( 'nha88-project', 'assets/css/project.css' );
			$this->script( 'nha88-project', 'assets/js/project.js', [ 'photoswipe' ] );
			wp_localize_script( 'nha88-project', 'NHA88_PROJECT', [ 'pannellumUrl' => self::url( 'assets/vendor/pannellum/' ) ] );
		} else {
			$this->style( 'nha88-content', 'assets/css/content.css' );
		}

		$this->script( 'nha88-support', 'assets/js/support.js' );

		if ( self::has_form() || Settings::has_booking() ) {
			$this->script( 'nha88-form', 'assets/js/form.js' );
			wp_localize_script(
				'nha88-form',
				'NHA88',
				[
					'restUrl'   => esc_url_raw( rest_url( 'nha88/v1/leads' ) ),
					'errorText' => 'Chưa gửi được, anh/chị vui lòng thử lại hoặc gọi điện cho chúng tôi.',
				]
			);
		}
	}

	/** Trang có nút mở popup đăng ký: trang dự án và bài viết. */
	public static function has_form(): bool {
		return is_singular( [ Project::TYPE, 'post' ] );
	}

	/** @param list<string> $deps */
	private function style( string $handle, string $path, array $deps = [ 'nha88-main' ] ): void {
		wp_enqueue_style( $handle, self::url( $path ), $deps, self::version( $path ) );
	}

	/** @param list<string> $deps */
	private function script( string $handle, string $path, array $deps = [] ): void {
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
