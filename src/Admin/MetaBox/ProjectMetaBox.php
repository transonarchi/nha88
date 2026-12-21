<?php
declare(strict_types=1);

namespace Nha88\Admin\MetaBox;

use Nha88\Admin\Field\Text;
use Nha88\Admin\Field\Toggle;
use Nha88\Content\Meta;
use Nha88\Content\PostType\Project;

/** Thông tin dự án. Tên, giới thiệu, ảnh phối cảnh dùng ô mặc định của WordPress. */
final class ProjectMetaBox extends MetaBox {

	protected function id(): string {
		return 'nha88_project';
	}

	protected function title(): string {
		return 'Thông tin dự án';
	}

	protected function post_type(): string {
		return Project::TYPE;
	}

	protected function fields(): array {
		return [
			new Text( Meta::PHAN_KHU, 'Phân khu / dòng phụ', [ 'placeholder' => 'Phân khu The Sapphire 1', 'desc' => 'Hiện dưới tên dự án.' ] ),
			new Text( Meta::KHU_VUC, 'Khu vực', [ 'placeholder' => 'Nam Từ Liêm, Hà Nội', 'desc' => 'Dùng làm nút lọc ở trang danh sách dự án. Viết giống nhau giữa các dự án cùng khu vực.', 'list' => $this->regions() ] ),
			new Text( Meta::DIA_CHI, 'Địa chỉ' ),
			new Text( Meta::BAN_GIAO, 'Năm bàn giao', [ 'placeholder' => '2024' ] ),
			new Toggle( Meta::NOI_BAT, 'Nổi bật', [ 'text' => 'Hiện ở trang chủ' ] ),
		];
	}

	/** @return list<string> Các khu vực đã nhập, để gợi ý. */
	private function regions(): array {
		global $wpdb;

		return array_map( 'strval', (array) $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT meta_value FROM {$wpdb->postmeta} WHERE meta_key = %s AND meta_value <> '' ORDER BY meta_value", Meta::KHU_VUC ) ) );
	}
}
