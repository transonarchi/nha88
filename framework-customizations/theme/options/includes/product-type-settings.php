<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Cài đặt chung (Theme Settings) cho nhóm sản phẩm: Sofa (furniture), Giường ngủ (giuong), Bàn ăn (banan).
 *
 * Trước đây là 3 file furniture-settings.php / giuong-settings.php / banan-settings.php giống hệt nhau
 * (cả 3 tab đều tên "Đồ nội thất"). Giờ 3 file đó chỉ gọi hàm này.
 * ID option GIỮ NGUYÊN như cũ ({type}_display_value, {type}_price, single_{type}_footer…) để dữ liệu đã lưu không mất.
 *
 * Đã bỏ các option không được code nào đọc: {type}_display_style, {type}_material_heading, {type}_views,
 * {type}_links_1, {type}_order_button_text, {type}_order_premium_button_text (dữ liệu cũ vẫn nằm trong DB, vô hại).
 *
 * Key nào được đọc ở đâu:
 *   template-parts/product/loop.php, single.php  – allow_*, loop_*_button_text, display_views, links, display_option_price,
 *                                                  info_heading1/2, quote_button_text, single_{type}_footer
 *   Template_Tags::product_type_cost()           – display_value, price
 *   inc/class-footer.php, inc/class-ajax.php     – *_popup_title, *_popup_desc
 *   inc/class-header.php                         – apply_menu, display_menu
 *
 * @param string $type  furniture | giuong | banan
 * @param string $label Tên tab hiển thị trong Theme Settings
 * @return array
 */
