<?php
declare(strict_types=1);

namespace Nha88\Admin\Field;

use Nha88\Support\Money as MoneyFormat;

/** Ô số tiền, tự thêm dấu chấm hàng nghìn khi gõ (admin/fields.js). Lưu số nguyên. */
final class Money extends Text {

	public function input( string $name, mixed $value, string $id ): void {
		parent::input( $name, absint( $value ) ? MoneyFormat::number( absint( $value ) ) : '', $id );
	}

	public function sanitize( mixed $raw ): mixed {
		$digits = preg_replace( '/\D/', '', is_scalar( $raw ) ? (string) $raw : '' );

		return (int) $digits ?: '';
	}

	protected function extra_attrs(): string {
		return ' inputmode="numeric" data-nha88-money style="max-width:220px"';
	}
}
