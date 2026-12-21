<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$sizes = get_image_sizes();

$options = array(
	array(
		'context' => 'advanced',
		'title'   => 'Đặc tính',
		'type'    => 'box',
        'options' => array(
        	'_display_date' => array(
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
        	'_featured' => array(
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
				'fw-storage' => array(
					'type' => 'post-meta',
					'post-meta' => '_featured',
				),
			),

        	'_allow_order' => array(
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
				'fw-storage' => array(
					'type' => 'post-meta',
					'post-meta' => '_allow_order',
				),
			),
			'_allow_premium_order' => array(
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
				'fw-storage' => array(
					'type' => 'post-meta',
					'post-meta' => '_allow_premium_order',
				),
			),
			// '_ref' => array(
			// 	'type' => 'text',
			// 	'label' => 'Mã tân cổ',
			// ),
		),
    ),
    array(
    	'context' => 'advanced',
		'title'   => 'Thông tin mở rộng',
		'type'    => 'box',
        'options' => array(
        	'_images' => array(
				'type' => 'multi-upload',
				'label' => 'Ảnh slice',
				'images_only' => true,
				'files_ext' => array( 'png', 'jpg', 'jpeg', 'webp' ),
				'sizes' => array_keys($sizes),
				'fw-storage' => array(
					'type' => 'post-meta',
					'post-meta' => '_images'
				)
			),
			// 'images2' => array(
			// 	'type' => 'multi-upload',
			// 	'label' => 'Ảnh nội thất',
			// 	'images_only' => true,
			// 	'files_ext' => array( 'png', 'jpg', 'jpeg', 'webp' ),
			// ),
			'display_images' => array(
				'label' => 'Hiện ảnh slice?',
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
			'_pc_folder_path' => array(
				'type' => 'text',
				'label' => 'Đường dẫn thư mục máy tính',
				'desc' => '',
			),
        )
    ),
     array(
    	'context' => 'advanced',
		'title'   => 'Link file (bỏ)',
		'type'    => 'box',
        'options' => array(
			'_floor_plan_images' => array(
				'type' => 'multi-upload',
				'label' => 'Ảnh mặt bằng',
				'images_only' => true,
				'files_ext' => array( 'png', 'jpg', 'jpeg', 'webp' ),
				'sizes' => array_keys($sizes)
			),
			'design_file' => array(
				'type' => 'group',
				'options' => array(
					'_design_file' => array(
						'type' => 'upload',
						'label' => 'File thiết kế',
						'images_only' => false,
						//'files_ext' => array( 'png', 'jpg', 'jpeg', 'webp' ),
					),
					'_design_file_url' => array(
						'type' => 'text',
						'label' => 'File thiết kế URL',
						'desc' => 'Nếu không có file tải lên ở trên thì dùng url (Ưu tiên sử dụng file tải lên).',
					),
				),
			),
			'_design_file_original_url' => array(
				'type' => 'text',
				'label' => 'File ảnh gốc URL',
				'desc' => 'URL drive file ảnh gốc không logo.',
			),
        )
    ),
    array(
    	'context' => 'advanced',
		'title'   => 'Link đăng mạng xã hội',
		'type'    => 'box',
        'options' => array(
			'social_image_links' => array(
				'type' => 'group',
				'options' => array(
					'_facebook_image_url' => array(
						'type' => 'text',
						'label' => '(Ảnh) Facebook URL',
						'desc' => '',
					),
					'_tiktok_image_url' => array(
						'type' => 'text',
						'label' => '(Ảnh) Tiktok URL',
						'desc' => '',
					),
					'_x_image_url' => array(
						'type' => 'text',
						'label' => '(Ảnh) X(Twitter) URL',
						'desc' => '',
					),
					'_instagram_image_url' => array(
						'type' => 'text',
						'label' => '(Ảnh) Instagram URL',
						'desc' => '',
					),
					'_pinterest_image_url' => array(
						'type' => 'text',
						'label' => '(Ảnh) Pinterest URL',
						'desc' => '',
					),
				),
			),
			'social_video_links' => array(
				'type' => 'group',
				'options' => array(
					'_youtube_url' => array(
						'type' => 'text',
						'label' => '(Video) Youtube URL',
						'desc' => '',
					),
					'_facebook_url' => array(
						'type' => 'text',
						'label' => '(Video) Facebook URL',
						'desc' => '',
					),
					'_tiktok_url' => array(
						'type' => 'text',
						'label' => '(Video) Tiktok URL',
						'desc' => '',
					),
					'_x_url' => array(
						'type' => 'text',
						'label' => '(Video) X(Twitter) URL',
						'desc' => '',
					),
					'_instagram_url' => array(
						'type' => 'text',
						'label' => '(Video) Instagram URL',
						'desc' => '',
					),
					'_pinterest_url' => array(
						'type' => 'text',
						'label' => '(Video) Pinterest URL',
						'desc' => '',
					),
				),
			),
			'social_video_huy' => array(
				'type' => 'group',
				'options' => array(
					'_youtube_huy_url' => array(
						'type' => 'text',
						'label' => '(Video Huy) Youtube URL',
						'desc' => '',
					),
					'_facebook_huy_url' => array(
						'type' => 'text',
						'label' => '(Video Huy) Facebook URL',
						'desc' => '',
					),
					'_tiktok_huy_url' => array(
						'type' => 'text',
						'label' => '(Video Huy) Tiktok URL',
						'desc' => '',
					),
					'_x_huy_url' => array(
						'type' => 'text',
						'label' => '(Video Huy) X(Twitter) URL',
						'desc' => '',
					),
					'_instagram_huy_url' => array(
						'type' => 'text',
						'label' => '(Video Huy) Instagram URL',
						'desc' => '',
					),
					'_pinterest_huy_url' => array(
						'type' => 'text',
						'label' => '(Video Huy) Pinterest URL',
						'desc' => '',
					),
				),
			),
        )
    ),

	array(
		'context' => 'side',
		'title'   => 'Kích thước công trình',
		'type'    => 'box',
        'options' => array(
			'_breadth' => array(
				'type' => 'text',
				'label' => 'Rộng mặt tiền(m)',
				// 'integer' => false,
				// 'decimals' => 1,
				'fw-storage' => array(
					'type' => 'post-meta',
					'post-meta' => '_breadth'
				)
			),
			'_length' => array(
				'type' => 'text',
				'label' => 'Chiều sâu(m)',
				'fw-storage' => array(
					'type' => 'post-meta',
					'post-meta' => '_length'
				)
			),
			'_area_1' => array(
				'type' => 'numeric',
				'integer' => false,
				'decimals' => 1,
				'label' => 'Diện tích 1 sàn(m2)',
				'fw-storage' => array(
					'type' => 'post-meta',
					'post-meta' => '_area_1'
				)
			),
			'_floors' => array(
				'type' => 'numeric',
				'integer' => false,
				'decimals' => 1,
				'label' => 'Số tầng cao',
				'fw-storage' => array(
					'type' => 'post-meta',
					'post-meta' => '_floors'
				)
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
				'label' => 'Hiển thị tổng đầu tư',
				'choices' => array( // Note: Avoid bool or int keys http://bit.ly/1cQgVzk
					'no' => 'Áp dụng cài đặt chung',
					'show' => 'Hiển thị',
					'hide' => 'Ẩn đi'
				),
				// Display choices inline instead of list
				'inline' => false,
			),
			'_price' => array(
				'type' => 'numeric',
				'integer' => true,
				'negative' => false,
				'size' => 'full',
				'label' => 'Đơn giá đầu tư',
				'desc'  => 'Đơn vị k/m2',
				'fw-storage' => array(
					'type' => 'post-meta',
					'post-meta' => '_price'
				)
			),
			'_use_general_price' => array(
				'label' => 'Dùng giá đầu tư chung?',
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
			    'fw-storage' => array(
					'type' => 'post-meta',
					'post-meta' => '_use_general_price'
				)
			),
			'_total_factor' => array(
				'type'  => 'numeric',
				'integer'  => false,
				'negative' => false,
				'value' => 1,
				'label' => 'Hệ số tổng',
				'desc'  => 'Hệ số của tổng mức đầu tư',
				'fw-storage' => array(
					'type' => 'post-meta',
					'post-meta' => '_total_factor'
				)
			),
			'note' => array(
				'type' => 'html',
				'label' => 'Công thức tính',
				'html' => 'Tổng đầu tư = Diện tích 1 sàn x Số tầng cao x Đơn giá x Hệ số tổng'
			),

        ),
    ),
	array(
		'context' => 'side',
		'title'   => 'VIDEO',
		'type'    => 'box',
        'options' => array(
        	'video_youtube' => array(
				'type'  => 'oembed',
				'value' => '',
				'label' => 'URL YT Video',
				'desc' => 'Ưu tiên 1.',
				'preview' => [
					'keep_ratio' => true
				]
			),
			'video_url' => array(
				'type'  => 'text',
				'value' => '',
				'label' => 'Video URL',
				'desc' => 'Ưu tiên 2.',
			),
			'video' => array(
				'type'  => 'upload',
				'value' => '',
				'label' => 'Tải lên Video',
				'desc' => '',
				'images_only' => false,
				'files_ext' => array( 'mp4' ),
			),
			'poster' => array(
				'type'  => 'upload',
				'value' => '',
				'label' => 'Ảnh poster',
				'desc' => '',
				'images_only' => true,
				'sizes' => array_keys($sizes)
			),
        ),
    ),
	array(
		'context' => 'side',
		'title'   => 'Video thumbnail',
		'type'    => 'box',
		'options' => array(
			'video_thumbnail' => array(
				'type'  => 'upload',
				'value' => '',
				'label' => 'Tải lên Video',
				'desc' => '',
				'images_only' => false,
				'files_ext' => array( 'mp4' ),
			),
			'video_thumbnail_ratio' => array(
				'type'  => 'text',
				'value' => '0.5625',
				'label' => 'Tỉ lệ kích thước video',
				'desc' => 'Giá trị được tính bằng Chiều cao / Chiều rộng',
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
			'_footer_content' => array(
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
				'fw-storage' => array(
					'type' => 'post-meta',
					'post-meta' => '_footer_content',
				),
			),
		),
    ),
);
