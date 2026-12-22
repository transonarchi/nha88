<?php
declare(strict_types=1);

namespace Nha88\Admin\Field;

/** Chọn một bài thuộc post type $args['post_type'] (vd. Dự án của một loại căn hộ). Lưu ID. */
final class PostSelect extends Select {

	/** @var array<int, string>|null */
	private ?array $choices = null;

	public function sanitize( mixed $raw ): mixed {
		$id = absint( $raw );

		return isset( $this->choices()[ $id ] ) ? $id : '';
	}

	protected function choices(): array {
		if ( null === $this->choices ) {
			$posts = get_posts(
				[
					'post_type'      => (string) ( $this->args['post_type'] ?? 'post' ),
					'post_status'    => [ 'publish', 'draft', 'pending', 'private', 'future' ],
					'posts_per_page' => -1,
					'orderby'        => 'title',
					'order'          => 'ASC',
				]
			);

			$this->choices = [];
			foreach ( $posts as $post ) {
				$this->choices[ $post->ID ] = get_the_title( $post ) . ( 'publish' === $post->post_status ? '' : ' (' . $post->post_status . ')' );
			}
		}

		return $this->choices;
	}
}
