<?php
declare(strict_types=1);

namespace Nha88\Support;

/** Định dạng tiền ngắn gọn kiểu Việt: 4,5 tr; 260 triệu; 1,2 tỷ. */
final class Money {

	/** Đơn giá/m²: 150k, 3,5 tr. */
	public static function unit( float $value ): string {
		return $value >= 1e6
			? self::num( $value / 1e6, 1 ) . ' tr'
			: self::num( $value / 1e3, 0 ) . 'k';
	}

	public static function total( float $value ): string {
		return $value >= 1e9
			? self::num( $value / 1e9, 2 ) . ' tỷ'
			: self::num( round( $value / 1e6 ), 0 ) . ' triệu';
	}

	private static function num( float $value, int $decimals ): string {
		$text = number_format( $value, $decimals, ',', '.' );

		return $decimals > 0 ? rtrim( rtrim( $text, '0' ), ',' ) : $text;
	}
}
