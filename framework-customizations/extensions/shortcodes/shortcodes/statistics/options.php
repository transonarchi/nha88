<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'statistics_heading' => array(
		'label' => 'Tiêu đề',
		'type' => 'textarea',
		'desc' => '',
	),
	'statistics_content' => array(
		'type'  => 'textarea',
		'label' => 'Mô tả',
		'desc'  => ''
	),
	'statistics_stat' => array(
		'type' => 'addable-popup',
		'label' => 'Các số liệu',
		'template' => '{{=heading}}',
		'popup-title' => 'Phần tử',
		'size' => 'small',
		'limit' => 0,
		'add-button-text' => 'Thêm',
		'sortable' => true,
		'popup-options' => array(
			'heading' => array(
				'label' => 'Tiêu đề',
				'type' => 'text',
				'desc' => '',
			),
			'number' => array(
				'label' => 'Số lượng',
				'type' => 'text',
				'desc' => '',
			)
		),
	),
);
