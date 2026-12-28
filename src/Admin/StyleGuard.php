<?php
declare(strict_types=1);

namespace Nha88\Admin;

use Nha88\Content\Taxonomy\Style;

/** Không cho xoá phong cách đang có loại căn hộ dùng: xoá là 3D, mặt bằng, dự toán của phong cách đó biến mất khỏi web. */
final class StyleGuard extends AdminService {

	private const MESSAGE = 'Phong cách đang có loại căn hộ dùng (cột Lượng lớn hơn 0) thì không xoá được. Muốn xoá thì bỏ phong cách đó ở các loại căn hộ trước.';

	public function register(): void {
		add_filter( 'map_meta_cap', [ $this, 'deny_delete' ], 10, 4 );
		add_action( 'pre_delete_term', [ $this, 'stop_delete' ], 10, 2 );
		add_action( 'after-' . Style::TAXONOMY . '-table', [ $this, 'note' ] );
	}

	/**
	 * Ẩn nút Xoá của phong cách đang dùng.
	 *
	 * @param list<string>     $caps
	 * @param array<int, mixed> $args
	 */
	public function deny_delete( array $caps, string $cap, int $user_id, array $args ): array {
		if ( 'delete_term' === $cap && isset( $args[0] ) && self::is_locked( (int) $args[0] ) ) {
			$caps[] = 'do_not_allow';
		}

		return $caps;
	}

	/** Xoá hàng loạt không hỏi quyền từng mục nên phải chặn thêm ở đây. */
	public function stop_delete( int $term_id, string $taxonomy ): void {
		if ( Style::TAXONOMY === $taxonomy && Style::is_used( $term_id ) ) {
			wp_die( esc_html( self::MESSAGE ), 'Không xoá được phong cách', [ 'response' => 403, 'back_link' => true ] );
		}
	}

	public function note(): void {
		printf( '<p class="description">%s</p>', esc_html( self::MESSAGE ) );
	}

	private static function is_locked( int $term_id ): bool {
		$term = get_term( $term_id );

		return $term instanceof \WP_Term && Style::TAXONOMY === $term->taxonomy && Style::is_used( $term_id );
	}
}
