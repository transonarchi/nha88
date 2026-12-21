<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'interior_links' => array(
		'type' => 'addable-popup',
		'value' => array(),
		'label' => 'Các link tùy chọn',
		'desc'  => '',
		'template' => '{{=name}}',
		'popup-title' => 'Thêm',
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
				'type' => 'text',
				'label' => 'URL',
				'value' => '',
			),
		),
	),
	'apply_menu' => array(
		'label' => 'Menu hiển thị',
		'desc'  => '',
		'type'  => 'multi-select',
		'population' => 'taxonomy',
		'source' => 'nav_menu',
		'limit' => 1
	),
	'apply_menu_2' => array(
		'label' => 'Menu phụ',
		'desc'  => '',
		'type'  => 'multi-select',
		'population' => 'taxonomy',
		'source' => 'nav_menu',
		'limit' => 1
	),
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
);
