<?php if (!defined('FW')) {
	die('Forbidden');
}

$options = array(
	'per_page' => array(
		'label' => 'Số bài viết hiển thị',
		'desc' => '',
		'value' => '8',
		'type' => 'text',
	),
	'cat' => array(
		'label' => 'Phân loại hiển thị',
		'desc' => '',
		'type' => 'multi-select',
		'population' => 'taxonomy',
		'source' => 'interior_part_cat',
		'limit' => 1,
	),
	'cat_exclude' => array(
		'label' => 'Phân loại loại trừ',
		'desc' => '',
		'type' => 'multi-select',
		'population' => 'taxonomy',
		'source' => 'interior_part_cat',
		//'limit' => 1,
	),
);
