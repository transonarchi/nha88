<?php
declare(strict_types=1);

namespace Nha88\Model;

/** Một phần dự toán: số tiền (0 = chưa nhập) và các dòng mô tả. */
final class Estimate {

	/** @param list<string> $lines */
	public function __construct(
		public readonly int $price,
		public readonly array $lines,
	) {}
}