if ( ! function_exists( 'hv_product_type_settings_options' ) ) {
	function hv_product_type_settings_options( $type, $label ) {
	return array(
		$type => array(
			'type' => 'tab',
			'title' => $label,
			'options' => array(
				$type.'_pricing' => array(
					'type' => 'tab',
					'title' => 'Giá trị sản phẩm',
					'options' => array(
						$type.'_display_value' => array(
							'label' => 'Hiển thị giá bán?',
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
						$type.'_display_option_price' => array(
							'label' => 'Hiển thị giá tùy chọn?',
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
						$type.'_price' => array(
							'label' => 'Giá bán chung',
							'desc'  => 'Đơn vị vnđ',
							'type'  => 'numeric',
							'integer' => true,
							'negative' => false,
							'size' => 'full',
							'value' => '',
							'fw-storage' => array(
								'type' => 'wp-option',
								'wp-option' => $type.'_price',
							),
						),
					),
				),
				$type.'_display_option' => array(
					'type' => 'tab',
					'title' => 'Tùy chọn hiển thị',
					'options' => array(
						$type.'_info_heading1' => array(
							'label' => 'Tiêu đề thông tin mô tả sản phẩm 1',
							'desc'  => '',
							'type'  => 'text',
							'value' => '',
							'fw-storage' => array(
								'type' => 'wp-option',
								'wp-option' => $type.'_info_heading1',
							),
						),
						$type.'_info_heading2' => array(
							'label' => 'Tiêu đề thông tin mô tả sản phẩm 2',
							'desc'  => '',
							'type'  => 'text',
							'value' => '',
							'fw-storage' => array(
								'type' => 'wp-option',
								'wp-option' => $type.'_info_heading2',
							),
						),
						'single_'.$type.'_footer' => [
							'type'  => 'multi-select',
							'population' => 'posts',
							'source' => 'content_builder',
							'limit' => 1,
							'label' => 'Nội dung cuối chi tiết sản phẩm',
							'fw-storage' => array(
								'type' => 'wp-option',
								'wp-option' => 'single_'.$type.'_footer',
							),
						],
						$type.'_display_views' => array(
							'label' => 'Hiển thị lượt xem',
							'desc'  => '',
							'value'  => 'no',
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
				$type.'_order_button' => array(
					'type' => 'tab',
					'title' => 'Nút CHỌN',
					'options' => array(
						$type.'_allow_order' => array(
							'label' => 'Hiển thị nút CHỌN?',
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
						$type.'_loop_order_button_text' => array(
							'label' => 'Nhãn nút chọn mẫu ở danh sách',
							'desc'  => '',
							'type'  => 'text',
							'value' => 'CHỌN MẪU',
						),
						$type.'_order_popup_title' => array(
							'label' => 'Tiêu đề form chọn mẫu',
							'desc'  => '',
							'type'  => 'text',
							'value' => '',
							'fw-storage' => array(
								'type' => 'wp-option',
								'wp-option' => $type.'_order_popup_title',
							),
						),
					
						$type.'_order_popup_desc' => array(
							'label' => 'Nội dung miêu tả form chọn mẫu',
							'desc'  => '',
							'type'  => 'wp-editor',
							'size' => 'large',
							'editor_height' => '300',
							'value' => '',
							'fw-storage' => array(
								'type' => 'wp-option',
								'wp-option' => $type.'_order_popup_desc',
							),
						),
					),
				),
				$type.'_premium_order_button' => array(
					'type' => 'tab',
					'title' => 'Nút THĂM QUAN',
					'options' => array(
						$type.'_allow_premium_order' => array(
							'label' => 'Hiển thị nút THĂM QUAN?',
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
						$type.'_loop_order_premium_button_text' => array(
							'label' => 'Nhãn nút thăm quan ở danh sách',
							'desc'  => '',
							'type'  => 'text',
							'value' => 'THĂM QUAN THỰC TẾ',
						),
						$type.'_order_premium_popup_title' => array(
							'label' => 'Tiêu đề form thăm quan',
							'desc'  => '',
							'type'  => 'text',
							'value' => '',
							'fw-storage' => array(
								'type' => 'wp-option',
								'wp-option' => $type.'_order_premium_popup_title',
							),
						),
						$type.'_order_premium_popup_desc' => array(
							'label' => 'Nội dung miêu tả form thăm quan',
							'desc'  => '',
							'type'  => 'wp-editor',
							'size' => 'large',
							'editor_height' => '300',
							'value' => '',
							'fw-storage' => array(
								'type' => 'wp-option',
								'wp-option' => $type.'_order_premium_popup_desc',
							),
						),
					),
				),
				$type.'_quote_button' => array(
					'type' => 'tab',
					'title' => 'Nút NHẬN BÁO GIÁ',
					'options' => array(
						$type.'_allow_quote' => array(
							'label' => 'Hiển thị nút NHẬN BÁO GIÁ?',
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
						$type.'_loop_quote_button_text' => array(
							'label' => 'Nhãn nút NHẬN BÁO GIÁ ở danh sách',
							'desc'  => '',
							'type'  => 'text',
							'value' => 'NHẬN BÁO GIÁ',
						),
						$type.'_quote_button_text' => array(
							'label' => 'Nhãn nút NHẬN BÁO GIÁ ở chi tiết',
							'desc'  => '',
							'type'  => 'text',
							'value' => '',
							'fw-storage' => array(
								'type' => 'wp-option',
								'wp-option' => $type.'_quote_button_text',
							),
						),
						$type.'_quote_popup_title' => array(
							'label' => 'Tiêu đề form NHẬN BÁO GIÁ',
							'desc'  => '',
							'type'  => 'text',
							'value' => '',
							'fw-storage' => array(
								'type' => 'wp-option',
								'wp-option' => $type.'_quote_popup_title',
							),
						),
						$type.'_quote_popup_desc' => array(
							'label' => 'Nội dung form NHẬN BÁO GIÁ',
							'desc'  => '',
							'type'  => 'wp-editor',
							'size' => 'large',
							'editor_height' => '300',
							'value' => '',
							'fw-storage' => array(
								'type' => 'wp-option',
								'wp-option' => $type.'_quote_popup_desc',
							),
						),
					),
				),
				$type.'_button_links' => array(
					'type' => 'tab',
					'title' => 'Link mở rộng',
					'options' => array(
						$type.'_links' => array(
							'type' => 'addable-popup',
							'value' => array(),
							'label' => 'Nút link mở rộng dưới',
							'desc'  => '',
							'template' => '{{=name}}',
							'popup-title' => 'Thêm link',
							'size' => 'small', // small, medium, large
							'limit' => 0, // limit the number of popup`s that can be added
							'add-button-text' => 'Thêm',
							'sortable' => true,
							'popup-options' => array(
								'name' => array(
									'label' => 'Nhãn nút',
									'type' => 'text',
									'value' => '',
								),
								'url' => array(
									'label' => 'URL',
									'type' => 'text',
									'desc' => 'Đường dẫn chi tiết nội dung khi click vào nút.',
									'value' => '',
								),
							),
						),
					),
				),
				$type.'_menus' => array(
					'type' => 'tab',
					'title' => 'Cài đặt menu',
					'options' => array(
						$type.'_apply_menu' => array(
							'label' => 'Menu trên',
							'desc'  => '',
							'type'  => 'multi-select',
							'population' => 'taxonomy',
							'source' => 'nav_menu',
							'limit' => 1
						),
						// $type.'_apply_menu_2' => array(
						// 	'label' => 'Menu dưới',
						// 	'desc'  => '',
						// 	'type'  => 'multi-select',
						// 	'population' => 'taxonomy',
						// 	'source' => 'nav_menu',
						// 	'limit' => 1
						// ),
						$type.'_display_menu' => array(
							'label' => 'Hiển thị menu?',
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
			),
		),
	);
	}
}
