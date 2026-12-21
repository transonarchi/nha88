<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$sizes = get_image_sizes();

$options = array(
	array(
		'type' => 'tab',
		'title' => 'Cài đặt',
		'options' => array(
			'images' => array(
				'type' => 'multi-upload',
				'label' => 'Danh sách ảnh',
				'images_only' => true,
				'files_ext' => array( 'png', 'jpg', 'jpeg' ),
				'sizes' => array_keys($sizes)
			),
			'per' => array(
				'label' => 'Số lượng hiển thị',
				'desc' => 'Số phần tử hiển thị trên 1 phân trang',
				'value' => '0',
				'type' => 'text',
			),
			'size' => array(
				'type' => 'select',
				'label' => 'Kích thước hiển thị',
				'value' => 'large',
				'choices' => $sizes
			),
			'layout' => array(
				'type' => 'select',
				'label' => 'Kiểu cách',
				'value' => 'grid',
				'choices' => [
					'grid' => 'Thẳng hàng',
					'masonry' => 'Linh động',
				]
			),
			'show_desktop' => array(
				'label' => 'Số cột trên desktop',
				'desc' => '',
				'value' => 'col-md-6',
				'choices' => [
					'col-md-12' => '1',
					'col-md-6' => '2',
					'col-md-4' => '3',
					'col-md-3' => '4',
					'col-md-2' => '6'
				],
				'type' => 'select',
			),
			'show_tablet' => array(
				'label' => 'Số cột trên tablet',
				'desc' => '',
				'value' => 'col-sm-6',
				'choices' => [
					'col-sm-12' => '1',
					'col-sm-6' => '2',
					'col-sm-4' => '3',
					'col-sm-3' => '4',
					'col-sm-2' => '6'
				],
				'type' => 'select',
			),
			'show_mobile' => array(
				'label' => 'Số cột trên mobile',
				'desc' => '',
				'value' => 'col-xs-12',
				'choices' => [
					'col-xs-12' => '1',
					'col-xs-6' => '2',
					'col-xs-4' => '3',
					'col-xs-3' => '4',
					'col-xs-2' => '6'
				],
				'type' => 'select',
			),
		),
	),
);
