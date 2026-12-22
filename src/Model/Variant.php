<?php
declare(strict_types=1);

namespace Nha88\Model;

use Nha88\Content\Taxonomy\Style;
use Nha88\Support\Youtube;

/**
 * Phương án: một loại căn hộ theo một phong cách, có ảnh, mặt bằng, 3D, 360°, video, dự toán riêng.
 * Dựng từ một dòng của meta Meta::PHUONG_AN.
 */
final class Variant {

	/**
	 * @param list<int>      $image_ids
	 * @param list<int>      $render_ids
	 * @param list<Panorama> $panoramas
	 * @param list<Video>    $videos
	 */
	private function __construct(
		public readonly int $style_id,
		public readonly string $name,
		public readonly string $slug,
		public readonly array $image_ids,
		public readonly int $plan_id,
		public readonly array $render_ids,
		public readonly array $panoramas,
		public readonly array $videos,
		public readonly ?Estimate $rough,
		public readonly ?Estimate $wood,
	) {}

	/**
	 * Null nếu chưa chọn phong cách hoặc chưa nhập gì.
	 *
	 * @param array<string, mixed> $row
	 */
	public static function from_row( array $row ): ?self {
		$term = get_term( absint( $row['phong_cach'] ?? 0 ), Style::TAXONOMY );

		if ( ! $term instanceof \WP_Term ) {
			return null;
		}

		$variant = new self(
			style_id: $term->term_id,
			name: html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' ),
			slug: $term->slug,
			image_ids: self::ids( $row['anh'] ?? [] ),
			plan_id: absint( $row['mat_bang'] ?? 0 ),
			render_ids: self::ids( $row['anh_3d'] ?? [] ),
			panoramas: self::panoramas( $row['anh_360'] ?? [] ),
			videos: self::videos( $row['videos'] ?? [] ),
			rough: self::estimate( $row['tho_gia'] ?? 0, $row['tho_mo_ta'] ?? '' ),
			wood: self::estimate( $row['go_gia'] ?? 0, $row['go_mo_ta'] ?? '' ),
		);

		return $variant->all_image_ids() || $variant->videos || $variant->rough || $variant->wood ? $variant : null;
	}

	/** @return list<int> Mọi ảnh của phương án, ảnh thiết kế trước. */
	public function all_image_ids(): array {
		return array_values(
			array_filter(
				[
					...$this->image_ids,
					...$this->render_ids,
					$this->plan_id,
					...array_map( static fn ( Panorama $pano ): int => $pano->image_id, $this->panoramas ),
				]
			)
		);
	}

	/** @return list<Panorama> */
	private static function panoramas( mixed $rows ): array {
		$list = [];

		foreach ( self::rows( $rows ) as $row ) {
			$image = absint( $row['anh'] ?? 0 );

			if ( $image ) {
				$list[] = new Panorama( (string) ( $row['ten'] ?? '' ) ?: 'Phòng ' . ( count( $list ) + 1 ), $image );
			}
		}

		return $list;
	}

	/** @return list<Video> */
	private static function videos( mixed $rows ): array {
		$list = [];

		foreach ( self::rows( $rows ) as $row ) {
			$id = Youtube::id( (string) ( $row['url'] ?? '' ) );

			if ( '' !== $id ) {
				$list[] = new Video( (string) ( $row['ten'] ?? '' ), $id );
			}
		}

		return $list;
	}

	/** Null nếu chưa nhập gì. */
	private static function estimate( mixed $price, mixed $text ): ?Estimate {
		$price = is_scalar( $price ) ? absint( $price ) : 0;
		$lines = array_values( array_filter( array_map( 'trim', explode( "\n", is_scalar( $text ) ? (string) $text : '' ) ), 'strlen' ) );

		return $price || $lines ? new Estimate( $price, $lines ) : null;
	}

	/** @return list<array<string, mixed>> */
	private static function rows( mixed $value ): array {
		return is_array( $value ) ? array_values( array_filter( $value, 'is_array' ) ) : [];
	}

	/** @return list<int> */
	private static function ids( mixed $value ): array {
		return array_values( array_filter( array_map( 'absint', (array) $value ) ) );
	}
}
