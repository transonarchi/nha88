<?php
declare(strict_types=1);

namespace Nha88\Admin\Field;

/** Chọn một term của $args['taxonomy'] (vd. phong cách). Lưu ID term. */
final class TermSelect extends Select {

	/** @var array<int, string>|null */
	private ?array $choices = null;

	public function sanitize( mixed $raw ): mixed {
		$id = absint( $raw );

		return isset( $this->choices()[ $id ] ) ? $id : '';
	}

	protected function choices(): array {
		if ( null === $this->choices ) {
			$terms         = get_terms( [ 'taxonomy' => (string) ( $this->args['taxonomy'] ?? '' ), 'hide_empty' => false, 'fields' => 'id=>name' ] );
			$this->choices = is_array( $terms ) ? $terms : [];
		}

		return $this->choices;
	}
}
