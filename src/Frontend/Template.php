<?php
declare(strict_types=1);

namespace Nha88\Frontend;

use Nha88\Core\Setup;

/**
 * Nạp template part trong templates/ với tham số. Trong file, tham số có sẵn ở biến $args.
 *   Template::partial( 'card/project', [ 'project' => $project ] );
 */
final class Template {

	/** @param array<string, mixed> $args */
	public static function partial( string $name, array $args = [] ): void {
		$name = trim( str_replace( '..', '', $name ), '/' );
		$file = locate_template( 'templates/' . $name . '.php' );

		if ( '' === $file ) {
			return;
		}

		( static function ( string $__file, array $args ): void {
			require $__file;
		} )( $file, $args );
	}

	/** @param array<string, mixed> $args */
	public static function render( string $name, array $args = [] ): string {
		ob_start();
		self::partial( $name, $args );

		return (string) ob_get_clean();
	}

	/** Thuộc tính cho link mở ảnh lớn bằng PhotoSwipe (href, kích thước), đã escape. */
	public static function zoom_attrs( int $image_id ): string {
		[ $url, $width, $height ] = wp_get_attachment_image_src( $image_id, Setup::IMG_WIDE ) ?: [ '', 0, 0 ];

		return sprintf( 'href="%s" data-zoom data-width="%d" data-height="%d"', esc_url( $url ), $width, $height );
	}
}
