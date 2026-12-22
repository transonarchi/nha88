<?php
declare(strict_types=1);

namespace Nha88\Admin\MetaBox;

use Nha88\Admin\AdminService;
use Nha88\Admin\Field\Field;

/**
 * Meta box khai báo bằng danh sách Field. Lớp con chỉ cần id/title/post_type/fields.
 * Phần lưu (nonce, quyền, autosave, xoá khi rỗng) viết một lần ở đây.
 * Mỗi field lưu thành một meta riêng, khoá = Field::$key.
 */
abstract class MetaBox extends AdminService {

	private const INPUT = 'nha88_meta';

	abstract protected function id(): string;

	abstract protected function title(): string;

	abstract protected function post_type(): string;

	/** @return list<Field> */
	abstract protected function fields(): array;

	public function register(): void {
		add_action( 'add_meta_boxes_' . $this->post_type(), [ $this, 'add' ] );
		add_action( 'save_post_' . $this->post_type(), [ $this, 'save' ], 10, 2 );
	}

	public function add(): void {
		add_meta_box( $this->id(), $this->title(), [ $this, 'render' ], $this->post_type(), 'normal', 'high' );
	}

	public function render( \WP_Post $post ): void {
		wp_nonce_field( $this->id(), $this->id() . '_nonce' );

		echo '<div class="nha88-fields">';
		foreach ( $this->fields() as $field ) {
			$value = metadata_exists( 'post', $post->ID, $field->key ) ? get_post_meta( $post->ID, $field->key, true ) : $field->default();
			$field->row( self::INPUT . '[' . $field->key . ']', $value );
		}
		echo '</div>';
	}

	public function save( int $post_id, \WP_Post $post ): void {
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
			return;
		}

		$nonce = isset( $_POST[ $this->id() . '_nonce' ] ) ? sanitize_text_field( wp_unslash( (string) $_POST[ $this->id() . '_nonce' ] ) ) : '';

		// Quick Edit / REST không gửi nonce của meta box: không đụng vào meta.
		if ( ! wp_verify_nonce( $nonce, $this->id() ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- từng field tự sanitize.
		$input = isset( $_POST[ self::INPUT ] ) && is_array( $_POST[ self::INPUT ] ) ? wp_unslash( $_POST[ self::INPUT ] ) : [];

		foreach ( $this->fields() as $field ) {
			$value = $field->sanitize( $input[ $field->key ] ?? null );

			if ( $field->is_empty( $value ) ) {
				delete_post_meta( $post_id, $field->key );
			} else {
				update_post_meta( $post_id, $field->key, wp_slash( $value ) ); // update_post_meta tự bỏ một lớp "\\".
			}
		}

		$this->after_save( $post_id, $post );
	}

	protected function after_save( int $post_id, \WP_Post $post ): void {}
}
