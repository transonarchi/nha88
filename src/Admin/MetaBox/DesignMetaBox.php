<?php
declare(strict_types=1);

namespace Nha88\Admin\MetaBox;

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

/** Ô nhập của một loại căn hộ. Ô nào trống thì nút tương ứng không hiện ở trang dự án. */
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
				'wide'      => true,
				// Bấm "Thêm" ở danh sách dự án thì chọn sẵn dự án đó.
				'default'   => isset( $_GET['nha88_du_an'] ) ? absint( $_GET['nha88_du_an'] ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			] ),
			new Repeater( Meta::PHONG_CACH_ANH, 'Ảnh theo phong cách', [
				'add_text'    => 'Thêm phong cách',
				'title_field' => 'phong_cach',
				'desc'        => 'Trang dự án mở sẵn phong cách Hiện đại, không có thì mở phong cách đầu tiên. Thêm tên phong cách mới ở menu Loại căn hộ > Phong cách.',
				'fields'      => [
					new TermSelect( 'phong_cach', 'Phong cách', [ 'taxonomy' => Style::TAXONOMY, 'empty' => '— Chọn phong cách —' ] ),
					new Gallery( 'anh', 'Ảnh' ),
				],
			] ),
			new Image( Meta::HIEN_TRANG, 'Mặt bằng hiện trạng' ),
			new Image( Meta::MAT_BANG, 'Mặt bằng thiết kế', [ 'desc' => 'Có đủ hai ảnh thì khách kéo thanh ở giữa để so sánh. Hai ảnh cần cùng khung và cùng tỉ lệ.' ] ),
			new Gallery( Meta::ANH_3D, 'Ảnh 3D', [ 'wide' => true ] ),
			new Repeater( Meta::ANH_360, 'Ảnh 360°', [
				'add_text'    => 'Thêm phòng',
				'title_field' => 'ten',
				'desc'        => 'Ảnh toàn cảnh (equirectangular), chiều ngang gấp đôi chiều cao, rộng 4000 đến 8000px.',
				'fields'      => [
					new Text( 'ten', 'Tên phòng', [ 'placeholder' => 'Phòng khách' ] ),
					new Image( 'anh', 'Ảnh toàn cảnh' ),
				],
			] ),
			new Repeater( Meta::VIDEOS, 'Video', [
				'add_text'    => 'Thêm video',
				'title_field' => 'ten',
				'fields'      => [
					new Text( 'ten', 'Tên video', [ 'placeholder' => 'Tham quan căn hộ' ] ),
					new Url( 'url', 'Link YouTube', [ 'placeholder' => 'https://www.youtube.com/watch?v=…' ] ),
				],
			] ),
			new Money( Meta::THO_GIA, 'Dự toán phần thô (₫)', [ 'placeholder' => '85.000.000' ] ),
			new Money( Meta::GO_GIA, 'Đồ gỗ (₫)', [ 'placeholder' => '195.000.000' ] ),
			new Textarea( Meta::THO_MO_TA, 'Phần thô: mô tả', [ 'rows' => 6, 'half' => true, 'desc' => 'Mỗi dòng một ý.' ] ),
			new Textarea( Meta::GO_MO_TA, 'Đồ gỗ: mô tả', [ 'rows' => 6, 'half' => true, 'desc' => 'Mỗi dòng một ý.' ] ),
		];
	}

	/** Gán term phong cách theo các dòng ảnh, để cột "Phong cách" và số đếm trong quản trị đúng. */
	protected function after_save( int $post_id, \WP_Post $post ): void {
		$rows = get_post_meta( $post_id, Meta::PHONG_CACH_ANH, true );
		$ids  = array_filter( array_map( 'absint', array_column( is_array( $rows ) ? $rows : [], 'phong_cach' ) ) );

		wp_set_object_terms( $post_id, array_values( array_unique( $ids ) ), Style::TAXONOMY );
	}
}
