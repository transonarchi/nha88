<?php
declare(strict_types=1);

namespace Nha88\Model;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Project as ProjectType;

/** Dự án chung cư: bọc WP_Post, trả giá trị đã có kiểu. */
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
		return get_the_title( $this->post );
	}

	public function slug(): string {
		return $this->post->post_name;
	}

	public function url( string $tower = '' ): string {
		$url = (string) get_permalink( $this->post );

		return '' === $tower ? $url : add_query_arg( 'toa', rawurlencode( $tower ), $url );
	}

	public function subzone(): string {
		return $this->meta( Meta::PHAN_KHU );
	}

	public function address(): string {
		return $this->meta( Meta::DIA_CHI );
	}

	public function region(): string {
		return $this->meta( Meta::KHU_VUC );
	}

	public function handover(): string {
		return $this->meta( Meta::BAN_GIAO );
	}

	public function featured(): bool {
		return (bool) get_post_meta( $this->post->ID, Meta::NOI_BAT, true );
	}

	public function image_id(): int {
		return (int) get_post_thumbnail_id( $this->post );
	}

	private function meta( string $key ): string {
		return (string) get_post_meta( $this->post->ID, $key, true );
	}
}
