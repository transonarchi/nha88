<?php
declare(strict_types=1);

namespace Nha88\Admin\Field;

/** Ô chọn. $args['choices'] = [ giá trị => nhãn ]; $args['empty'] = nhãn dòng trống (nếu có). */
class Select extends Field {

	public function input( string $name, mixed $value, string $id ): void {
		printf( '<select id="%s" name="%s">', esc_attr( $id ), esc_attr( $name ) );

		if ( isset( $this->args['empty'] ) ) {
			printf( '<option value="">%s</option>', esc_html( (string) $this->args['empty'] ) );
		}

		foreach ( $this->choices() as $option => $label ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( (string) $option ), selected( (string) $value, (string) $option, false ), esc_html( (string) $label ) );
		}

		echo '</select>';
	}

	public function sanitize( mixed $raw ): mixed {
		$raw = is_scalar( $raw ) ? (string) $raw : '';

		return array_key_exists( $raw, $this->choices() ) ? $raw : '';
	}

	public function label_of( mixed $value ): string {
		return is_scalar( $value ) ? (string) ( $this->choices()[ $value ] ?? '' ) : '';
	}

	/** @return array<string|int, string> */
	protected function choices(): array {
		return (array) ( $this->args['choices'] ?? [] );
	}
}
