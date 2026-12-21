<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Option shortcode page builder townhouses (danh sách Nhà phố).
 * Xử lý ở \HomeViet\Townhouse_List::render_shortcode().
 */

$floor_choices = array();
$floor_list    = class_exists( '\HomeViet\Townhouse' ) ? \HomeViet\Townhouse::get_floor_options() : array( 4, 5, 6, 7, 8 );
foreach ( $floor_list as $n ) {
	$floor_choices[ (string) $n ] = $n . ' tầng';
}

$options = array(
	'cols_d' => array(
		'label'   => 'Số cột trên desktop',
		'type'    => 'select',
		'value'   => '3',
		'choices' => array(
			'2' => '2 cột',
			'3' => '3 cột',
			'4' => '4 cột',
		),
	),
	'cols_m' => array(
		'label'   => 'Số cột trên điện thoại',
		'desc'    => 'Máy tính bảng luôn hiển thị 2 cột.',
		'type'    => 'select',
		'value'   => '1',
		'choices' => array(
			'1' => '1 cột',
			'2' => '2 cột',
		),
	),
	'per_page' => array(
		'label' => 'Số bài mỗi lần hiển thị',
		'desc'  => 'Cũng là số bài thêm vào mỗi lần bấm Xem thêm (tối đa 24). Nên là bội số của số cột để hàng cuối không bị lẻ.',
		'type'  => 'text',
		'value' => '9',
	),
	'show_more' => array(
		'label'        => 'Nút Xem thêm',
		'type'         => 'switch',
		'value'        => 'yes',
		'left-choice'  => array(
			'value' => 'no',
			'label' => 'Ẩn',
		),
		'right-choice' => array(
			'value' => 'yes',
			'label' => 'Hiện',
		),
	),
	'show_filter' => array(
		'label'        => 'Thanh lọc cho khách',
		'desc'         => 'Khách lọc theo phong cách, số tầng, chiều ngang, giá và đổi cách sắp xếp. Các khoảng chiều ngang và giá cấu hình ở Theme Settings > Nhà phố.',
		'type'         => 'switch',
		'value'        => 'no',
		'left-choice'  => array(
			'value' => 'no',
			'label' => 'Ẩn',
		),
		'right-choice' => array(
			'value' => 'yes',
			'label' => 'Hiện',
		),
	),
	'styles' => array(
		'label'      => 'Chỉ hiển thị Phong cách',
		'desc'       => 'Để trống = tất cả. Đây là lọc cố định, khách không bỏ được.',
		'type'       => 'multi-select',
		'population' => 'taxonomy',
		'source'     => 'townhouse_style',
	),
	'floors' => array(
		'label'   => 'Chỉ hiển thị Số tầng',
		'desc'    => 'Để trống = tất cả. Danh sách số tầng cấu hình ở Theme Settings > Nhà phố.',
		'type'    => 'multi-select',
		'choices' => $floor_choices,
	),
	'width_min' => array(
		'label' => 'Mặt tiền từ (m)',
		'desc'  => 'Để trống = không giới hạn. Ví dụ 5 hoặc 5.5',
		'type'  => 'text',
		'value' => '',
	),
	'width_max' => array(
		'label' => 'Mặt tiền đến (m)',
		'type'  => 'text',
		'value' => '',
	),
	'price_min' => array(
		'label' => 'Thiết kế trọn gói từ (đ)',
		'desc'  => 'Để trống = không giới hạn. Nhập số, ví dụ 100000000',
		'type'  => 'text',
		'value' => '',
	),
	'price_max' => array(
		'label' => 'Thiết kế trọn gói đến (đ)',
		'type'  => 'text',
		'value' => '',
	),
	'orderby' => array(
		'label'   => 'Sắp xếp',
		'desc'    => 'Bài chưa nhập giá hoặc chiều ngang luôn xếp cuối khi sắp xếp theo giá hoặc ngang.',
		'type'    => 'select',
		'value'   => 'newest',
		'choices' => array( // trùng Townhouse_List::SORTS (viết thẳng để file này không phụ thuộc thứ tự nạp class)
			'newest'     => 'Mới nhất',
			'price_asc'  => 'Giá thấp đến cao',
			'price_desc' => 'Giá cao đến thấp',
			'width_asc'  => 'Chiều ngang nhỏ đến lớn',
			'width_desc' => 'Chiều ngang lớn đến nhỏ',
		),
	),
);
