<?php
declare(strict_types=1);

namespace Nha88\Model;

/** Một phòng trong thiết kế: tên, mô tả, danh sách ID ảnh. */
final class Room {

	/** @param list<int> $image_ids */
	public function __construct(
		public readonly string $name,
		public readonly string $description,
		public readonly array $image_ids,
	) {}

	/** @param array<string, mixed> $row */
	public static function from_array( array $row ): self {
		$ids = array_values( array_filter( array_map( 'absint', (array) ( $row['anh'] ?? [] ) ) ) );

		return new self( (string) ( $row['ten'] ?? '' ), (string) ( $row['mo_ta'] ?? '' ), $ids );
	}
}
