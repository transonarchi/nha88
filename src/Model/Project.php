<?php
declare(strict_types=1);

namespace Nha88\Model;

use Nha88\Content\PostType\Project as ProjectType;

/** Dự án (một tòa): bọc WP_Post, trả giá trị đã có kiểu. */
final class Project {

	private function __construct( public readonly \WP_Post $post ) {}

	public static function from( \WP_Post|int|null $post ): ?self {
		$post = get_post( $post );

		return $post instanceof \WP_Post && ProjectType::TYPE === $post->post_type ? new self( $post ) : null;
	}

	public function id(): int {
		return $this->post->ID;
	}

	public function name(): string {
		// Bỏ mã HTML (&#8211;…) do WordPress tự đổi, nơi in ra sẽ esc_html lại.
		return html_entity_decode( get_the_title( $this->post ), ENT_QUOTES, 'UTF-8' );
	}

	public function url(): string {
		return (string) get_permalink( $this->post );
	}

	public function image_id(): int {
		return (int) get_post_thumbnail_id( $this->post );
	}
}
