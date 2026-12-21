<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Option lọc bài lấy động từ [category_posts] (Số bài, Chuyên mục, Chuyên mục loại trừ, Phân khúc, Địa điểm)
 * → sửa bên category-posts thì ở đây tự có theo. Chỉ thêm option bố cục.
 */
$hv_stg_post_options = array();

$hv_stg_ext = fw_ext( 'shortcodes' );
if ( $hv_stg_ext ) {
	$hv_stg_source = $hv_stg_ext->get_shortcode( 'category_posts' );
	if ( $hv_stg_source && is_array( $hv_stg_source->get_options() ) ) {
		$hv_stg_post_options = fw_extract_only_options( $hv_stg_source->get_options() );
	}
}

$options = array(
	array(
		'type'    => 'tab',
		'title'   => 'Bài viết',
		'options' => $hv_stg_post_options,
	),
	array(
		'type'    => 'tab',
		'title'   => 'Bố cục',
		'options' => array(
			'columns' => array(
				'type'    => 'select',
				'label'   => 'Số cột (màn hình ≥ 992px)',
				'desc'    => 'Tablet luôn 2 cột, mobile 1 cột. Card của loop có khá nhiều thông tin (phân khúc, phong cách, diện tích, nút đặt hàng…) nên 3 cột dễ đọc hơn; 4 cột giống mẫu nhất nhưng card hẹp.',
				'value'   => '3',
				'choices' => array(
					'3' => '3 cột',
					'4' => '4 cột',
				),
			),
			'stagger' => array(
				'type'    => 'select',
				'label'   => 'Độ so le',
				'desc'    => 'Mức chênh lệch vị trí giữa các card.',
				'value'   => 'normal',
				'choices' => array(
					'soft'   => 'Nhẹ',
					'normal' => 'Vừa',
					'strong' => 'Mạnh (giống mẫu)',
				),
			),
		),
	),
);
