<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'style' => array(
		'type'     => 'multi-picker',
		'label'    => false,
		'desc'     => false,
		'picker' => array(
			'ruler_type' => array(
				'type'    => 'select',
				'label'   => 'Kiểu khoảng trắng',
				'desc'    => '',
				'choices' => array(
					'space' => 'Cố định',
					'responsive'  => 'Linh động',
				)
			)
		),
		'choices'     => array(
			'space' => array(
				'height' => array(
					'label' => 'Giá trị khoảng trống',
					'desc'  => 'Là một con số với đơn vị là px. ví dụ: \'50\', \'-25\', \'200\'',
					'type'  => 'text',
					'value' => '5'
				)
			),
			'responsive' => array(
				'min' => array(
					'label' => 'Giá trị tối thiểu',
					'desc'  => 'Là một con số với đơn vị là px. ví dụ: \'50\', \'-25\', \'200\'',
					'type'  => 'text',
					'value' => '10'
				),
				'preferred_vw' => array(
					'label' => 'Giá trị động',
					'desc'  => 'Giá trị linh động tính bằng % độ rộng màn hình. ví dụ: \'1\', \'1.25\', \'1.4\'',
					'type'  => 'text',
					'value' => '1'
				),
				'preferred_step' => array(
					'label' => 'Giá trị cộng thêm vào giá trị động',
					'desc'  => 'Giá trị cộng thêm vào giá trị động đơn vị px để đệm bước nhảy thay đổi. ví dụ: \'16\', \'27.25\', \'34.4\'',
					'type'  => 'text',
					'value' => '16'
				),
				'max' => array(
					'label' => 'Giá trị tối đa',
					'desc'  => 'Là một con số với đơn vị là px. ví dụ: \'50\', \'-25\', \'200\'',
					'type'  => 'text',
					'value' => '50'
				)
			),
		)
	)
);
