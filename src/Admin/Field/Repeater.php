<?php
declare(strict_types=1);

namespace Nha88\Admin\Field;

/**
 * Danh sách lặp (vd. ảnh theo phong cách, video). Mỗi dòng gồm các field con.
 * $args: fields (list<Field>), add_text (chữ nút thêm), title_field (khoá field con dùng làm tiêu đề dòng).
 * Lưu mảng [ [khoá con => giá trị], ... ], bỏ dòng trống.
 */
final class Repeater extends Field {

	public function input( string $name, mixed $value, string $id ): void {
		$rows = is_array( $value ) ? array_values( array_filter( $value, 'is_array' ) ) : [];
		?>
		<div class="nha88-repeater" data-nha88-repeater data-next="<?php echo esc_attr( (string) count( $rows ) ); ?>">
			<div class="nha88-repeater__rows">
				<?php foreach ( $rows as $i => $row ) : ?>
					<?php $this->row_html( $name . '[' . $i . ']', $row ); ?>
				<?php endforeach; ?>
			</div>
			<template><?php $this->row_html( $name . '[__i__]', [] ); ?></template>
			<button type="button" class="button" data-repeater-add><?php echo esc_html( (string) ( $this->args['add_text'] ?? 'Thêm dòng' ) ); ?></button>
		</div>
		<?php
	}

	/** @param array<string, mixed> $row */
	private function row_html( string $prefix, array $row ): void {
		$title_key = (string) ( $this->args['title_field'] ?? '' );
		$title     = '';

		foreach ( $this->fields() as $field ) {
			if ( $field->key === $title_key ) {
				$title = $field->label_of( $row[ $title_key ] ?? '' );
			}
		}
		?>
		<div class="nha88-repeater__row">
			<div class="nha88-repeater__head">
				<span class="nha88-repeater__title" data-title-field="<?php echo esc_attr( $title_key ); ?>"><?php echo esc_html( '' !== $title ? $title : 'Dòng mới' ); ?></span>
				<span class="nha88-repeater__tools">
					<button type="button" class="button-link" data-repeater-up aria-label="Lên">↑</button>
					<button type="button" class="button-link" data-repeater-down aria-label="Xuống">↓</button>
					<button type="button" class="button-link nha88-repeater__delete" data-repeater-remove>Xoá</button>
				</span>
			</div>
			<div class="nha88-repeater__body">
				<?php foreach ( $this->fields() as $field ) : ?>
					<?php $field->row( $prefix . '[' . $field->key . ']', $row[ $field->key ] ?? $field->default() ); ?>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}

	public function sanitize( mixed $raw ): mixed {
		$clean = [];

		foreach ( is_array( $raw ) ? $raw : [] as $index => $row ) {
			if ( '__i__' === (string) $index || ! is_array( $row ) ) {
				continue;
			}

			$item = [];
			foreach ( $this->fields() as $field ) {
				$item[ $field->key ] = $field->sanitize( $row[ $field->key ] ?? null );
			}

			if ( array_filter( $item, fn ( $value ): bool => ! $this->is_empty( $value ) ) ) {
				$clean[] = $item;
			}
		}

		return $clean;
	}

	public function default(): mixed {
		return [];
	}

	/** @return list<Field> */
	private function fields(): array {
		return array_values( array_filter( (array) ( $this->args['fields'] ?? [] ), static fn ( $f ): bool => $f instanceof Field ) );
	}
}
