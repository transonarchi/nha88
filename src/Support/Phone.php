<?php
declare(strict_types=1);

namespace Nha88\Support;

/** Số điện thoại Việt Nam. */
final class Phone {

	/** Chuẩn hoá về dạng 0xxxxxxxxx; trả "" nếu không hợp lệ. */
	public static function normalize( string $raw ): string {
		$digits = preg_replace( '/\D/', '', $raw ) ?? '';

		if ( str_starts_with( $digits, '84' ) && strlen( $digits ) >= 11 ) {
			$digits = '0' . substr( $digits, 2 );
		}

		return preg_match( '/^0[1-9]\d{8,9}$/', $digits ) ? $digits : '';
	}
}
