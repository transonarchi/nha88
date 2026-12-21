<?php
if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$sizes = get_image_sizes();

$options = array(
	'general' => array(
		'type' => 'tab',
		'title' => 'Cài đặt chung',
		'options' => array(
			'site_logo' => array(
				'type' => 'upload',
				'label' => 'Logo website',
				'images_only' => true,
				'files_ext' => array( 'png', 'jpg', 'jpeg', 'svg', 'webp' ),
				'sizes' => array_keys($sizes)
			),
			'text_copyright' => array(
				'label' => 'Copyright',
				'desc'  => '',
				'type'  => 'text',
				'value' => ''
			),
			'hotline' => array(
				'label' => 'Số hotline',
				'desc'  => '',
				'type'  => 'text',
				'value' => ''
			),
			'hotline_label' => array(
				'label' => 'Nhãn hotline',
				'desc'  => '',
				'type'  => 'text',
				'value' => ''
			),
			'zalo' => array(
				'label' => 'Số zalo',
				'desc'  => '',
				'type'  => 'text',
				'value' => ''
			),
			'zalo_label' => array(
				'label' => 'Nhãn zalo',
				'desc'  => '',
				'type'  => 'text',
				'value' => ''
			),
			'tiktok_url' => array(
				'label' => 'Link TikTok (nút cố định)',
				'desc'  => 'Nút icon TikTok, đứng đầu (bên trái) hàng nút liên hệ. Xoá trống để ẩn nút.',
				'type'  => 'text',
				'value' => 'https://www.tiktok.com/@kts.transon'
			),
			'fixed_contact_hidden_pages' => array(
				'label'      => 'Ẩn nút INBOX, CALL, ZALO ở trang',
				'desc'       => 'Mặc định các nút cố định INBOX (nút mở popup), CALL, ZALO hiển thị ở mọi trang. Gõ tên để chọn những trang cần tắt các nút này.',
				'type'       => 'multi-select',
				'population' => 'posts',
				'source'     => array( 'page', 'seo_post' ),
				'prepopulate' => 20,
				'value'      => array(),
			),
			'admin2_email' => array(
				'label' => 'Admin2 email address',
				'desc'  => '',
				'type'  => 'text',
				'value' => ''
			),
			'divider_popup_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'html',
				'html' => '<strong style="text-transform:uppercase;">Cài đặt popup nội dung tùy biến</strong>',
				'size' => 'large',
			),
			'popup_content_video' => array(
				'label' => 'Video nội dung popup',
				'desc'  => '',
				'type'  => 'upload',
				'value' => '',
				'images_only' => false,
				'files_ext' => array( 'mp4' ),
			),
			'popup_content' => array(
				'label' => 'Nội dung popup',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '600'
			),
			'popup_content_timeout' => array(
				'label' => 'Thời gian mở popup (giây)',
				'desc'  => '',
				'type'  => 'number',
				'value' => 120
			),
			'popup_content_button_text' => array(
				'label' => 'Nhãn nút mở popup',
				'desc'  => '',
				'type'  => 'text',
				'value' => ''
			),
		),
	),
);