<?php
declare(strict_types=1);

namespace Nha88\Admin\Field;

/** Ô số. $args: min, max, step. Rỗng thì không lưu. */
final class Number extends Text {

	protected string $input_type = 'number';

	public function sanitize( mixed $raw ): mixed {
		$raw = is_scalar( $raw ) ? str_replace( ',', '.', trim( (string) $raw ) ) : '';

		if ( '' === $raw || ! is_numeric( $raw ) ) {
			return '';
		}

		$step = (string) ( $this->args['step'] ?? '1' );

		return str_contains( $step, '.' ) || 'any' === $step ? (float) $raw : (int) round( (float) $raw );
	}

	protected function extra_attrs(): string {
		$attrs = '';
		foreach ( [ 'min', 'max', 'step' ] as $attr ) {
			if ( isset( $this->args[ $attr ] ) ) {
				$attrs .= sprintf( ' %s="%s"', $attr, esc_attr( (string) $this->args[ $attr ] ) );
			}
		}

		return $attrs . ' style="max-width:160px"';
	}
}
