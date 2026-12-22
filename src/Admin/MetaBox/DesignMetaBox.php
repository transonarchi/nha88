<?php
declare(strict_types=1);

namespace Nha88\Admin\MetaBox;

use Nha88\Admin\Field\Field;
use Nha88\Admin\Field\Gallery;
use Nha88\Admin\Field\Image;
use Nha88\Admin\Field\Money;
use Nha88\Admin\Field\PostSelect;
use Nha88\Admin\Field\Repeater;
use Nha88\Admin\Field\TermSelect;
use Nha88\Admin\Field\Text;
use Nha88\Admin\Field\Textarea;
use Nha88\Admin\Field\Url;
use Nha88\Content\Meta;
use Nha88\Content\PostType\Design;
use Nha88\Content\PostType\Project;
use Nha88\Content\Taxonomy\Style;

/** Ô nhập của một loại căn hộ: thông tin chung, và mỗi phong cách một tab dữ liệu riêng. */
final class DesignMetaBox extends MetaBox {

	protected function id(): string {
		return 'nha88_design';
	}

	protected function title(): string {
		return 'Thông tin loại căn hộ';
	}

	protected function post_type(): string {
		return Design::TYPE;
	}

	protected function fields(): array {
		return [
			new PostSelect( Meta::DU_AN, 'Dự án', [
				'post_type' => Project::TYPE,
				'empty'     => '— Chọn dự án —',
				'required'  => true,
				// Bấm "Thêm" ở danh sách dự án thì chọn sẵn dự án đó.
				'default'   => isset( $_GET['nha88_du_an'] ) ? absint( $_GET['nha88_du_an'] ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			] ),
			new Image( Meta::HIEN_TRANG, 'Mặt bằng hiện trạng', [ 'desc' => 'Nhập một lần, dùng chung cho mọi phong cách.' ] ),
			new Repeater( Meta::PHUONG_AN, 'Phương án theo phong cách', [
				'tabs'        => true,
				'add_text'    => '+ Thêm phong cách',
				'title_field' => 'phong_cach',
				'unique'      => 'phong_cach',
				'desc'        => 'Mỗi phong cách một tab. Nút trên web xếp theo tên phong cách tăng dần, muốn đổi thứ tự thì thêm số vào đầu tên. Phần nào để trống thì nút đó không hiện ở phong cách này. Trang dự án mở sẵn phong cách Hiện đại, không có thì mở phong cách đầu tiên. Thêm tên phong cách mới ở menu Loại căn hộ > Phong cách.',
				'fields'      => $this->variant_fields(),
			] ),
		];
	}

	/** @return list<Field> Khoá của các ô khớp với Model\Variant::from_row(). */
	private function variant_fields(): array {
		return [
			new TermSelect( 'phong_cach', 'Phong cách', [ 'taxonomy' => Style::TAXONOMY, 'empty' => '— Chọn phong cách —', 'required' => true ] ),
			new Gallery( 'anh_3d', 'Ảnh 3D' ),
			new Image( 'mat_bang', 'Mặt bằng thiết kế', [ 'desc' => 'Khách kéo thanh ở giữa để so sánh với mặt bằng hiện trạng. Hai ảnh cần cùng khung và cùng tỉ lệ.' ] ),
			new Repeater( 'anh_360', 'Ảnh 360°', [
				'add_text'    => 'Thêm phòng',
				'title_field' => 'ten',
				'desc'        => 'Ảnh toàn cảnh (equirectangular), chiều ngang gấp đôi chiều cao, rộng 4000 đến 8000px.',
				'fields'      => [
					new Text( 'ten', 'Tên phòng', [ 'placeholder' => 'Phòng khách' ] ),
					new Image( 'anh', 'Ảnh toàn cảnh' ),
				],
			] ),
			new Repeater( 'videos', 'Video', [
				'add_text'    => 'Thêm video',
				'title_field' => 'ten',
				'fields'      => [
					new Text( 'ten', 'Tên video', [ 'placeholder' => 'Tham quan căn hộ' ] ),
					new Url( 'url', 'Link YouTube', [ 'placeholder' => 'https://www.youtube.com/watch?v=…' ] ),
				],
			] ),
			new Money( 'tho_gia', 'Dự toán phần thô (₫)', [ 'placeholder' => '85.000.000' ] ),
			new Money( 'go_gia', 'Đồ gỗ (₫)', [ 'placeholder' => '195.000.000' ] ),
			new Textarea( 'tho_mo_ta', 'Phần thô: mô tả', [ 'rows' => 6, 'half' => true, 'desc' => 'Mỗi dòng một ý.' ] ),
			new Textarea( 'go_mo_ta', 'Đồ gỗ: mô tả', [ 'rows' => 6, 'half' => true, 'desc' => 'Mỗi dòng một ý.' ] ),
		];
	}

	/** Gán term phong cách theo các phương án, để cột "Phong cách" và số đếm trong quản trị đúng. */
	protected function after_save( int $post_id, \WP_Post $post ): void {
		$rows = get_post_meta( $post_id, Meta::PHUONG_AN, true );
		$ids  = array_filter( array_map( 'absint', array_column( is_array( $rows ) ? $rows : [], 'phong_cach' ) ) );

		wp_set_object_terms( $post_id, array_values( array_unique( $ids ) ), Style::TAXONOMY );
	}
}
