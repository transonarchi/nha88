<?php
declare(strict_types=1);

namespace Nha88\Admin\Field;

/**
 * Một ô nhập trong meta box / trang cài đặt. Mỗi loại tự biết cách in (render) và làm sạch (sanitize).
 *
 * Tham số chung ($args): desc (chú thích), placeholder, default, required (chỉ để hiện dấu *),
 * sanitize (callable thay cho làm sạch mặc định), wide (chiếm cả hàng), half (ô nhiều dòng chỉ chiếm nửa hàng).
 */
abstract class Field {

	/** @param array<string, mixed> $args */
	public function __construct(
		public readonly string $key,
		public readonly string $label,
		protected array $args = [],
	) {}

	/** In phần ô nhập (không gồm nhãn). */
	abstract public function input( string $name, mixed $value, string $id ): void;

	public function sanitize( mixed $raw ): mixed {
		if ( isset( $this->args['sanitize'] ) && is_callable( $this->args['sanitize'] ) ) {
			return ( $this->args['sanitize'] )( $raw );
		}

		return is_scalar( $raw ) ? sanitize_text_field( (string) $raw ) : '';
	}

	public function default(): mixed {
		return $this->args['default'] ?? '';
	}

	/** Chữ đại diện cho giá trị, dùng làm tiêu đề dòng trong danh sách lặp. */
	public function label_of( mixed $value ): string {
		return is_scalar( $value ) ? (string) $value : '';
	}

	/** Giá trị coi là rỗng: không lưu meta. */
	public function is_empty( mixed $value ): bool {
		return '' === $value || null === $value || [] === $value;
	}

	/** In cả hàng: nhãn + ô nhập + chú thích. */
	public function row( string $name, mixed $value ): void {
		$id = 'nha88-' . sanitize_html_class( str_replace( [ '[', ']' ], '-', $name ) );
		printf( '<div class="nha88-field nha88-field--%s%s">', esc_attr( $this->type() ), ( empty( $this->args['wide'] ) ? '' : ' is-wide' ) . ( empty( $this->args['half'] ) ? '' : ' is-half' ) );
		printf( '<label class="nha88-field__label" for="%s">%s%s</label>', esc_attr( $id ), esc_html( $this->label ), empty( $this->args['required'] ) ? '' : ' <span class="required">*</span>' );
		echo '<div class="nha88-field__input">';
		$this->input( $name, $value, $id );
		if ( ! empty( $this->args['desc'] ) ) {
			printf( '<p class="description">%s</p>', esc_html( (string) $this->args['desc'] ) );
		}
		echo '</div></div>';
	}

	public function type(): string {
		return strtolower( ( new \ReflectionClass( $this ) )->getShortName() );
	}

	protected function placeholder(): string {
		return empty( $this->args['placeholder'] ) ? '' : ' placeholder="' . esc_attr( (string) $this->args['placeholder'] ) . '"';
	}
}
