<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	array(
		'context' => 'advanced',
		'title'   => 'Cài đặt nâng cao',
		'type'    => 'box',
        'options' => array(
        	'apply_menu' => array(
				'label' => 'Menu trên',
				'desc'  => '',
				'type'  => 'multi-select',
				'population' => 'taxonomy',
				'source' => 'nav_menu',
				'limit' => 1
			),
			// 'apply_menu_2' => array(
			// 	'label' => 'Menu dưới',
			// 	'desc'  => '',
			// 	'type'  => 'multi-select',
			// 	'population' => 'taxonomy',
			// 	'source' => 'nav_menu',
			// 	'limit' => 1
			// ),
			'display_menu' => array(
				'label' => 'Hiển thị menu?',
				'desc'  => '',
				'value'  => 'yes',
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
			'fixed_url' => array(
				'type' => 'text',
				'label' => 'Link cố định',
				'desc' => 'Nút link cố định ở góc phải dưới màn hình',
			),
			'fixed_url_title' => array(
				'type' => 'text',
				'label' => 'Tiêu đề link cố định',
				'desc' => 'Nhãn hiển thị của nút link',
			),
			'fixed_links' => array(
				'type' => 'addable-popup',
				'value' => array(),
				'label' => 'Nút link',
				'desc'  => 'Nút link cố định ở góc phải dưới màn hình',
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
			
		),
    ),
    
);
