<?php
declare(strict_types=1);

namespace Nha88\Demo;

/**
 * Dữ liệu mẫu, khớp với prototype/assets/js/data.js. Tên tòa, giá, mô tả chỉ để minh họa.
 * Ảnh là tên file trong assets/img/demo/ (ảnh dựng máy, không phải công trình thật).
 */
final class DemoData {

	/** 10 ảnh của mỗi phong cách, theo thứ tự hiện trong slider. */
	private const ROOMS = [ 'khach-1', 'khach-2', 'ngu-1', 'ngu-2', 'bep-1', 'bep-2', 'khach-3', 'khach-4', 'ngu-3', 'bep-3' ];

	public const STYLES = [ 'hien-dai' => 'Hiện đại', 'tan-co-dien' => 'Tân cổ điển', 'japandi' => 'Japandi' ];

	private const STYLE_FILES = [ 'hien-dai' => 'hd', 'tan-co-dien' => 'tcd', 'japandi' => 'jp' ];

	/** Ảnh 3D của mỗi phong cách. */
	private const RENDERS = [ 'khach-4', 'bep-1', 'ngu-1', 'bep-3', 'ngu-3', 'khach-1' ];

	/** Chênh lệch giá minh họa giữa các phong cách, phần trăm. */
	private const PRICE = [ 'hien-dai' => 100, 'tan-co-dien' => 135, 'japandi' => 110 ];

	private const ROUGH_TEXT = [
		'hien-dai'    => "Cải tạo tường ngăn, trát và sơn bả toàn bộ\nTrần thạch cao phẳng, đèn âm trần\nSàn gỗ công nghiệp các phòng\nĐiện nước, ổ cắm theo bản vẽ thiết kế",
		'tan-co-dien' => "Cải tạo tường ngăn, sơn bả, ốp phào chỉ tường\nTrần thạch cao giật cấp, phào trần\nSàn gỗ xương cá phòng khách\nĐiện nước, đèn chùm, ổ cắm theo bản vẽ",
		'japandi'     => "Cải tạo tường ngăn, sơn hiệu ứng\nTrần thạch cao phẳng, nẹp gỗ\nSàn gỗ sáng màu các phòng\nĐiện nước, ổ cắm theo bản vẽ thiết kế",
	];

	private const WOOD_TEXT = [
		'hien-dai'    => "Tủ bếp trên và dưới, đảo bếp\nKệ tivi, vách trang trí phòng khách\nGiường, tab đầu giường, tủ áo kịch trần\nTủ giày và tủ lavabo",
		'tan-co-dien' => "Tủ bếp cánh soi huỳnh, đảo bếp\nKệ tivi, vách ốp phào\nGiường bọc nệm, tủ áo cánh soi\nTủ giày và tủ lavabo",
		'japandi'     => "Tủ bếp vân gỗ sồi, đảo bếp\nKệ tivi thấp, vách nan gỗ\nGiường thấp, tủ áo cánh lùa\nTủ giày và tủ lavabo",
	];

	public const PANORAMAS = [ 'Phòng khách' => '360-khach', 'Phòng ngủ' => '360-ngu', 'Bếp' => '360-bep' ];

	/** @return array<string, string> Chỉ điền vào ô Cài đặt theme đang trống. */
	public static function settings(): array {
		return [
			'company_name' => 'NỘI THẤT HOME VIỆT',
			'company_info' => "Thiết kế và thi công nội thất chung cư\nSố 88, đường Mẫu, Nam Từ Liêm, Hà Nội\nMã số thuế: 0100000000",
			'brand_name'   => 'HOME VIỆT',
			'hotline'      => '0900 000 088',
			'zalo'         => '0900000088',
			'email'        => 'lienhe@example.com',
			'map_embed'    => 'https://www.google.com/maps?q=Nam+Tu+Liem,+Ha+Noi&output=embed',
		];
	}

	/** @return list<array{name: string, slug: string, image: string, units: list<int>}> units = vị trí trong units(). */
	public static function projects(): array {
		$names = [
			'S1.03 Vinhomes Smart City', 'S1.01 Vinhomes Smart City', 'S1.05 Vinhomes Smart City', 'West A Masteri West Heights',
			'West B Masteri West Heights', 'West C Masteri West Heights', 'West D Masteri West Heights', 'R1.01 The Zenpark',
			'R1.03 The Zenpark', 'R1.05 The Zenpark', 'S2.01 Vinhomes Ocean Park', 'S2.02 Vinhomes Ocean Park',
			'S2.03 Vinhomes Ocean Park', 'S2.05 Vinhomes Ocean Park', 'S1.02 Vinhomes Smart City', 'S1.06 Vinhomes Smart City',
		];

		return array_map(
			static fn ( string $name, int $i ): array => [
				'name'  => $name,
				'slug'  => sanitize_title( $name ),
				'image' => 'toa-' . ( $i % 10 + 1 ),
				// Dự án đầu có đủ 7 loại căn để thấy phân trang, các dự án khác 3 loại.
				'units' => 0 === $i ? range( 0, 6 ) : range( 0, 2 ),
			],
			$names,
			array_keys( $names )
		);
	}

