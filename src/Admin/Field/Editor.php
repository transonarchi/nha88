<?php
declare(strict_types=1);

namespace Nha88\Admin\Field;

/**
 * Ô soạn thảo gọn (TinyMCE bản teeny): đậm, nghiêng, danh sách, căn lề, link. Không chèn ảnh.
 * Không dùng trong Repeater: TinyMCE không tự chạy ở dòng thêm bằng JS.
 */
final class Editor extends Field {

	public function input( string $name, mixed $value, string $id ): void {
		wp_editor(
			is_scalar( $value ) ? (string) $value : '',
			$id,
			[
				'textarea_name' => $name,
				'editor_height' => 180, // tính theo số dòng thì ô bị thấp khi tab đang ẩn
				'teeny'         => true,
				'media_buttons' => false,
			]
		);
	}

	public function sanitize( mixed $raw ): mixed {
		return is_scalar( $raw ) ? trim( wp_kses_post( (string) $raw ) ) : '';
	}
}
