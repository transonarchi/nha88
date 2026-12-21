<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'links' => array(
		'type' => 'addable-popup',
		'label' => 'Links',
		'template' => '{{=title}}',
		'popup-title' => 'Link',
		'size' => 'small', // small, medium, large
		'limit' => 0, // limit the number of popup`s that can be added
		'add-button-text' => 'Thêm',
		'sortable' => true,
		'popup-options' => array(
			'url' => array(
				'label' => 'URL',
				'type' => 'text',
				'desc' => '',
			),
			'title' => array(
				'label' => 'Nhãn link',
				'type' => 'text',
				'value' => '',
				'desc' => '',
			),
			'popup' => array(
				'label' => 'Mở popup?',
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
	'sep'    => array(
		'type'  => 'text',
		'value'  => 'Ι',
		'label' => 'Ký tự phân tách',
		'desc'  => ''
	),
);
