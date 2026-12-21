<?php
declare(strict_types=1);

namespace Nha88\Admin;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design as DesignType;
use Nha88\Content\PostType\Project as ProjectType;
use Nha88\Model\Design;
use Nha88\Model\Project;
use Nha88\Repository\DesignIndex;

/** Cột trong danh sách quản trị + lọc thiết kế theo dự án. */
final class Columns extends AdminService {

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
		return $this->insert_after(
			[ 'nha88_thumb' => 'Ảnh' ] + $columns,
			'title',
			[ 'nha88_project' => 'Dự án', 'nha88_tower' => 'Tòa', 'nha88_area' => 'Diện tích', 'nha88_kind' => 'Loại ảnh' ]
		);
	}

	public function design_cell( string $column, int $post_id ): void {
		$design = Design::from( $post_id );

		if ( ! $design ) {
			return;
		}

		match ( $column ) {
			'nha88_thumb'   => print( wp_get_attachment_image( $design->cover_id(), [ 60, 45 ] ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'nha88_project' => print( $design->project() ? '<a href="' . esc_url( add_query_arg( [ 'post_type' => DesignType::TYPE, 'nha88_du_an' => $design->project_id() ], admin_url( 'edit.php' ) ) ) . '">' . esc_html( $design->project()->name() ) . '</a>' : '<span style="color:#b32d2e">Chưa chọn</span>' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'nha88_tower'   => print( esc_html( $design->tower_label() ) ),
			'nha88_area'    => print( esc_html( $design->area_label() ) ),
			'nha88_kind'    => print( esc_html( $design->is_real() ? 'Thực tế' : '3D' ) ),
			default         => null,
		};
	}

	/** @param array<string, string> $columns */
	public function project_columns( array $columns ): array {
		return $this->insert_after( [ 'nha88_thumb' => 'Ảnh' ] + $columns, 'title', [ 'nha88_region' => 'Khu vực', 'nha88_designs' => 'Thiết kế', 'nha88_featured' => 'Nổi bật' ] );
	}

	public function project_cell( string $column, int $post_id ): void {
		$project = Project::from( $post_id );

		if ( ! $project ) {
			return;
		}

		match ( $column ) {
			'nha88_thumb'    => print( wp_get_attachment_image( $project->image_id(), [ 60, 45 ] ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'nha88_region'   => print( esc_html( $project->region() ) ),
			'nha88_designs'  => printf( '<a href="%s">%d thiết kế · %d tòa</a>', esc_url( add_query_arg( [ 'post_type' => DesignType::TYPE, 'nha88_du_an' => $post_id ], admin_url( 'edit.php' ) ) ), DesignIndex::design_count( $post_id ), DesignIndex::tower_count( $post_id ) ),
			'nha88_featured' => print( $project->featured() ? '★' : '' ),
			default          => null,
		};
	}

	public function project_filter( string $post_type ): void {
		if ( DesignType::TYPE !== $post_type ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$current = isset( $_GET['nha88_du_an'] ) ? absint( $_GET['nha88_du_an'] ) : 0;
		echo '<select name="nha88_du_an"><option value="">Tất cả dự án</option>';
		foreach ( get_posts( [ 'post_type' => ProjectType::TYPE, 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC' ] ) as $project ) {
			printf( '<option value="%d"%s>%s</option>', (int) $project->ID, selected( $current, $project->ID, false ), esc_html( get_the_title( $project ) ) );
		}
		echo '</select>';
	}

	public function apply_project_filter( \WP_Query $query ): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$project = isset( $_GET['nha88_du_an'] ) ? absint( $_GET['nha88_du_an'] ) : 0;

		if ( ! $project || ! $query->is_main_query() || DesignType::TYPE !== $query->get( 'post_type' ) ) {
			return;
		}

		$query->set( 'meta_query', [ [ 'key' => Meta::DU_AN, 'value' => $project, 'type' => 'NUMERIC' ] ] );
	}

	/**
	 * @param array<string, string> $columns
	 * @param array<string, string> $new
	 */
	private function insert_after( array $columns, string $after, array $new ): array {
		$result = [];
		foreach ( $columns as $key => $label ) {
			$result[ $key ] = $label;
			if ( $key === $after ) {
				$result += $new;
			}
		}

		return $result;
	}
}
