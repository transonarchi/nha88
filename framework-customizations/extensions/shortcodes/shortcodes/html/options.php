<?php if (!defined('FW')) {
	die('Forbidden');
}

$options = array(
	array(
		'type' => 'tab',
		'title' => 'Cài đặt',
		'options' => array(
			'html'    => array(
				'type'  => 'code-editor',
				'label' => __( 'HTML', 'fw' ),
			),
		),
	),
);
