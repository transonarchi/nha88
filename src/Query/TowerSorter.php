<?php
declare(strict_types=1);

namespace Nha88\Query;

/** Sắp tên tòa tự nhiên: S1.01 < S1.03 < S1.10, West A < West B; tòa trống ("Khác") luôn cuối. */
final class TowerSorter {

	public static function compare( string $a, string $b ): int {
		if ( '' === $a || '' === $b ) {
			return ( '' === $a ) <=> ( '' === $b );
		}

		return strnatcasecmp( $a, $b );
	}

	/**
	 * @param list<string> $towers
	 * @return list<string>
	 */
	public static function sort( array $towers ): array {
		$towers = array_values( array_unique( $towers ) );
		usort( $towers, [ self::class, 'compare' ] );

		return $towers;
	}

	/** Giá trị tòa trên URL: tòa trống dùng "khac". */
	public static function to_param( string $tower ): string {
		return '' === $tower ? 'khac' : $tower;
	}

	public static function from_param( string $param ): string {
		return 'khac' === strtolower( $param ) ? '' : $param;
	}
}
