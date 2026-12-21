<?php
if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'summary-page' => array(
		'type' => 'tab',
		'title' => 'Tóm tắt trang',
		'options' => array(
			'summary_enabled' => array(
				'label' => 'Bật hiển thị nút?',
				'desc'  => '',
				'type'  => 'switch',
				'value' => 'yes',
				'left-choice' => array(
					'value' => 'no',
					'label' => 'Không',
				),
				'right-choice' => array(
					'value' => 'yes',
					'label' => 'Có',
				),
			),
			'summary_button_text' => array(
				'label' => 'Tiêu đề nút',
				'type'  => 'text',
				'value' => 'Nội dung'
			),
		)
	)
);