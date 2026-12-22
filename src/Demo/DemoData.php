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

	private const RENDERS = [ 'hd-khach-1', 'tcd-khach-1', 'jp-khach-2', 'hd-ngu-2', 'tcd-ngu-1', 'jp-bep-1', 'hd-bep-2', 'tcd-bep-2', 'jp-ngu-1', 'tcd-khach-3', 'hd-khach-4', 'jp-ngu-3' ];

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

	/** @return list<array<string, mixed>> */
	public static function units(): array {
		return [
			self::unit( 'Căn 2PN 63 m²', [ 'hien-dai', 'tan-co-dien', 'japandi' ], '2pn', 12, 3, true, 85000000, 195000000 ),
			self::unit( 'Căn 1PN 47 m²', [ 'hien-dai', 'japandi' ], '1pn', 6, 2, false, 58000000, 132000000 ),
			self::unit( 'Căn 3PN 82 m²', [ 'tan-co-dien', 'hien-dai' ], '2pn', 12, 0, true, 120000000, 285000000 ),
			self::unit( 'Căn studio 31 m²', [ 'japandi' ], '1pn', 0, 0, false, 0, 88000000 ),
			self::unit( 'Căn 2PN 59 m²', [ 'hien-dai', 'japandi' ], '2pn', 12, 0, false, 79000000, 182000000 ),
			self::unit( 'Căn 2PN góc 68 m²', [ 'hien-dai', 'tan-co-dien' ], '2pn', 0, 3, true, 92000000, 210000000 ),
			self::unit( 'Căn 3PN góc 90 m²', [ 'tan-co-dien' ], '2pn', 12, 0, false, 135000000, 320000000 ),
		];
	}

	/** @return list<string> Mọi ảnh phải tải vào Thư viện Media (tên file kèm đuôi). */
	public static function images(): array {
		$files = array_merge(
			...array_map( [ self::class, 'style_images' ], array_keys( self::STYLES ) ),
			...[ array_map( static fn ( string $name ): string => $name . '.jpg', array_values( self::PANORAMAS ) ) ],
			...[ array_map( static fn ( int $i ): string => 'toa-' . $i . '.jpg', range( 1, 10 ) ) ]
		);

		return array_merge( $files, [ 'hien-trang-1pn.png', 'hien-trang-2pn.png', 'mat-bang-1pn.png', 'mat-bang-2pn.png' ] );
	}

	/** @return list<string> */
	private static function style_images( string $style ): array {
		return array_map( static fn ( string $room ): string => self::STYLE_FILES[ $style ] . '-' . $room . '.jpg', self::ROOMS );
	}

	/**
	 * @param list<string> $styles
	 * @return array<string, mixed>
	 */
	private static function unit( string $name, array $styles, string $plan, int $renders, int $panoramas, bool $video, int $rough, int $wood ): array {
		return [
			'name'       => $name,
			'styles'     => array_combine( $styles, array_map( [ self::class, 'style_images' ], $styles ) ),
			'before'     => 'hien-trang-' . $plan . '.png',
			'after'      => 'mat-bang-' . $plan . '.png',
			'renders'    => array_map( static fn ( string $file ): string => $file . '.jpg', array_slice( self::RENDERS, 0, $renders ) ),
			'panoramas'  => array_map( static fn ( string $file ): string => $file . '.jpg', array_slice( self::PANORAMAS, 0, $panoramas, true ) ),
			// Video thử của YouTube, chỉ để xem cách phát.
			'videos'     => $video ? [ 'Video mẫu' => 'https://www.youtube.com/watch?v=M7lc1UVf-VE' ] : [],
			'rough'      => $rough,
			'rough_text' => $rough ? "Cải tạo tường ngăn, trát và sơn bả toàn bộ\nTrần thạch cao giật cấp, đèn hắt\nSàn gỗ công nghiệp các phòng\nĐiện nước, ổ cắm theo bản vẽ thiết kế" : '',
			'wood'       => $wood,
			'wood_text'  => "Tủ bếp trên và dưới, đảo bếp\nKệ tivi, vách trang trí phòng khách\nGiường, tab đầu giường, tủ áo kịch trần\nTủ giày và tủ lavabo",
		];
	}
}
