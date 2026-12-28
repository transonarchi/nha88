<?php
declare(strict_types=1);

namespace Nha88\Builder;

use Nha88\Contracts\Service;
use Nha88\Core\Assets;

/**
 * Ghép page builder của plugin Unyson (homevietdesign-ai/unyson) cho trang chủ và trang tĩnh.
 * Khối riêng và phần ghi đè khối nằm trong framework-customizations/. Tắt plugin thì theme chạy như không có builder.
 */
final class PageBuilder implements Service {

	private const MIN_VERSION = '2.8.8';

	/** Khối của Unyson chưa dùng tới. Bỏ khỏi danh sách này là khối hiện lại trong builder. */
	private const HIDDEN = [
		'calendar',
		'fw_countdown',
		'fw_posts_grid',
		'fw_progress_bars',
		'fw_social_icons',
		'icon',
		'map',
		'notification',
		'table',
		'team_member',
		'widget_area',
	];

	public function register(): void {
		add_filter( 'fw_ext_shortcodes_disable_shortcodes', [ $this, 'hide_shortcodes' ] );
		add_filter( 'fw_use_sessions', [ $this, 'use_sessions' ] );
		add_filter( 'fw_shortcode_render_view', [ $this, 'section_video' ], 10, 3 );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue' ] );
		add_action( 'admin_notices', [ $this, 'admin_notice' ] );
	}

	/**
	 * Unyson mở phiên PHP ở mọi trang để giữ thông báo, làm trang bị gắn no-store và không lưu cache được.
	 * Ngoài web theme không dùng thông báo này nên chỉ mở trong quản trị.
	 */
	public function use_sessions( mixed $use ): bool {
		return $use && is_admin();
	}

	/** Trang có được dựng bằng builder không. Đã bật builder mà chưa có khối nào thì coi như chưa dựng. */
	public static function is_active( int $post_id ): bool {
		$builder = $post_id && function_exists( 'fw_ext' ) ? fw_ext( 'page-builder' ) : null;

		if ( ! $builder || ! $builder->is_builder_post( $post_id ) ) {
			return false;
		}

		$json = fw_get_db_post_option( $post_id, 'page-builder/json' );

		return is_string( $json ) && ! empty( json_decode( $json, true ) );
	}

	/**
	 * Chỉ ẩn trong quản trị: khối đã lỡ dùng trong trang vẫn hiển thị, không in mã thô ra web.
	 *
	 * @param list<string> $tags
	 */
	public function hide_shortcodes( array $tags ): array {
		return is_admin() ? array_merge( $tags, self::HIDDEN ) : $tags;
	}

	/** jQuery và script nền video của khối Section chỉ nạp khi section có nền video (static.php của theme đã bỏ). */
	public function section_video( array $extra, mixed $atts, string $tag ): array {
		if ( 'section' === $tag && ! empty( $atts['video'] ) && ! is_admin() ) {
			fw_include_file_isolated( fw_ext( 'shortcodes' )->get_shortcode( 'section' )->get_declared_path( '/static.php' ) );
		}

		return $extra;
	}

	public function enqueue(): void {
		if ( is_page() && self::is_active( get_queried_object_id() ) ) {
			wp_enqueue_style( 'nha88-builder', Assets::url( 'assets/css/builder.css' ), [ 'nha88-main' ], Assets::version( 'assets/css/builder.css' ) );
		}
	}

	/** Nhắc khi Unyson cũ hơn bản theme cần, hoặc chưa bật extension Page Builder. */
	public function admin_notice(): void {
		if ( ! function_exists( 'fw' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( version_compare( (string) fw()->manifest->get_version(), self::MIN_VERSION, '<' ) ) {
			$message = 'Theme Nha88 cần plugin Unyson từ bản ' . self::MIN_VERSION . '. Vào Plugin để cập nhật.';
		} elseif ( ! fw_ext( 'page-builder' ) ) {
			$message = 'Page Builder của Unyson chưa bật. Vào menu Unyson, bấm Activate ở Page Builder.';
		} else {
			return;
		}

		printf( '<div class="notice notice-warning"><p>%s</p></div>', esc_html( $message ) );
	}
}
