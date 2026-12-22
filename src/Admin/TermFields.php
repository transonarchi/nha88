<?php
declare(strict_types=1);

namespace Nha88\Admin;

use Nha88\Admin\Field\Field;
use Nha88\Admin\Field\Image;
use Nha88\Admin\Field\Number;
use Nha88\Content\Meta;
use Nha88\Content\Taxonomy\Style;
use Nha88\Content\Taxonomy\UnitType;

/** Trường thêm cho term: ảnh phong cách, thứ tự loại căn. */
final class TermFields extends AdminService {

	private const INPUT = 'nha88_term';

	public function register(): void {
		foreach ( array_keys( $this->map() ) as $taxonomy ) {
			add_action( $taxonomy . '_add_form_fields', fn () => $this->render_add( $taxonomy ) );
			add_action( $taxonomy . '_edit_form_fields', fn ( \WP_Term $term ) => $this->render_edit( $term ) );
			add_action( 'created_' . $taxonomy, [ $this, 'save' ] );
			add_action( 'edited_' . $taxonomy, [ $this, 'save' ] );
		}
	}

	/** @return array<string, list<Field>> */
	private function map(): array {
		return [
			Style::TAXONOMY    => [ new Image( Meta::ANH, 'Ảnh đại diện', [ 'desc' => 'Hiện ở khối "Chọn theo phong cách" trang chủ (ảnh dọc 3:4 đẹp nhất).' ] ) ],
			UnitType::TAXONOMY => [ new Number( Meta::THU_TU, 'Thứ tự', [ 'desc' => 'Số nhỏ đứng trước (Studio 0, 1PN 1…).' ] ) ],
		];
	}

	private function render_add( string $taxonomy ): void {
		wp_nonce_field( 'nha88_term', 'nha88_term_nonce' );
		foreach ( $this->map()[ $taxonomy ] as $field ) {
			echo '<div class="form-field">';
			$field->row( self::INPUT . '[' . $field->key . ']', $field->default() );
			echo '</div>';
		}
	}

	private function render_edit( \WP_Term $term ): void {
		wp_nonce_field( 'nha88_term', 'nha88_term_nonce' );
		foreach ( $this->map()[ $term->taxonomy ] as $field ) {
			echo '<tr class="form-field"><td colspan="2">';
			$field->row( self::INPUT . '[' . $field->key . ']', get_term_meta( $term->term_id, $field->key, true ) );
			echo '</td></tr>';
		}
	}

	public function save( int $term_id ): void {
		$nonce = isset( $_POST['nha88_term_nonce'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['nha88_term_nonce'] ) ) : '';
		$term  = get_term( $term_id );

		if ( ! wp_verify_nonce( $nonce, 'nha88_term' ) || ! $term instanceof \WP_Term || ! current_user_can( 'edit_term', $term_id ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- từng field tự sanitize.
		$input = isset( $_POST[ self::INPUT ] ) && is_array( $_POST[ self::INPUT ] ) ? wp_unslash( $_POST[ self::INPUT ] ) : [];

		foreach ( $this->map()[ $term->taxonomy ] ?? [] as $field ) {
			$value = $field->sanitize( $input[ $field->key ] ?? null );

			if ( $field->is_empty( $value ) ) {
				delete_term_meta( $term_id, $field->key );
			} else {
				update_term_meta( $term_id, $field->key, wp_slash( $value ) );
			}
		}
	}
}
