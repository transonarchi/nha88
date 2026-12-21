<?php
declare(strict_types=1);

namespace Nha88\Repository;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design;
use Nha88\Query\TowerSorter;

/**
 * Chỉ mục nhẹ "dự án → tòa → số thiết kế", lấy bằng MỘT truy vấn và lưu cache.
 * Dùng cho: số tòa/số thiết kế trên thẻ dự án, ô chọn Dự án ▸ Tòa (trang chủ, báo giá), bộ lọc thư viện.
 * Cache bị xoá khi lưu/xoá một thiết kế (CacheInvalidator).
 */
final class DesignIndex {

	public const CACHE_KEY = 'nha88_design_index';

	/** @var array<int, array<string, int>>|null project_id => [ tòa => số thiết kế ] */
	private static ?array $index = null;

	/** @return array<int, array<string, int>> */
	public static function all(): array {
		if ( null !== self::$index ) {
			return self::$index;
		}

		$cached = get_transient( self::CACHE_KEY );

		if ( is_array( $cached ) ) {
			return self::$index = $cached;
		}

		global $wpdb;

		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT pm.meta_value AS project_id, COALESCE(toa.meta_value, '') AS tower, COUNT(*) AS total
				FROM {$wpdb->posts} p
				INNER JOIN {$wpdb->postmeta} pm ON pm.post_id = p.ID AND pm.meta_key = %s
				LEFT JOIN {$wpdb->postmeta} toa ON toa.post_id = p.ID AND toa.meta_key = %s
				WHERE p.post_type = %s AND p.post_status = 'publish'
				GROUP BY pm.meta_value, tower",
				Meta::DU_AN,
				Meta::TOA,
				Design::TYPE
			)
		);

		$index = [];

		foreach ( (array) $rows as $row ) {
			$project = (int) $row->project_id;
			$tower   = trim( (string) $row->tower );

			if ( $project > 0 ) {
				$index[ $project ][ $tower ] = ( $index[ $project ][ $tower ] ?? 0 ) + (int) $row->total;
			}
		}

		foreach ( $index as $project => $towers ) {
			uksort( $towers, static fn ( $a, $b ): int => TowerSorter::compare( (string) $a, (string) $b ) );
			$index[ $project ] = $towers;
		}

		set_transient( self::CACHE_KEY, $index, DAY_IN_SECONDS );

		return self::$index = $index;
	}

	/** @return list<string> Các tòa của dự án đã sắp xếp (tòa trống = ""). */
	public static function towers( int $project_id ): array {
		return array_map( 'strval', array_keys( self::all()[ $project_id ] ?? [] ) );
	}

	public static function tower_count( int $project_id ): int {
		return count( self::towers( $project_id ) );
	}

	public static function design_count( int $project_id ): int {
		return array_sum( self::all()[ $project_id ] ?? [] );
	}

	public static function flush(): void {
		self::$index = null;
		delete_transient( self::CACHE_KEY );
	}
}
