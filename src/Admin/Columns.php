<?php
declare(strict_types=1);

namespace Nha88\Admin;

use Nha88\Content\PostType\Design as DesignType;
use Nha88\Content\PostType\Project as ProjectType;
use Nha88\Model\Design;
use Nha88\Model\Project;
use Nha88\Repository\DesignRepository;

/** Cột trong danh sách quản trị + lọc loại căn hộ theo dự án. */
final class Columns extends AdminService {

	private const FILTER = 'nha88_du_an';

	public function register(): void {
		add_filter( 'manage_' . DesignType::TYPE . '_posts_columns', [ $this, 'design_columns' ] );
		add_action( 'manage_' . DesignType::TYPE . '_posts_custom_column', [ $this, 'design_cell' ], 10, 2 );
		add_filter( 'manage_' . ProjectType::TYPE . '_posts_columns', [ $this, 'project_columns' ] );
		add_action( 'manage_' . ProjectType::TYPE . '_posts_custom_column', [ $this, 'project_cell' ], 10, 2 );
		add_action( 'restrict_manage_posts', [ $this, 'project_filter' ] );
		add_action( 'pre_get_posts', [ $this, 'apply_project_filter' ] );
	}

	/** @param array<string, string> $columns */
	public function design_columns( array $columns ): array {
		return $this->insert_after_title( $columns, [ 'nha88_project' => 'Dự án' ] );
	}

	public function design_cell( string $column, int $post_id ): void {
		$design = Design::from( $post_id );

		if ( ! $design ) {
			return;
		}

		if ( 'nha88_thumb' === $column ) {
			echo wp_get_attachment_image( $design->cover_id(), [ 60, 45 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} elseif ( 'nha88_project' === $column ) {
			$project = $design->project();

			if ( $project ) {
				printf( '<a href="%s">%s</a>', esc_url( $this->list_url( $project->id() ) ), esc_html( $project->name() ) );
			} else {
				echo '<span style="color:#b32d2e">Chưa chọn</span>';
			}
		}
	}

	/** @param array<string, string> $columns */
	public function project_columns( array $columns ): array {
		return $this->insert_after_title( $columns, [ 'nha88_designs' => 'Loại căn hộ' ] );
	}

	public function project_cell( string $column, int $post_id ): void {
		if ( 'nha88_thumb' === $column ) {
			echo wp_get_attachment_image( Project::from( $post_id )?->image_id() ?? 0, [ 60, 45 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} elseif ( 'nha88_designs' === $column ) {
			printf(
				'<a href="%s">%d loại căn</a> · <a href="%s">Thêm</a>',
				esc_url( $this->list_url( $post_id ) ),
				( new DesignRepository() )->count_for_project( $post_id ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- %d.
				esc_url( add_query_arg( [ 'post_type' => DesignType::TYPE, self::FILTER => $post_id ], admin_url( 'post-new.php' ) ) )
			);
		}
	}

	public function project_filter( string $post_type ): void {
		if ( DesignType::TYPE !== $post_type ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$current = isset( $_GET[ self::FILTER ] ) ? absint( $_GET[ self::FILTER ] ) : 0;
		printf( '<select name="%s"><option value="">Tất cả dự án</option>', esc_attr( self::FILTER ) );
		foreach ( get_posts( [ 'post_type' => ProjectType::TYPE, 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC' ] ) as $project ) {
			printf( '<option value="%d"%s>%s</option>', (int) $project->ID, selected( $current, $project->ID, false ), esc_html( get_the_title( $project ) ) );
		}
		echo '</select>';
	}

	public function apply_project_filter( \WP_Query $query ): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$project = isset( $_GET[ self::FILTER ] ) ? absint( $_GET[ self::FILTER ] ) : 0;

		if ( $project && $query->is_main_query() && DesignType::TYPE === $query->get( 'post_type' ) ) {
			$query->set( 'meta_query', [ DesignRepository::project_clause( $project ) ] );
		}
	}

	private function list_url( int $project_id ): string {
		return add_query_arg( [ 'post_type' => DesignType::TYPE, self::FILTER => $project_id ], admin_url( 'edit.php' ) );
	}

	/**
	 * Thêm cột ảnh sau ô chọn và các cột mới ngay sau tiêu đề.
	 *
	 * @param array<string, string> $columns
	 * @param array<string, string> $new
	 */
	private function insert_after_title( array $columns, array $new ): array {
		$result = [];
		foreach ( $columns as $key => $label ) {
			if ( 'title' === $key ) {
				$result['nha88_thumb'] = 'Ảnh';
			}
			$result[ $key ] = $label;
			if ( 'title' === $key ) {
				$result += $new;
			}
		}

		return $result;
	}
}
