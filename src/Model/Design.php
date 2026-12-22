<?php
declare(strict_types=1);

namespace Nha88\Model;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design as DesignType;
use Nha88\Content\Taxonomy\Style;
use Nha88\Support\Youtube;

/** Loại căn hộ: bọc WP_Post, đọc meta một lần, trả giá trị đã có kiểu. */
final class Design {

	/** @var array<string, mixed> */
	private array $meta;

	private function __construct( public readonly \WP_Post $post ) {
		$all        = get_post_meta( $post->ID );
		$this->meta = is_array( $all ) ? array_map( static fn ( $values ) => maybe_unserialize( $values[0] ?? '' ), $all ) : [];
	}

	public static function from( \WP_Post|int|null $post ): ?self {
		$post = get_post( $post );

		return $post instanceof \WP_Post && DesignType::TYPE === $post->post_type ? new self( $post ) : null;
	}

	public function id(): int {
		return $this->post->ID;
	}

	public function title(): string {
		return html_entity_decode( get_the_title( $this->post ), ENT_QUOTES, 'UTF-8' );
	}

	public function project_id(): int {
		return $this->number( Meta::DU_AN );
	}

	public function project(): ?Project {
		return $this->project_id() ? Project::from( $this->project_id() ) : null;
	}

	/** @return list<StyleImages> Các phong cách có ít nhất một ảnh, theo thứ tự đã nhập. */
	public function styles(): array {
		$styles = [];

		foreach ( $this->rows( Meta::PHONG_CACH_ANH ) as $row ) {
			$term = get_term( absint( $row['phong_cach'] ?? 0 ), Style::TAXONOMY );
			$ids  = self::ids( $row['anh'] ?? [] );

			if ( $term instanceof \WP_Term && $ids ) {
				$styles[] = new StyleImages( $term->name, $term->slug, $ids );
			}
		}

		return $styles;
	}

	/** Mặt bằng hiện trạng. */
	public function current_plan_id(): int {
		return $this->number( Meta::HIEN_TRANG );
	}

	/** Mặt bằng thiết kế. */
	public function floor_plan_id(): int {
		return $this->number( Meta::MAT_BANG );
	}

	/** @return list<int> */
	public function render_ids(): array {
		return self::ids( $this->meta[ Meta::ANH_3D ] ?? [] );
	}

	/** @return list<Panorama> */
	public function panoramas(): array {
		$list = [];

		foreach ( $this->rows( Meta::ANH_360 ) as $row ) {
			$image = absint( $row['anh'] ?? 0 );

			if ( $image ) {
				$list[] = new Panorama( (string) ( $row['ten'] ?? '' ) ?: 'Phòng ' . ( count( $list ) + 1 ), $image );
			}
		}

		return $list;
	}

	/** @return list<Video> */
	public function videos(): array {
		$list = [];

		foreach ( $this->rows( Meta::VIDEOS ) as $row ) {
			$id = Youtube::id( (string) ( $row['url'] ?? '' ) );

			if ( '' !== $id ) {
				$list[] = new Video( (string) ( $row['ten'] ?? '' ), $id );
			}
		}

		return $list;
	}

	/** Dự toán phần thô; null nếu chưa nhập gì. */
	public function rough_estimate(): ?Estimate {
		return $this->estimate( Meta::THO_GIA, Meta::THO_MO_TA );
	}

	/** Dự toán đồ gỗ; null nếu chưa nhập gì. */
	public function wood_estimate(): ?Estimate {
		return $this->estimate( Meta::GO_GIA, Meta::GO_MO_TA );
	}

	/** Ảnh đại diện trong danh sách quản trị: ảnh đầu tiên tìm được. */
	public function cover_id(): int {
		return $this->image_ids()[0] ?? 0;
	}

	/** @return list<int> Mọi ảnh của loại căn, để nạp cache một lần. */
	public function image_ids(): array {
		$ids = array_merge(
			[],
			...array_map( static fn ( StyleImages $style ): array => $style->image_ids, $this->styles() ),
			...[ $this->render_ids(), [ $this->floor_plan_id(), $this->current_plan_id() ] ],
			...[ array_map( static fn ( Panorama $pano ): int => $pano->image_id, $this->panoramas() ) ]
		);

		return array_values( array_unique( array_filter( $ids ) ) );
	}

	private function estimate( string $price_key, string $text_key ): ?Estimate {
		$text  = $this->meta[ $text_key ] ?? '';
		$price = $this->number( $price_key );
		$lines = array_values( array_filter( array_map( 'trim', explode( "\n", is_scalar( $text ) ? (string) $text : '' ) ), 'strlen' ) );

		return $price || $lines ? new Estimate( $price, $lines ) : null;
	}

	private function number( string $key ): int {
		$value = $this->meta[ $key ] ?? 0;

		return is_scalar( $value ) ? absint( $value ) : 0;
	}

	/** @return list<array<string, mixed>> */
	private function rows( string $key ): array {
		$value = $this->meta[ $key ] ?? [];

		return is_array( $value ) ? array_values( array_filter( $value, 'is_array' ) ) : [];
	}

	/** @return list<int> */
	private static function ids( mixed $value ): array {
		return array_values( array_filter( array_map( 'absint', (array) $value ) ) );
	}
}
