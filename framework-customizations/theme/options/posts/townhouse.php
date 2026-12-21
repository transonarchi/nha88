<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Options của bài Nhà phố (metabox khi sửa bài). Tên file phải trùng tên post type: townhouse.
 * Module: inc/class-townhouse.php.
 *
 * Giá / chiều ngang lưu thành post-meta RIÊNG (fw-storage) thay vì nằm trong blob serialized
 * fw_options, để sau này lọc / sắp xếp bằng meta_query / orderby được (cột admin đã sắp xếp theo các meta này).
 *
 * Số tầng (_th_floors) và Phong cách (taxonomy townhouse_style) là metabox checkbox ép chọn tối đa 1, khai ở class Townhouse.
 */

$options = array(
	array(
		'context' => 'advanced',
		'title'   => 'Thông tin Nhà phố',
		'type'    => 'box',
		'options' => array(
			'_th_price' => array(
				'type'       => 'numeric',
				'integer'    => true,
				'negative'   => false,
				'size'       => 'full',
				'label'      => 'Thiết kế trọn gói',
				'desc'       => 'Đơn vị đ (đồng), nhập số, ví dụ 120000000. Để trống thì trang chi tiết ẩn dòng này.',
				'fw-storage' => array(
					'type'      => 'post-meta',
					'post-meta' => '_th_price',
				),
			),
			'_th_width' => array(
				'type'       => 'numeric',
				'integer'    => false,
				'decimals'   => 1,
				'negative'   => false,
				'size'       => 'full',
				'label'      => 'Mặt tiền (m)',
				'desc'       => 'Đơn vị m, có thể lẻ, ví dụ 5.5.',
				'fw-storage' => array(
					'type'      => 'post-meta',
					'post-meta' => '_th_width',
				),
			),
		),
	),
	array(
		'context' => 'advanced',
		'title'   => 'Danh sách ảnh',
		'type'    => 'box',
		'options' => array(
			'images' => array(
				'type'        => 'multi-upload',
				'label'       => 'Ảnh',
				'desc'        => 'Hiển thị theo thứ tự này: danh sách dọc trên máy tính, slider trên điện thoại. Chưa có ảnh nào thì dùng ảnh đại diện. Ảnh đại diện cũng là ảnh gửi kèm email lead.',
				'images_only' => true,
				'files_ext'   => array( 'png', 'jpg', 'jpeg', 'webp' ),
			),
		),
	),
	array(
		'context' => 'advanced',
		'title'   => 'Menu hiển thị',
		'type'    => 'box',
		'options' => array(
			'apply_menu' => array(
				'label'      => 'Menu trên',
				'desc'       => 'Chọn menu riêng cho bài này (ưu tiên hơn cài đặt chung ở Theme Settings > Nhà phố). Để trống thì dùng cài đặt chung.',
				'type'       => 'multi-select',
				'population' => 'taxonomy',
				'source'     => 'nav_menu',
				'limit'      => 1,
			),
			'display_menu' => array(
				'label'   => 'Hiển thị menu?',
				'desc'    => 'Ưu tiên hơn cài đặt chung ở Theme Settings > Nhà phố.',
				'type'    => 'radio',
				'value'   => 'default',
				// Radio của Unyson rơi về lựa chọn ĐẦU TIÊN khi thiếu giá trị => đặt "Theo cài đặt chung" đứng đầu
				'choices' => array(
					'default' => 'Theo cài đặt chung',
					'yes'     => 'Hiển thị',
					'no'      => 'Ẩn đi',
				),
				'inline'  => true,
			),
		),
	),
);
