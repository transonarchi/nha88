<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Option của shortcode page builder furnitures / giuongs / banans.
 * Dùng chung cho Sofa / Giường / Bàn ăn, nạp qua \HomeViet\Products::options( 'shortcode', $type ).
 *
 * @var string $type  furniture | giuong | banan
 * @var array  $cfg   Products::TYPES[ $type ]
 */

return array(
	'per_page' => array(
		'label' => 'Số bài hiển thị trên 1 phân trang',
		'desc' => '',
		'value' => '8',
		'type' => 'text',
	),
	$type.'_cats' => array(
		'label' => 'Phân loại hiển thị',
		'desc' => '',
		'type' => 'multi-select',
		'population' => 'taxonomy',
		'source' => $type.'_cat',
	),
	$type.'_cats_exclude' => array(
		'label' => 'Phân loại loại trừ',
		'desc' => '',
		'type' => 'multi-select',
		'population' => 'taxonomy',
		'source' => $type.'_cat',
	),
);
