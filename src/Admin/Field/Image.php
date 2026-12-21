<?php
declare(strict_types=1);

namespace Nha88\Admin\Field;

/** Chọn một ảnh từ Thư viện Media (wp.media). Lưu ID ảnh. */
final class Image extends Field {

	public function input( string $name, mixed $value, string $id ): void {
		$value = absint( $value );
		?>
		<div class="nha88-media" data-nha88-media="single">
			<input type="hidden" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ? (string) $value : '' ); ?>">
			<div class="nha88-media__preview"><?php echo $value ? wp_get_attachment_image( $value, 'thumbnail' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<button type="button" class="button" data-media-pick>Chọn ảnh</button>
			<button type="button" class="button-link nha88-media__remove" data-media-clear<?php echo $value ? '' : ' hidden'; ?>>Xoá</button>
		</div>
		<?php
	}

	public function sanitize( mixed $raw ): mixed {
		$id = absint( $raw );

		return $id && wp_attachment_is_image( $id ) ? $id : '';
	}
}
