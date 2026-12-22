<?php
declare(strict_types=1);

namespace Nha88\Model;

/** Bộ ảnh của một phong cách trong loại căn hộ. */
final class StyleImages {

	/** @param list<int> $image_ids */
	public function __construct(
		public readonly string $name,
		public readonly string $slug,
		public readonly array $image_ids,
	) {}
}
