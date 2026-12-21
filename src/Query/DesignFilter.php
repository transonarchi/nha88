<?php
declare(strict_types=1);

namespace Nha88\Query;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design;
use Nha88\Content\Taxonomy\Style;
use Nha88\Content\Taxonomy\UnitType;
use Nha88\Model\Project;
use Nha88\Repository\ProjectRepository;

/**
 * Bộ lọc thư viện thiết kế, đọc từ URL:
 *   ?du-an={slug}&toa={tòa}&phong-cach={slug}&loai-can={slug}&loai=mau|thuc-te&sap-xep=moi|dien-tich-tang|dien-tich-giam
 * Giá trị lạ bị bỏ qua. Trang /phong-cach/{slug}/ tự đặt sẵn phong cách.
 */
final class DesignFilter {

	public const SORTS = [
		'moi'            => 'Mới nhất',
		'dien-tich-tang' => 'Diện tích nhỏ → lớn',
		'dien-tich-giam' => 'Diện tích lớn → nhỏ',
	];

	private function __construct(
		public readonly ?Project $project,
		public readonly ?string $tower, // null: không lọc tòa; "": tòa trống
		public readonly string $style,
		public readonly string $unit,
		public readonly string $kind,
		public readonly string $sort,
	) {}

	/** @param array<string, mixed> $params thường là $_GET */
	public static function from_request( array $params, ?\WP_Term $style_term = null ): self {
		$get = static fn ( string $key ): string => isset( $params[ $key ] ) && is_string( $params[ $key ] ) ? sanitize_text_field( wp_unslash( $params[ $key ] ) ) : '';

		$project = '' !== $get( 'du-an' ) ? ( new ProjectRepository() )->find_by_slug( $get( 'du-an' ) ) : null;

		$tower = null;
		if ( $project && '' !== $get( 'toa' ) ) {
			$candidate = TowerSorter::from_param( $get( 'toa' ) );
			$tower     = in_array( $candidate, \Nha88\Repository\DesignIndex::towers( $project->id() ), true ) ? $candidate : null;
		}

		$style = $style_term ? $style_term->slug : sanitize_title( $get( 'phong-cach' ) );
		if ( '' !== $style && ! term_exists( $style, Style::TAXONOMY ) ) {
			$style = '';
		}

		$unit = sanitize_title( $get( 'loai-can' ) );
		if ( '' !== $unit && ! term_exists( $unit, UnitType::TAXONOMY ) ) {
			$unit = '';
		}

		$kind = in_array( $get( 'loai' ), [ Meta::LOAI_MAU, Meta::LOAI_THUC_TE ], true ) ? $get( 'loai' ) : '';
		$sort = isset( self::SORTS[ $get( 'sap-xep' ) ] ) ? $get( 'sap-xep' ) : 'moi';

		return new self( $project, $tower, $style, $unit, $kind, $sort );
	}

	/** Có lọc gì ngoài phong cách của trang phong cách không (để đặt noindex). */
	public function is_filtered( bool $ignore_style = false ): bool {
		return $this->project || ( ! $ignore_style && '' !== $this->style ) || '' !== $this->unit || '' !== $this->kind || 'moi' !== $this->sort;
	}

	public function is_real_works(): bool {
		return Meta::LOAI_THUC_TE === $this->kind;
	}

	/** Áp bộ lọc vào truy vấn chính. */
	public function apply( \WP_Query $query ): void {
		$meta = (array) $query->get( 'meta_query' );
		$tax  = (array) $query->get( 'tax_query' );

		if ( $this->project ) {
			$meta[] = [ 'key' => Meta::DU_AN, 'value' => $this->project->id(), 'type' => 'NUMERIC' ];
		}

		if ( null !== $this->tower ) {
			$meta[] = '' === $this->tower
				? [ 'relation' => 'OR', [ 'key' => Meta::TOA, 'compare' => 'NOT EXISTS' ], [ 'key' => Meta::TOA, 'value' => '' ] ]
				: [ 'key' => Meta::TOA, 'value' => $this->tower ];
		}

		if ( '' !== $this->kind ) {
			$meta[] = [ 'key' => Meta::LOAI, 'value' => $this->kind ];
		}

		if ( '' !== $this->style && ! $query->is_tax( Style::TAXONOMY ) ) {
			$tax[] = [ 'taxonomy' => Style::TAXONOMY, 'field' => 'slug', 'terms' => $this->style ];
		}

		if ( '' !== $this->unit ) {
			$tax[] = [ 'taxonomy' => UnitType::TAXONOMY, 'field' => 'slug', 'terms' => $this->unit ];
		}

		if ( 'moi' !== $this->sort ) {
			// Thiết kế chưa nhập diện tích vẫn hiện (xếp cuối) nhờ nhánh NOT EXISTS.
			$meta['area'] = [
				'relation' => 'OR',
				'area_value' => [ 'key' => Meta::DIEN_TICH, 'type' => 'DECIMAL(10,2)', 'compare' => 'EXISTS' ],
				[ 'key' => Meta::DIEN_TICH, 'compare' => 'NOT EXISTS' ],
			];
			$query->set( 'orderby', [ 'area_value' => 'dien-tich-tang' === $this->sort ? 'ASC' : 'DESC', 'date' => 'DESC' ] );
		}

		$query->set( 'meta_query', $meta );
		$query->set( 'tax_query', $tax );
	}

	/** @return array<string, string> Tham số URL hiện tại. */
	public function params(): array {
		return array_filter(
			[
				'du-an'      => $this->project?->slug() ?? '',
				'toa'        => null === $this->tower ? '' : TowerSorter::to_param( $this->tower ),
				'phong-cach' => $this->style,
				'loai-can'   => $this->unit,
				'loai'       => $this->kind,
				'sap-xep'    => 'moi' === $this->sort ? '' : $this->sort,
			],
			'strlen'
		);
	}

	/**
	 * Link thư viện với tham số đã đổi (chuỗi rỗng = bỏ tham số đó).
	 *
	 * @param array<string, string> $changes
	 */
	public function url( array $changes = [] ): string {
		$params = array_filter( array_merge( $this->params(), $changes ), 'strlen' );

		if ( array_key_exists( 'du-an', $changes ) ) {
			unset( $params['toa'] ); // đổi dự án thì bỏ tòa
			if ( isset( $changes['toa'] ) && '' !== $changes['toa'] ) {
				$params['toa'] = $changes['toa'];
			}
		}

		return add_query_arg( array_map( 'rawurlencode', $params ), (string) get_post_type_archive_link( Design::TYPE ) );
	}
}