	/**
	 * Mỗi loại căn: phong cách => các phần đã nhập (mb mặt bằng, 3d, 360, video, tho, go). Phần thiếu thì nút không hiện.
	 *
	 * @return list<array{name: string, before: string, variants: array<string, array<string, mixed>>}>
	 */
	public static function units(): array {
		return [
			self::unit( 'Căn 2PN 63 m²', '2pn', 85, 195, [ 'hien-dai' => 'mb 3d 360 video tho go', 'tan-co-dien' => 'mb 3d tho go', 'japandi' => 'mb 3d video tho go' ] ),
			self::unit( 'Căn 1PN 47 m²', '1pn', 58, 132, [ 'hien-dai' => 'mb 3d 360 tho go', 'japandi' => 'mb tho go' ] ),
			self::unit( 'Căn 3PN 82 m²', '2pn', 120, 285, [ 'tan-co-dien' => 'mb 3d video tho go', 'hien-dai' => 'mb 3d tho go' ] ),
			self::unit( 'Căn studio 31 m²', '1pn', 40, 88, [ 'japandi' => 'mb go' ] ),
			self::unit( 'Căn 2PN 59 m²', '2pn', 79, 182, [ 'hien-dai' => 'mb 3d tho go', 'japandi' => 'mb 3d tho go' ] ),
			self::unit( 'Căn 2PN góc 68 m²', '2pn', 92, 210, [ 'hien-dai' => 'mb 360 video tho go', 'tan-co-dien' => 'mb tho go' ] ),
			self::unit( 'Căn 3PN góc 90 m²', '2pn', 135, 320, [ 'tan-co-dien' => 'mb 3d tho go' ] ),
		];
	}

	/** @return list<string> Mọi ảnh phải tải vào Thư viện Media (tên file kèm đuôi). */
	public static function images(): array {
		$files = array_merge(
			...array_map( [ self::class, 'style_images' ], array_keys( self::STYLES ) ),
			...[ array_map( static fn ( string $name ): string => $name . '.jpg', array_values( self::PANORAMAS ) ) ],
			...[ array_map( static fn ( int $i ): string => 'toa-' . $i . '.jpg', range( 1, 10 ) ) ]
		);

		foreach ( [ '1pn', '2pn' ] as $plan ) {
			$files[] = 'hien-trang-' . $plan . '.png';
			foreach ( array_keys( self::STYLES ) as $style ) {
				$files[] = self::plan_image( $plan, $style );
			}
		}

		return $files;
	}

	/**
	 * @param list<string> $rooms
	 * @return list<string>
	 */
	private static function style_images( string $style, array $rooms = self::ROOMS ): array {
		return array_map( static fn ( string $room ): string => self::STYLE_FILES[ $style ] . '-' . $room . '.jpg', $rooms );
	}

	private static function plan_image( string $plan, string $style ): string {
		return 'mat-bang-' . $plan . ( 'hien-dai' === $style ? '' : '-' . self::STYLE_FILES[ $style ] ) . '.png';
	}

	/**
	 * @param int                   $rough  Giá phần thô của phong cách Hiện đại, triệu đồng.
	 * @param int                   $wood   Giá đồ gỗ của phong cách Hiện đại, triệu đồng.
	 * @param array<string, string> $styles
	 * @return array{name: string, before: string, variants: array<string, array<string, mixed>>}
	 */
	private static function unit( string $name, string $plan, int $rough, int $wood, array $styles ): array {
		$variants = [];

		foreach ( $styles as $style => $parts ) {
			$has   = array_flip( explode( ' ', $parts ) );
			$price = static fn ( int $millions ): int => (int) round( $millions * self::PRICE[ $style ] / 100 ) * 1000000;

			$variants[ $style ] = [
				'images'     => self::style_images( $style ),
				'plan'       => isset( $has['mb'] ) ? self::plan_image( $plan, $style ) : '',
				'renders'    => isset( $has['3d'] ) ? self::style_images( $style, self::RENDERS ) : [],
				'panoramas'  => isset( $has['360'] ) ? array_map( static fn ( string $file ): string => $file . '.jpg', self::PANORAMAS ) : [],
				// Video thử của YouTube, chỉ để xem cách phát.
				'videos'     => isset( $has['video'] ) ? [ 'Video mẫu' => 'https://www.youtube.com/watch?v=M7lc1UVf-VE' ] : [],
				'rough'      => isset( $has['tho'] ) ? $price( $rough ) : 0,
				'rough_text' => isset( $has['tho'] ) ? self::ROUGH_TEXT[ $style ] : '',
				'wood'       => isset( $has['go'] ) ? $price( $wood ) : 0,
				'wood_text'  => isset( $has['go'] ) ? self::WOOD_TEXT[ $style ] : '',
			];
		}

		return [ 'name' => $name, 'before' => 'hien-trang-' . $plan . '.png', 'variants' => $variants ];
	}
}
