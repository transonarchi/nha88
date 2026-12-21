<?php
if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'interior_part' => array(
		'type' => 'tab',
		'title' => 'Dự án nội thất',
		'options' => array(
			'interior_part_url' => array(
				'label' => 'URL',
				'type' => 'text',
				'desc' => 'Đường dẫn bên dưới nội dung popup.',
				'value' => '',
			),
		),
	),
);
