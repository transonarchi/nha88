<?php
declare(strict_types=1);

namespace Nha88\Support;

/** Định dạng tiền Việt: 85.000.000 ₫. */
final class Money {

	public static function vnd( int $value ): string {
		return self::number( $value ) . ' ₫';
	}

	public static function number( int $value ): string {
		return number_format( $value, 0, ',', '.' );
	}
}
