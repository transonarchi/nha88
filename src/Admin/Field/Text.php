<?php
declare(strict_types=1);

namespace Nha88\Admin\Field;

/** Ô chữ một dòng. $args['list'] = mảng gợi ý (datalist). */
class Text extends Field {

	protected string $input_type = 'text';

	public function input( string $name, mixed $value, string $id ): void {
		$list = isset( $this->args['list'] ) && is_array( $this->args['list'] ) ? $this->args['list'] : null;

		printf(
			'<input type="%s" class="regular-text" id="%s" name="%s" value="%s"%s%s%s>',
			esc_attr( $this->input_type ),
			esc_attr( $id ),
			esc_attr( $name ),
			esc_attr( is_scalar( $value ) ? (string) $value : '' ),
			$this->placeholder(), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- đã escape trong placeholder().
			null !== $list ? ' list="' . esc_attr( $id ) . '-list"' : '',
			$this->extra_attrs() // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);

		if ( null !== $list ) {
			printf( '<datalist id="%s-list">', esc_attr( $id ) );
			foreach ( $list as $option ) {
				printf( '<option value="%s">', esc_attr( (string) $option ) );
			}
			echo '</datalist>';
		}
	}

	protected function extra_attrs(): string {
		return '';
	}
}
