<?php
declare(strict_types=1);

namespace Nha88\Admin\Field;

/** Ô nhiều dòng. $args['code'] = true: giữ nguyên HTML/JS (chỉ người có quyền unfiltered_html). */
final class Textarea extends Field {

	public function input( string $name, mixed $value, string $id ): void {
		printf(
			'<textarea class="large-text%s" id="%s" name="%s" rows="%d"%s>%s</textarea>',
			empty( $this->args['code'] ) ? '' : ' code',
			esc_attr( $id ),
			esc_attr( $name ),
			(int) ( $this->args['rows'] ?? 3 ),
			$this->placeholder(), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_textarea( is_scalar( $value ) ? (string) $value : '' )
		);
	}

	public function sanitize( mixed $raw ): mixed {
		if ( isset( $this->args['sanitize'] ) ) {
			return parent::sanitize( $raw );
		}

		$raw = is_scalar( $raw ) ? (string) $raw : '';

		if ( ! empty( $this->args['code'] ) ) {
			return current_user_can( 'unfiltered_html' ) ? trim( $raw ) : wp_kses_post( $raw );
		}

		return sanitize_textarea_field( $raw );
	}
}
