<?php
defined( 'FW' ) || die( 'Forbidden' );

$options = [
	'image'  => [
		'type'  => 'upload',
		'label' => 'Ảnh nền',
		'desc'  => 'Nên dùng ảnh ngang, rộng từ 1600px',
	],
	'title'  => [
		'type'  => 'text',
		'label' => 'Tiêu đề',
	],
	'text'   => [
		'type'  => 'textarea',
		'label' => 'Mô tả',
	],
	'is_h1'  => [
		'type'  => 'switch',
		'label' => 'Là tiêu đề chính của trang',
		'desc'  => 'Mỗi trang chỉ nên bật ở một khối (thẻ H1)',
		'value' => true,
	],
	'button' => [
		'type'  => 'link',
		'label' => 'Nút',
		'desc'  => 'Để trống chữ hoặc đường dẫn thì không hiện nút',
	],
];
