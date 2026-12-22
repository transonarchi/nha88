<?php
declare(strict_types=1);

namespace Nha88\Model;

use Nha88\Support\Youtube;

/** Video YouTube của loại căn hộ. */
final class Video {

	public function __construct(
		public readonly string $name,
		public readonly string $youtube_id,
	) {}

	public function url(): string {
		return Youtube::watch_url( $this->youtube_id );
	}

	public function thumbnail_url(): string {
		return Youtube::thumbnail_url( $this->youtube_id );
	}
}
