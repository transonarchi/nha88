<?php
declare(strict_types=1);

namespace Nha88\Model;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design as DesignType;

/** Loại căn hộ: bọc WP_Post, đọc meta một lần, trả giá trị đã có kiểu. */
final class Design {

	/** @var array<string, mixed> */
	private array $meta;

	/** @var list<Variant>|null */
	private ?array $variants = null;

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

	/** @return list<Variant> Phương án theo phong cách, xếp theo tên tăng dần (số đứng đầu tên tính theo giá trị: 2 trước 10). */
	public function variants(): array {
		if ( null === $this->variants ) {
			$rows           = $this->meta[ Meta::PHUONG_AN ] ?? [];
			$rows           = is_array( $rows ) ? array_filter( $rows, 'is_array' ) : [];
			$this->variants = array_values( array_filter( array_map( [ Variant::class, 'from_row' ], $rows ) ) );

			usort( $this->variants, static fn ( Variant $a, Variant $b ): int => strnatcasecmp( remove_accents( $a->name ), remove_accents( $b->name ) ) );
		}

		return $this->variants;
	}

	/** Phương án theo ID phong cách; null nếu loại căn không có phong cách này. */
	public function variant( int $style_id ): ?Variant {
		foreach ( $this->variants() as $variant ) {
			if ( $variant->style_id === $style_id ) {
				return $variant;
			}
		}

		return null;
	}

	/** Mặt bằng hiện trạng, dùng chung cho mọi phong cách. */
	public function current_plan_id(): int {
		return $this->number( Meta::HIEN_TRANG );
	}

	/** Ảnh đại diện trong danh sách quản trị: ảnh đầu tiên tìm được. */
	public function cover_id(): int {
		return $this->image_ids()[0] ?? 0;
	}

	/** @return list<int> Mọi ảnh của loại căn, để nạp cache một lần. */
	public function image_ids(): array {
		$ids = array_merge( [], ...array_map( static fn ( Variant $variant ): array => $variant->all_image_ids(), $this->variants() ) );

		$ids[] = $this->current_plan_id();

		return array_values( array_unique( array_filter( $ids ) ) );
	}

	private function number( string $key ): int {
		$value = $this->meta[ $key ] ?? 0;

		return is_scalar( $value ) ? absint( $value ) : 0;
	}
}
