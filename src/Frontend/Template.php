<?php
declare(strict_types=1);

namespace Nha88\Frontend;

/**
 * Nạp template part trong templates/ với tham số. Trong file, tham số có sẵn ở biến $args.
 *   Template::partial( 'card/design', [ 'design' => $design ] );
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

	/** In ảnh đính kèm, có alt dự phòng và lazy-load. */
	public static function image( int $id, string $size, string $alt = '', array $attr = [] ): void {
		if ( ! $id ) {
			return;
		}

		if ( '' !== $alt && '' === trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) ) {
			$attr['alt'] = $alt;
		}

		echo wp_get_attachment_image( $id, $size, false, $attr ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core đã escape.
	}

	/** In JSON an toàn trong thẻ <script type="application/json">. */
	public static function json( string $id, mixed $data ): void {
		printf(
			'<script type="application/json" id="%s">%s</script>',
			esc_attr( $id ),
			wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}
}
