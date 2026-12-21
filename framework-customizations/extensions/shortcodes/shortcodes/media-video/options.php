<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	array(
		'type' => 'tab',
		'title' => __('General', 'fw'),
		'options' => array(
			'video' => array(
				'type'  => 'upload',
				'value' => '',
				'label' => 'Tải lên Video',
				//'desc' => 'Video tải lên có dung lượng tối đa 100MB.',
				'images_only' => false,
				'files_ext' => array( 'mp4' ),
			),
			'video_url'    => array(
				'type'  => 'text',
				'label' => 'Video URL(mp4)',
				'desc'  => 'Nếu trường này có thì sẽ được ưu tiên dùng thay cho video tải lên ở trên.'
			),
			'thumbnail' => array(
				'type'  => 'upload',
				'label' => 'Ảnh đại diện',
			),

			'autoplay' => array(
				'type'  => 'switch',
				'value' => 0,
				'label' => 'Tự động chạy',
				'left-choice' => array(
					'value' => 0,
					'label' => 'Không',
				),
				'right-choice' => array(
					'value' => 1,
					'label' => 'Có',
				),
			),
			'controls' => array(
				'type'  => 'switch',
				'value' => 0,
				'label' => 'Thanh điều khiển',
				'left-choice' => array(
					'value' => 0,
					'label' => 'Không',
				),
				'right-choice' => array(
					'value' => 1,
					'label' => 'Có',
				),
			),
			'loop' => array(
				'type'  => 'switch',
				'value' => 0,
				'label' => 'Chạy liên tục',
				'left-choice' => array(
					'value' => 0,
					'label' => 'Không',
				),
				'right-choice' => array(
					'value' => 1,
					'label' => 'Có',
				),
			),
		),
	),
);
