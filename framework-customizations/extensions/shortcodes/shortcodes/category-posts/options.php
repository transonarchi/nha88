<?php if (!defined('FW')) {
	die('Forbidden');
}

$options = array(
	array(
		'type' => 'tab',
		'title' => 'Bài viết',
		'options' => array(
			'number' => array(
				'label' => 'Số bài viết hiển thị',
				'desc' => '',
				'value' => '8',
				'type' => 'text',
			),
			'category' => array(
				'label' => 'Chuyên mục hiển thị',
				'desc' => '',
				'type' => 'multi-select',
				'population' => 'taxonomy',
				'source' => 'category',
				'limit' => 1,
			),
			'category_exclude' => array(
				'label' => 'Chuyên mục loại trừ',
				'desc' => '',
				'type' => 'multi-select',
				'population' => 'taxonomy',
				'source' => 'category',
				//'limit' => 1,
			),
			'segment' => array(
				'label' => 'Phân khúc hiển thị',
				'desc' => '',
				'type' => 'multi-select',
				'population' => 'taxonomy',
				'source' => 'segment',
				'limit' => 1,
			),
			// 'location_label' => array(
			// 	'label' => 'Nhãn tỉnh',
			// 	'desc' => '',
			// 	'type' => 'text',
			// ),
			'location' => array(
				'label' => 'Địa điểm hiển thị',
				'desc' => 'Gắn địa điểm này cho các công trình. Nếu không lựa chọn thì hiển thị địa điểm riêng của công trình.',
				'type' => 'multi-select',
				'population' => 'taxonomy',
				'source' => 'location',
				'limit' => 1,
			),
		)
	),
	
);
