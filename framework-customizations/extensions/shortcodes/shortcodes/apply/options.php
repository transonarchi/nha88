<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'heading' => array(
		'label' => 'Tiêu đề',
		'type' => 'textarea',
		'desc' => '',
	),
	'type' => array(
		'type'  => 'select',
		'value' => 'collaboration',
		'label' => 'Loại liên hệ',
		'choices' => array(
			'collaboration' => 'Hợp tác',
			'applicant' => 'Ứng tuyển',
		),
	),
	'button_title'    => array(
		'type'  => 'text',
		'label' => 'Tiêu đề nút',
		'desc'  => ''
	),
	
);
