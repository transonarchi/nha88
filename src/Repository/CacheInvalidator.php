<?php
declare(strict_types=1);

namespace Nha88\Repository;

use Nha88\Content\PostType\Design;
use Nha88\Contracts\Service;

/** Xoá cache chỉ mục thiết kế khi thiết kế thay đổi. */
final class CacheInvalidator implements Service {

	public function register(): void {
		add_action( 'save_post_' . Design::TYPE, [ DesignIndex::class, 'flush' ], 99 );
		add_action( 'transition_post_status', [ $this, 'on_status_change' ], 10, 3 );
		add_action( 'deleted_post', [ $this, 'on_delete' ], 10, 2 );
	}

	public function on_status_change( string $new, string $old, \WP_Post $post ): void {
		if ( Design::TYPE === $post->post_type && $new !== $old ) {
			DesignIndex::flush();
		}
	}

	public function on_delete( int $post_id, ?\WP_Post $post = null ): void {
		if ( $post && Design::TYPE === $post->post_type ) {
			DesignIndex::flush();
		}
	}
}
