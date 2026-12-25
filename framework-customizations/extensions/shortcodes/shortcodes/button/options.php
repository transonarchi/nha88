<?php
defined( 'FW' ) || die( 'Forbidden' );

$options = [
	'label'  => [
		'type'  => 'text',
		'label' => 'Chữ trên nút',
		'value' => 'Xem thêm',
	],
	'link'   => [
		'type'  => 'text',
		'label' => 'Đường dẫn',
		'value' => '#',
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
	'color'  => [
		'type'    => 'select',
		'label'   => 'Kiểu nút',
		'choices' => [
			''        => 'Màu nhấn',
			'outline' => 'Viền',
		],
	],
];
