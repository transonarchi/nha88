<?php
declare(strict_types=1);

namespace Nha88\Admin\Field;

/** Ô chữ một dòng. */
class Text extends Field {

	protected string $input_type = 'text';

	public function input( string $name, mixed $value, string $id ): void {
		printf(
			'<input type="%s" class="regular-text" id="%s" name="%s" value="%s"%s%s>',
			esc_attr( $this->input_type ),
			esc_attr( $id ),
			esc_attr( $name ),
			esc_attr( is_scalar( $value ) ? (string) $value : '' ),
			$this->placeholder(), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- đã escape trong placeholder().
			$this->extra_attrs() // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}

	protected function extra_attrs(): string {
		return '';
	}
}
