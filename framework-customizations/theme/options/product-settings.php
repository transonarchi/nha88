<?php
if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}


$options = array(
	'product' => array(
		'type' => 'tab',
		'title' => 'Công trình',
		'options' => array(
			'display_area' => array(
				'label' => 'Hiển thị diện tích?',
				'desc'  => 'Diện tích của phần tử ở trang danh sách',
				'value'  => 'yes',
				'type'  => 'switch',
				'left-choice' => array(
			        'value' => 'no',
			        'label' => 'Không',
			    ),
			    'right-choice' => array(
			        'value' => 'yes',
			        'label' => 'Có',
			    ),
			),
			'display_value' => array(
				'label' => 'Hiển thị tổng đầu tư?',
				'desc'  => '',
				'value'  => 'yes',
				'type'  => 'switch',
				'left-choice' => array(
			        'value' => 'no',
			        'label' => 'Không',
			    ),
			    'right-choice' => array(
			        'value' => 'yes',
			        'label' => 'Có',
			    ),
			),
			'display_location' => array(
				'label' => 'Hiển thị địa điểm?',
				'desc'  => '',
				'value'  => 'yes',
				'type'  => 'switch',
				'left-choice' => array(
			        'value' => 'no',
			        'label' => 'Không',
			    ),
			    'right-choice' => array(
			        'value' => 'yes',
			        'label' => 'Có',
			    ),
			),
			'display_slides' => array(
				'label' => 'Hiển thị Slice dưới ảnh đại diện?',
				'desc'  => '',
				'value'  => 'yes',
				'type'  => 'switch',
				'left-choice' => array(
			        'value' => 'no',
			        'label' => 'Không',
			    ),
			    'right-choice' => array(
			        'value' => 'yes',
			        'label' => 'Có',
			    ),
			),
			'display_detail_slider' => array(
				'label' => 'Hiển thị Slice ở trang chi tiết?',
				'desc'  => '',
				'value'  => 'yes',
				'type'  => 'switch',
				'left-choice' => array(
			        'value' => 'no',
			        'label' => 'Không',
			    ),
			    'right-choice' => array(
			        'value' => 'yes',
			        'label' => 'Có',
			    ),
			),
			'product_info_heading1' => array(
				'label' => 'Tiêu đề thông tin mô tả sản phẩm 1',
				'desc'  => '',
				'type'  => 'text',
				'value' => '',
				'fw-storage' => array(
					'type' => 'wp-option',
					'wp-option' => 'product_info_heading1',
				),
			),
			
			'single_product_footer' => [
				'type'  => 'multi-select',
				'population' => 'posts',
				'source' => 'content_builder',
				'limit' => 1,
				'label' => 'Nội dung cuối chi tiết sản phẩm',
				'fw-storage' => array(
					'type' => 'wp-option',
					'wp-option' => 'single_product_footer',
				),
			],

			'product_price' => array(
				'label' => 'Giá đầu tư chung',
				'desc'  => 'Đơn vị k/m2',
				'type'  => 'numeric',
				'integer' => true,
				'negative' => false,
				'size' => 'full',
				'value' => '',
				'fw-storage' => array(
					'type' => 'wp-option',
					'wp-option' => 'product_price',
				),
			),

			'allow_order' => array(
				'label' => 'Hiển thị nút CHỌN?',
				'desc'  => '',
				'value'  => 'yes',
				'type'  => 'switch',
				'left-choice' => array(
			        'value' => 'no',
			        'label' => 'Không',
			    ),
			    'right-choice' => array(
			        'value' => 'yes',
			        'label' => 'Có',
			    ),
			),

			'allow_premium_order' => array(
				'label' => 'Hiển thị nút THĂM QUAN?',
				'desc'  => '',
				'value'  => 'yes',
				'type'  => 'switch',
				'left-choice' => array(
			        'value' => 'no',
			        'label' => 'Không',
			    ),
			    'right-choice' => array(
			        'value' => 'yes',
			        'label' => 'Có',
			    ),
			),
			
			'product_loop_order_button_text' => array(
				'label' => 'Nhãn nút chọn mẫu ở danh sách',
				'desc'  => '',
				'type'  => 'text',
				'value' => 'CHỌN MẪU',
			),
			
			'product_order_button_text' => array(
				'label' => 'Nhãn nút chọn mẫu ở chi tiết',
				'desc'  => '',
				'type'  => 'text',
				'value' => 'CHỌN MẪU',
			),

			'product_loop_order_premium_button_text' => array(
				'label' => 'Nhãn nút thăm quan thực tế ở danh sách',
				'desc'  => '',
				'type'  => 'text',
				'value' => 'THĂM QUAN THỰC TẾ',
			),
			
			'product_order_popup_title' => array(
				'label' => 'Tiêu đề form chọn mẫu',
				'desc'  => '',
				'type'  => 'text',
				'value' => '',
				'fw-storage' => array(
					'type' => 'wp-option',
					'wp-option' => 'product_order_popup_title',
				),
			),
			
			'product_order_popup_desc' => array(
				'label' => 'Nội dung miêu tả form chọn mẫu',
				'desc'  => '',
				'type'  => 'wp-editor',
				'size' => 'large',
				'editor_height' => '300',
				'value' => '',
				'fw-storage' => array(
					'type' => 'wp-option',
					'wp-option' => 'product_order_popup_desc',
				),
			),

			'product_order_premium_popup_title' => array(
				'label' => 'Tiêu đề form thăm quan thực tế',
				'desc'  => '',
				'type'  => 'text',
				'value' => '',
				'fw-storage' => array(
					'type' => 'wp-option',
					'wp-option' => 'product_order_premium_popup_title',
				),
			),
			'product_order_premium_popup_desc' => array(
				'label' => 'Nội dung miêu tả form thăm quan thực tế',
				'desc'  => '',
				'type'  => 'wp-editor',
				'size' => 'large',
				'editor_height' => '300',
				'value' => '',
				'fw-storage' => array(
					'type' => 'wp-option',
					'wp-option' => 'product_order_premium_popup_desc',
				),
			),
			
			'display_views' => array(
				'label' => 'Hiển thị lượt xem',
				'desc'  => '',
				'value'  => 'no',
				'type'  => 'switch',
				'left-choice' => array(
			        'value' => 'yes',
			        'label' => 'Có',
			    ),
			    'right-choice' => array(
			        'value' => 'no',
			        'label' => 'Không',
			    ),
			),
			'product_views' => array(
				'label' => 'Lượt xem chung',
				'desc'  => '',
				'type'  => 'number',
				'value' => 0,
			),

			'product_service_ext_link_label' => array(
				'label' => 'Nhãn nút link dịch vụ',
				'desc'  => '',
				'type'  => 'text',
				'value' => '',
			),
		),
	),
);
