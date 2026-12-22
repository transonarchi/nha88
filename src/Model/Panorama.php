<?php
declare(strict_types=1);

namespace Nha88\Model;

/** Ảnh 360° của một phòng. */
final class Panorama {

	public function __construct(
		public readonly string $name,
		public readonly int $image_id,
	) {}

	/** Ảnh gốc: bản WordPress tự thu nhỏ còn 2560px, xoay xem bị mờ. */
	public function url(): string {
		return (string) ( wp_get_original_image_url( $this->image_id ) ?: wp_get_attachment_url( $this->image_id ) );
	}
}
