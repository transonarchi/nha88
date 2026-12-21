<?php
declare(strict_types=1);

namespace Nha88\Admin\Field;

/** Chọn nhiều ảnh (wp.media), kéo để đổi thứ tự. Lưu mảng ID ảnh. */
final class Gallery extends Field {

	public function input( string $name, mixed $value, string $id ): void {
		$ids = $this->ids( $value );
		?>
		<div class="nha88-media" data-nha88-media="multiple">
			<input type="hidden" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>">
			<ul class="nha88-gallery">
				<?php foreach ( $ids as $image_id ) : ?>
					<li data-id="<?php echo esc_attr( (string) $image_id ); ?>" draggable="true"><?php echo wp_get_attachment_image( $image_id, 'thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><button type="button" class="nha88-gallery__remove" aria-label="Bỏ ảnh">×</button></li>
				<?php endforeach; ?>
			</ul>
			<button type="button" class="button" data-media-pick>Thêm ảnh</button>
		</div>
		<?php
	}

	public function sanitize( mixed $raw ): mixed {
		return array_values( array_filter( $this->ids( $raw ), 'wp_attachment_is_image' ) );
	}

	public function default(): mixed {
		return [];
	}

	/** @return list<int> */
	private function ids( mixed $value ): array {
		$list = is_array( $value ) ? $value : explode( ',', is_scalar( $value ) ? (string) $value : '' );

		return array_values( array_unique( array_filter( array_map( 'absint', $list ) ) ) );
	}
}
