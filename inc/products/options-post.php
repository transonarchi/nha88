<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Option của từng bài Sofa / Giường / Bàn ăn (metabox khi sửa bài).
 * Dùng chung cho Sofa / Giường / Bàn ăn, nạp qua \HomeViet\Products::options( 'post', $type ).
 *
 * @var string $type  furniture | giuong | banan
 * @var array  $cfg   Products::TYPES[ $type ]
 */

return array(
	array(
		'context' => 'advanced',
		'title'   => 'Đặc tính',
		'type'    => 'box',
        'options' => array(
        	'display_date' => array(
				'label' => 'Hiển thị ngày đăng?',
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
        	'featured' => array(
				'label' => 'Nổi bật?',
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

        	'allow_order' => array(
				'label' => 'Nút Chọn mẫu?',
				'desc'  => '',
				'value'  => 'no',
				'type'  => 'switch',
				'left-choice' => array(
					'value' => 'no',
					'label' => 'Tắt',
				),
				'right-choice' => array(
					'value' => 'yes',
					'label' => 'Bật',
				),
			),
			'allow_premium_order' => array(
				'label' => 'Nút Thăm quan?',
				'desc'  => '',
				'value'  => 'no',
				'type'  => 'switch',
				'left-choice' => array(
			        'value' => 'no',
			        'label' => 'Tắt',
			    ),
			    'right-choice' => array(
			        'value' => 'yes',
			        'label' => 'Bật',
			    ),
			),
			'allow_quote' => array(
				'label' => 'Nút Nhận báo giá?',
				'desc'  => '',
				'value'  => 'yes',
				'type'  => 'switch',
				'left-choice' => array(
			        'value' => 'no',
			        'label' => 'Tắt',
			    ),
			    'right-choice' => array(
			        'value' => 'yes',
			        'label' => 'Bật',
			    ),
			),
		),
    ),
    array(
    	'context' => 'advanced',
		'title'   => 'Thông tin mở rộng',
		'type'    => 'box',
        'options' => array(
        	'images' => array(
				'type' => 'multi-upload',
				'label' => 'Ảnh slide',
				'images_only' => true,
				'files_ext' => array( 'png', 'jpg', 'jpeg', 'webp' ),
			),
			'design_file' => array(
				'type' => 'group',
				'options' => array(
					'design_file' => array(
						'type' => 'upload',
						'label' => 'File thiết kế',
						'images_only' => false,
						//'files_ext' => array( 'png', 'jpg', 'jpeg', 'webp' ),
					),
					'design_file_url' => array(
						'type' => 'text',
						'label' => 'File thiết kế URL',
						'desc' => 'Nếu không có file tải lên ở trên thì dùng url (Ưu tiên sử dụng file tải lên).',
					),
				),
			),
			'design_file_original_url' => array(
				'type' => 'text',
				'label' => 'File ảnh gốc URL',
				'desc' => 'URL drive file ảnh gốc không logo.',
			),
        )
    ),
    array(
    	'context' => 'advanced',
		'title'   => 'Link mở rộng',
		'type'    => 'box',
        'options' => array(
			'links' => array(
				'type' => 'addable-popup',
				'value' => array(),
				'label' => 'Link',
				'desc'  => '',
				'template' => '{{=name}}',
				'popup-title' => 'Thêm link',
				'size' => 'small', // small, medium, large
				'limit' => 0, // limit the number of popup`s that can be added
				'add-button-text' => 'Thêm',
				'sortable' => true,
				'popup-options' => array(
					'name' => array(
						'label' => 'Nhãn hiển thị',
						'type' => 'text',
						'value' => '',
					),
					'url' => array(
						'label' => 'URL',
						'type' => 'text',
						'value' => '',
					),
				),
			),
        )
    ),
    array(
    	'context' => 'advanced',
		'title'   => 'Mô tả công năng',
		'type'    => 'box',
        'options' => array(
        	'functions' => array(
				'label' => 'Tóm tắt',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '200',
			),
			
        )
    ),
	array(
		'context' => 'side',
		'title'   => 'Kích thước công trình',
		'type'    => 'box',
        'options' => array(
			'breadth' => array(
				'type' => 'text',
				'label' => 'Rộng mặt tiền(m)',
			),
			'length' => array(
				'type' => 'text',
				'label' => 'Chiều sâu(m)',
			),
        ),
    ),
    
    array(
		'context' => 'side',
		'title'   => 'Giá trị công trình',
		'type'    => 'box',
        'options' => array(
        	'display_value' => array(
				'type'  => 'radio',
				'value' => 'no',
				'label' => 'Hiển thị giá bán?',
				'choices' => array( // Note: Avoid bool or int keys http://bit.ly/1cQgVzk
					'no' => 'Áp dụng cài đặt chung',
					'show' => 'Hiển thị',
					'hide' => 'Ẩn đi'
				),
				// Display choices inline instead of list
				'inline' => false,
			),
			'price' => array(
				'type' => 'numeric',
				'integer' => true,
				'negative' => false,
				'size' => 'full',
				'label' => 'Giá bán',
				'desc'  => '',
			),
			'use_general_price' => array(
				'label' => 'Dùng giá bán chung?',
				'desc'  => '',
				'value'  => 'yes',
				'type'  => 'switch',
				'left-choice' => array(
			        'value' => 'no',
			        'label' => 'Không',
			    ),
			    'right-choice' => array(
			        'value' => 'yes',
			        'label' => 'Đúng',
			    ),
			),
			'prices' => array(
				'type' => 'addable-popup',
				'value' => array(),
				'label' => 'Các giá tùy chọn',
				'desc'  => '',
				'template' => '{{=price_value}}',
				'popup-title' => 'Thêm giá',
				'size' => 'small', // small, medium, large
				'limit' => 0, // limit the number of popup`s that can be added
				'add-button-text' => 'Thêm',
				'sortable' => true,
				'popup-options' => array(
					'price_value' => array(
						'label' => 'Giá tùy chọn',
						'type' => 'text',
						'value' => '',
					),
				),
			),
			'display_option_price' => array(
				'type'  => 'radio',
				'value' => 'no',
				'label' => 'Hiển thị giá tùy chọn',
				'choices' => array( // Note: Avoid bool or int keys http://bit.ly/1cQgVzk
					'no' => 'Áp dụng cài đặt chung',
					'show' => 'Hiển thị',
					'hide' => 'Ẩn đi'
				),
				// Display choices inline instead of list
				'inline' => false,
			),
        ),
    ),
    array(
		'context' => 'advanced',
		'title'   => 'Cài đặt',
		'type'    => 'box',
        'options' => array(
        	'views' => array(
				'label' => 'Lượt xem công thêm',
				'desc'  => '',
				'type'  => 'number',
			),
			'footer_content' => array(
				'label' => 'Hiện nội dung chân trang?',
				'desc'  => 'Nội dung cuối chi tiết bài viết công trình được cài đặt ở Theme Settings.',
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
);
