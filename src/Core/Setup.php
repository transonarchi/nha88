<?php
declare(strict_types=1);

namespace Nha88\Core;

use Nha88\Content\PostType\Design;
use Nha88\Content\PostType\Project;
use Nha88\Contracts\Service;

/** Thiết lập theme: support, cỡ ảnh, tắt phần thừa của WordPress. */
final class Setup implements Service {

	public const IMG_CARD = 'nha88-card'; // 800×600 cắt đúng tỉ lệ 4:3 cho thẻ
	public const IMG_WIDE = 'nha88-wide'; // rộng 1600, giữ tỉ lệ, cho ảnh lớn

	public function register(): void {
		add_action( 'after_setup_theme', [ $this, 'setup' ] );
		add_action( 'init', [ $this, 'cleanup' ] );
		add_filter( 'use_block_editor_for_post_type', [ $this, 'classic_editor_for_cpt' ], 10, 2 );
		add_filter( 'kses_allowed_protocols', [ $this, 'allow_zalo_protocol' ] );
		add_filter( 'excerpt_length', static fn (): int => 30 );
		add_filter( 'excerpt_more', static fn (): string => '…' );
		add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );
	}

	public function setup(): void {
		load_theme_textdomain( 'nha88', NHA88_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'unyson-layout' ); // khung CSS của Unyson, xem Assets::layout()
		add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script' ] );

		add_image_size( self::IMG_CARD, 800, 600, true );
		add_image_size( self::IMG_WIDE, 1600, 0, false );
	}

	/** Bỏ emoji, oEmbed discovery, generator... không dùng trên site. */
	public function cleanup(): void {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	}

	/** Dự án và Loại căn hộ dùng trình soạn thảo cổ điển: meta box gọn, nhập liệu nhanh. */
	public function classic_editor_for_cpt( bool $use, string $post_type ): bool {
		return in_array( $post_type, [ Project::TYPE, Design::TYPE ], true ) ? false : $use;
	}

	/** @param list<string> $protocols */
	public function allow_zalo_protocol( array $protocols ): array {
		$protocols[] = 'zalo';

		return $protocols;
	}
}
