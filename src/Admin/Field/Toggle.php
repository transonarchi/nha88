<?php
declare(strict_types=1);

namespace Nha88\Admin\Field;

/** Ô bật/tắt. Lưu 1, tắt thì xoá. $args['text'] = chữ cạnh ô. */
final class Toggle extends Field {

	public function input( string $name, mixed $value, string $id ): void {
		printf(
			'<label><input type="checkbox" id="%s" name="%s" value="1"%s> %s</label>',
			esc_attr( $id ),
			esc_attr( $name ),
			checked( ! empty( $value ), true, false ),
			esc_html( (string) ( $this->args['text'] ?? '' ) )
		);
	}

	public function sanitize( mixed $raw ): mixed {
		return empty( $raw ) ? '' : 1;
	}
}
