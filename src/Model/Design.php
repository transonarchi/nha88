<?php
declare(strict_types=1);

namespace Nha88\Model;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design as DesignType;
use Nha88\Content\Taxonomy\Style;
use Nha88\Content\Taxonomy\UnitType;

/** Mẫu thiết kế: bọc WP_Post, đọc meta một lần, trả giá trị đã có kiểu. */
final class Design {

	public const OTHER_TOWER = 'Khác';

	/** @var array<string, mixed> */
	private array $meta;

	private ?Project $project = null;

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
		return get_the_title( $this->post );
	}

	public function url(): string {
		return (string) get_permalink( $this->post );
	}

	public function project_id(): int {
		return (int) $this->text( Meta::DU_AN );
	}

	public function project(): ?Project {
		if ( null === $this->project && $this->project_id() ) {
			$this->project = Project::from( $this->project_id() );
		}

		return $this->project;
	}

	/** Tên tòa như đã nhập; rỗng nếu chưa nhập. */
	public function tower(): string {
		return $this->text( Meta::TOA );
	}

	/** Tên tòa để hiển thị: rỗng thì là "Khác". */
	public function tower_label(): string {
		return '' !== $this->tower() ? $this->tower() : self::OTHER_TOWER;
	}

	public function unit_code(): string {
		return $this->text( Meta::MA_CAN );
	}

	public function area(): ?float {
		$area = $this->text( Meta::DIEN_TICH );

		return is_numeric( $area ) ? (float) $area : null;
	}

	public function area_label(): string {
		$area = $this->area();

		return null === $area ? '' : rtrim( rtrim( number_format( $area, 1, ',', '.' ), '0' ), ',' ) . ' m²';
	}

	public function budget(): string {
		return $this->text( Meta::NGAN_SACH );
	}

	public function kind(): string {
		return Meta::LOAI_THUC_TE === $this->text( Meta::LOAI ) ? Meta::LOAI_THUC_TE : Meta::LOAI_MAU;
	}

	public function is_real(): bool {
		return Meta::LOAI_THUC_TE === $this->kind();
	}

	public function kind_label(): string {
		return $this->is_real() ? 'Ảnh thực tế sau thi công' : 'Phối cảnh 3D';
	}

	public function floor_plan_id(): int {
		return (int) $this->text( Meta::MAT_BANG );
	}

	public function video_url(): string {
		return $this->text( Meta::VIDEO );
	}

	/** @return list<Room> Các phòng có ít nhất một ảnh. */
	public function rooms(): array {
		$rows  = $this->meta[ Meta::CAC_PHONG ] ?? [];
		$rooms = array_map( [ Room::class, 'from_array' ], is_array( $rows ) ? array_filter( $rows, 'is_array' ) : [] );

		return array_values( array_filter( $rooms, static fn ( Room $room ): bool => [] !== $room->image_ids ) );
	}

	/** @return list<int> Toàn bộ ảnh, theo thứ tự phòng. */
	public function all_image_ids(): array {
		return array_merge( [], ...array_map( static fn ( Room $room ): array => $room->image_ids, $this->rooms() ) );
	}

	/** Ảnh bìa: ảnh đại diện, nếu chưa có thì ảnh đầu tiên của phòng đầu tiên. */
	public function cover_id(): int {
		$thumb = (int) get_post_thumbnail_id( $this->post );

		return $thumb ?: ( $this->all_image_ids()[0] ?? 0 );
	}

	public function style(): ?\WP_Term {
		return $this->first_term( Style::TAXONOMY );
	}

	public function unit_type(): ?\WP_Term {
		return $this->first_term( UnitType::TAXONOMY );
	}

	public function unit_type_label(): string {
		return $this->unit_type()?->name ?? '';
	}

	public function unit_type_slug(): string {
		return $this->unit_type()?->slug ?? '';
	}

	private function first_term( string $taxonomy ): ?\WP_Term {
		$terms = get_the_terms( $this->post, $taxonomy );

		return is_array( $terms ) && isset( $terms[0] ) ? $terms[0] : null;
	}

	private function text( string $key ): string {
		$value = $this->meta[ $key ] ?? '';

		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
