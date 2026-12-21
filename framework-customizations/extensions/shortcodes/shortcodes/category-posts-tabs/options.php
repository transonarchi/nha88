<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

require_once __DIR__ . '/includes/sources.php';

/**
 * Mỗi tab: Tiêu đề + "Loại bài" (multi-picker). Chọn loại nào thì hiện đúng bộ lọc của loại đó,
 * lấy động từ options.php của shortcode lẻ tương ứng (xem includes/sources.php).
 *
 * Giá trị lưu của mỗi tab:
 *   [ 'tab_title' => '...', 'source' => [ 'post_type' => 'interior', 'interior' => [ ...bộ lọc... ], ... ] ]
 */
$hv_cpt_picker_choices = array();
$hv_cpt_choices        = array();

foreach ( hv_cpt_sources() as $hv_cpt_type => $hv_cpt_source ) {
	$hv_cpt_picker_choices[ $hv_cpt_type ] = $hv_cpt_source['label'];
	$hv_cpt_choices[ $hv_cpt_type ]        = hv_cpt_source_options( $hv_cpt_source['shortcode'] );
}

$options = array(
	'tabs'      => array(
		'type'          => 'addable-popup',
		'label'         => 'Danh sách tab',
		'desc'          => 'Mỗi tab hiển thị một loại bài với bộ lọc riêng. Tab đầu tiên được hiển thị mặc định. Kéo thả để đổi thứ tự.',
		'popup-title'   => 'Thêm / sửa tab',
		'template'      => '{{- tab_title }}',
		'size'          => 'medium',
		'popup-options' => array(
			'tab_title' => array(
				'type'  => 'text',
				'label' => 'Tiêu đề tab',
				'desc'  => 'Ví dụ: Tân cổ điển, Sofa da, Giường gỗ óc chó…',
				'value' => '',
			),
			'source'    => array(
				'type'         => 'multi-picker',
				'label'        => false,
				'desc'         => false,
				'show_borders' => false,
				'picker'       => array(
					'post_type' => array(
						'type'    => 'select',
						'label'   => 'Loại bài',
						'desc'    => 'Đổi loại bài thì bộ lọc bên dưới đổi theo.',
						'value'   => 'post',
						'choices' => $hv_cpt_picker_choices,
					),
				),
				'choices'      => $hv_cpt_choices,
			),
		),
	),
	'nav_align' => array(
		'type'    => 'select',
		'label'   => 'Căn lề thanh tab',
		'value'   => 'center',
		'choices' => array(
			'center' => 'Giữa',
			'start'  => 'Trái',
			'end'    => 'Phải',
		),
	),
);
