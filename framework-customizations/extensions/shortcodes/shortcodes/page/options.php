<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }

$options = array(
	'page_id' => array(
		'type'        => 'multi-select',
		'label'       => 'Chọn trang',
		'desc'        => 'Nội dung của trang được chọn sẽ hiển thị tại vị trí này. Chỉ hiển thị trang đã đăng và không đặt mật khẩu. Không chọn chính trang đang soạn.',
		'value'       => array(),
		'population'  => 'posts',
		'source'      => 'page',
		'prepopulate' => 10,
		'limit'       => 1,
	),
);
