<?php if (!defined('FW')) {
	die('Forbidden');
}

$options = array(
	'number' => array(
		'label' => 'Số bài viết hiển thị',
		'desc' => '',
		'value' => '8',
		'type' => 'text',
	),
	'categories' => array(
		'label' => 'Chuyên mục hiển thị',
		'desc' => '',
		'type' => 'multi-select',
		'population' => 'taxonomy',
		'source' => 'category',
		'limit' => 100,
	),

);
