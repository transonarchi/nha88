<?php
declare(strict_types=1);

namespace Nha88\Admin\MetaBox;

use Nha88\Admin\Field\Gallery;
use Nha88\Admin\Field\Image;
use Nha88\Admin\Field\Number;
use Nha88\Admin\Field\PostSelect;
use Nha88\Admin\Field\Repeater;
use Nha88\Admin\Field\Select;
use Nha88\Admin\Field\Text;
use Nha88\Admin\Field\Textarea;
use Nha88\Admin\Field\Url;
use Nha88\Content\Meta;
use Nha88\Content\PostType\Design;
use Nha88\Content\PostType\Project;
use Nha88\Repository\DesignIndex;

/** Thông tin thiết kế + ảnh theo phòng. Phong cách, loại căn chọn ở hộp bên phải. */
final class DesignMetaBox extends MetaBox {

	protected function id(): string {
		return 'nha88_design';
	}

	protected function title(): string {
		return 'Thông tin thiết kế';
	}

	protected function post_type(): string {
		return Design::TYPE;
	}

	protected function fields(): array {
		return [
			new PostSelect( Meta::DU_AN, 'Dự án', [ 'post_type' => Project::TYPE, 'empty' => '— Chọn dự án —', 'required' => true ] ),
			new Text( Meta::TOA, 'Tòa', [
				'placeholder' => 'S1.03',
				'desc'        => 'Viết giống hệt nhau trong cùng dự án để gom chung một tab (chọn trong gợi ý). Để trống: vào tab "Khác".',
				'list'        => $this->towers(),
				'sanitize'    => static fn ( $raw ): string => trim( (string) preg_replace( '/\s+/u', ' ', sanitize_text_field( (string) $raw ) ) ),
			] ),
			new Text( Meta::MA_CAN, 'Mã căn', [ 'placeholder' => 'Căn 08' ] ),
			new Number( Meta::DIEN_TICH, 'Diện tích (m²)', [ 'step' => '0.1', 'min' => 0 ] ),
			new Text( Meta::NGAN_SACH, 'Ngân sách', [ 'placeholder' => '260 – 320 triệu', 'desc' => 'Để trống thì không hiện.' ] ),
			new Select( Meta::LOAI, 'Loại ảnh', [ 'choices' => [ Meta::LOAI_MAU => 'Phối cảnh 3D (phương án mẫu)', Meta::LOAI_THUC_TE => 'Ảnh thực tế sau thi công' ], 'default' => Meta::LOAI_MAU ] ),
			new Image( Meta::MAT_BANG, 'Mặt bằng bố trí' ),
			new Url( Meta::VIDEO, 'Video YouTube', [ 'placeholder' => 'https://www.youtube.com/watch?v=…' ] ),
			new Repeater( Meta::CAC_PHONG, 'Ảnh theo phòng', [
				'wide'        => true,
				'add_text'    => 'Thêm phòng',
				'title_field' => 'ten',
				'desc'        => 'Ảnh đầu tiên của phòng đầu tiên làm ảnh bìa nếu chưa đặt Ảnh đại diện.',
				'fields'      => [
					new Text( 'ten', 'Tên phòng', [ 'placeholder' => 'Phòng khách' ] ),
					new Textarea( 'mo_ta', 'Mô tả', [ 'rows' => 2, 'placeholder' => 'Sofa module, kệ TV kịch trần…' ] ),
					new Gallery( 'anh', 'Ảnh' ),
				],
			] ),
		];
	}

	/** @return list<string> Mọi tòa đã nhập, để gợi ý (tránh gõ lệch "S1.03" / "S1-03"). */
	private function towers(): array {
		$towers = [];
		foreach ( DesignIndex::all() as $project_towers ) {
			$towers = array_merge( $towers, array_keys( $project_towers ) );
		}

		return \Nha88\Query\TowerSorter::sort( array_values( array_filter( array_map( 'strval', $towers ), 'strlen' ) ) );
	}
}
