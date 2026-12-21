<?php
if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'exterior' => array(
		'type' => 'tab',
		'title' => 'Kiến trúc',
		'options' => array(
			'display_exterior_style' => array(
				'label' => 'Hiển thị phong cách Kiến trúc?',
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
			'display_segment' => array(
				'label' => 'Hiển thị phân khúc đầu tư?',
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
			'product_links_1' => array(
				'type' => 'addable-popup',
				'value' => array(),
				'label' => 'Nút link mở rộng trên',
				'desc'  => '',
				'template' => '{{=name}}',
				'popup-title' => 'Thêm link',
				'size' => 'small', // small, medium, large
				'limit' => 0, // limit the number of popup`s that can be added
				'add-button-text' => 'Thêm',
				'sortable' => true,
				'popup-options' => array(
					'name' => array(
						'label' => 'Nhãn nút',
						'type' => 'text',
						'value' => '',
					),
					'url' => array(
						'label' => 'URL',
						'type' => 'text',
						'desc' => 'Đường dẫn chi tiết nội dung khi click vào nút.',
						'value' => '',
					),
				),
			),
			'product_links' => array(
				'type' => 'addable-popup',
				'value' => array(),
				'label' => 'Nút link mở rộng dưới',
				'desc'  => '',
				'template' => '{{=name}}',
				'popup-title' => 'Thêm link',
				'size' => 'small', // small, medium, large
				'limit' => 0, // limit the number of popup`s that can be added
				'add-button-text' => 'Thêm',
				'sortable' => true,
				'popup-options' => array(
					'name' => array(
						'label' => 'Nhãn nút',
						'type' => 'text',
						'value' => '',
					),
					'url' => array(
						'label' => 'URL',
						'type' => 'text',
						'desc' => 'Đường dẫn chi tiết nội dung khi click vào nút.',
						'value' => '',
					),
				),
			),

			'exterior_apply_menu' => array(
				'label' => 'Menu trên',
				'desc'  => '',
				'type'  => 'multi-select',
				'population' => 'taxonomy',
				'source' => 'nav_menu',
				'limit' => 1
			),
			// 'exterior_apply_menu_2' => array(
			// 	'label' => 'Menu dưới',
			// 	'desc'  => '',
			// 	'type'  => 'multi-select',
			// 	'population' => 'taxonomy',
			// 	'source' => 'nav_menu',
			// 	'limit' => 1
			// ),
			'exterior_display_menu' => array(
				'label' => 'Hiển thị menu?',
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
		),
	),

);
