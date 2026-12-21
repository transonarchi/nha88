<?php if (!defined('FW')) {
	die('Forbidden');
}

$options = array(
	'post_type' => array(
		'label' => 'Loại bài viết',
		'desc' => '',
		'type' => 'select',
		'choices' => [
			'post' => 'Kiến trúc',
			'interior' => 'Nội thất',
			'construction' => 'Thi công',
		]
	),
	
);
