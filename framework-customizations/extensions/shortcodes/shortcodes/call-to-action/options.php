<?php
defined( 'FW' ) || die( 'Forbidden' );

$options = [
	'title'         => [
		'type'  => 'text',
		'label' => 'Tiêu đề',
	],
	'message'       => [
		'type'  => 'textarea',
		'label' => 'Nội dung',
	],
	'button_label'  => [
		'type'  => 'text',
		'label' => 'Chữ trên nút',
		'value' => 'Đặt lịch hẹn',
	],
	'button_link'   => [
		'type'  => 'text',
		'label' => 'Đường dẫn',
		'desc'  => 'Để trống hoặc để # thì nút mở popup đặt lịch hẹn',
		'value' => '#',
	],
	'button_target' => [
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
