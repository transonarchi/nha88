<?php
defined( 'FW' ) || die( 'Forbidden' );

$options = [
	'image'  => [
		'type'  => 'upload',
		'label' => 'Ảnh',
	],
	'link'   => [
		'type'  => 'text',
		'label' => 'Đường dẫn khi bấm ảnh',
		'desc'  => 'Để trống nếu không cần',
	],
	'target' => [
		'type'         => 'switch',
		'label'        => 'Mở ở tab mới',
		'right-choice' => [
			'value' => '_blank',
			'label' => 'Có',
		],
		'left-choice'  => [
			'value' => '_self',
			'label' => 'Không',
		],
	],
];
