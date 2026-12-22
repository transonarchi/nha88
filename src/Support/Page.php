<?php
declare(strict_types=1);

namespace Nha88\Support;

/**
 * Một trang kết quả của danh sách có phân trang.
 *
 * @template T
 */
final class Page {

	/** @param list<T> $items */
	public function __construct(
		public readonly array $items,
		public readonly int $found,   // tổng số mục, mọi trang
		public readonly int $current,
		public readonly int $total,   // tổng số trang, ít nhất 1
	) {}
}
