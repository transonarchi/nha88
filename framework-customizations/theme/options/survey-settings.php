<?php
if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Tab "Bảng khảo sát" trong Giao diện > Theme Settings.
 * Dùng bởi inc/class-survey-modal.php (đọc bằng fw_get_db_settings_option()).
 * Giữ nguyên id option khi di chuyển giữa các tab: Unyson lưu theo id, không theo tab.
 */

$options = array(
	'survey' => array(
		'type' => 'tab',
		'title' => 'Bảng khảo sát',
		'options' => array(
			'survey_enabled' => array(
				'label' => 'Bật modal bảng khảo sát',
				'desc'  => 'Modal tự mở khi khách cuộn xuống cuối trang (khung nhìn chạm cuối #site-body). Khách đóng modal thì sẽ không mở lại trong thời gian chờ bên dưới.',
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
			'survey_pages' => array(
				'label'      => 'Trang cho phép hiển thị modal',
				'desc'       => 'Chỉ các trang được chọn ở đây mới có modal khảo sát; trang không được chọn thì modal không hoạt động. Chưa chọn trang nào = modal không hoạt động ở đâu cả. Công tắc "Bật modal bảng khảo sát" ở trên luôn có quyền cao hơn: đang tắt thì dù chọn trang nào cũng không hiện.',
				'type'       => 'multi-select',
				'population' => 'posts',
				'source'     => 'page',
				'prepopulate' => 20,
			),
			'survey_reopen_minutes' => array(
				'label' => 'Thời gian chờ mở lại (phút)',
				'desc'  => 'Sau khi khách đóng modal, chờ đủ số phút này (hoặc khách thoát hẳn trình duyệt rồi vào lại) thì modal mới được mở lại khi cuộn xuống cuối trang. Mặc định 15 phút.',
				'type'  => 'text',
				'value' => '15'
			),
			'survey_title' => array(
				'label' => 'Tiêu đề form',
				'type'  => 'text',
				'value' => 'BẢNG KHẢO SÁT'
			),
			'survey_form_title' => array(
				'label' => 'Tiêu đề khung bên trái',
				'desc'  => 'Hiển thị phía trên ô chọn chiều ngang.',
				'type'  => 'text',
				'value' => 'DÀNH CHO KHÁCH HÀNG'
			),
			// 3 ô chọn: mỗi ô gồm nhãn mặc định (dòng đầu, chưa chọn) + danh sách lựa chọn.
			// Đổi 'value' mặc định ở đây thì đổi cả SurveyModal::select_fields() cho khớp.
			'survey_width_placeholder' => array(
				'label' => 'Nhãn ô chiều ngang',
				'desc'  => 'Dòng hiển thị khi khách chưa chọn.',
				'type'  => 'text',
				'value' => 'Chiều ngang'
			),
			'survey_width_options' => array(
				'label' => 'Lựa chọn chiều ngang',
				'desc'  => 'Mỗi dòng một lựa chọn.',
				'type'  => 'textarea',
				'value' => "Dưới 8m\n8 - 10m\n10 - 12m\n12 - 15m\n15 - 20m\nTrên 20m"
			),
			'survey_depth_placeholder' => array(
				'label' => 'Nhãn ô chiều sâu',
				'desc'  => 'Dòng hiển thị khi khách chưa chọn.',
				'type'  => 'text',
				'value' => 'Chiều sâu'
			),
			'survey_depth_options' => array(
				'label' => 'Lựa chọn chiều sâu',
				'desc'  => 'Mỗi dòng một lựa chọn.',
				'type'  => 'textarea',
				'value' => "Dưới 15m\n15 - 20m\n20 - 25m\n25 - 30m\nTrên 30m"
			),
			'survey_style_placeholder' => array(
				'label' => 'Nhãn ô phong cách',
				'desc'  => 'Dòng hiển thị khi khách chưa chọn.',
				'type'  => 'text',
				'value' => 'Phong cách'
			),
			'survey_style_options' => array(
				'label' => 'Lựa chọn phong cách',
				'desc'  => 'Mỗi dòng một lựa chọn.',
				'type'  => 'textarea',
				'value' => "Tân cổ điển\nHiện đại\nCổ điển\nChưa quyết định"
			),
			'survey_phone_placeholder' => array(
				'label' => 'Gợi ý ô số điện thoại',
				'type'  => 'text',
				'value' => 'Số điện thoại'
			),
			'survey_submit_text' => array(
				'label' => 'Nhãn nút gửi (cạnh ô số điện thoại)',
				'type'  => 'text',
				'value' => 'Gửi'
			),
			'survey_suggest_button_text' => array(
				'label' => 'Nhãn nút "Nhận 3 gợi ý"',
				'type'  => 'text',
				'value' => 'Nhận 3 gợi ý từ KTS. Trần Sơn'
			),
			'survey_success_text' => array(
				'label' => 'Thông báo gửi thành công',
				'type'  => 'text',
				'value' => 'Đã gửi'
			),
			'survey_error_text' => array(
				'label' => 'Thông báo gửi lỗi',
				'type'  => 'text',
				'value' => 'Gửi lỗi'
			),
			'survey_side_title' => array(
				'label' => 'Tiêu đề khung bên phải',
				'desc'  => 'Nên ngắn (1 dòng) để thẳng hàng với tiêu đề khung bên trái.',
				'type'  => 'text',
				'value' => 'ĐANG THAM KHẢO'
			),
			'survey_side_content' => array(
				'label' => 'Nội dung khung bên phải',
				'desc'  => 'Hiển thị giữa tiêu đề khung bên phải và nút "Upload file". Để trống thì không hiện.',
				'type'  => 'wp-editor',
				'value' => '',
				'size'  => 'large',
				'editor_height' => '200'
			),
			'survey_upload_show' => array(
				'label' => 'Hiện nút "Upload file"',
				'desc'  => 'Đang tạm ẩn. Ẩn thì không có nút + ô chọn file trong modal và tắt luôn 2 API nhận file (bot không gọi thẳng được). Bật lại để khách tải file lên như cũ.',
				'type'  => 'switch',
				'value' => 'no',
				'left-choice' => array(
					'value' => 'no',
					'label' => 'Ẩn',
				),
				'right-choice' => array(
					'value' => 'yes',
					'label' => 'Hiện',
				),
			),
			'survey_upload_text' => array(
				'label' => 'Nhãn nút "Upload file"',
				'desc'  => 'Nút ở đáy khung bên phải. Khách bấm để tải lên file JPG, PNG, PDF (tối đa 100MB, hoặc thấp hơn nếu máy chủ giới hạn), tải xong thì hiện ô số điện thoại + nút gửi. Sự kiện Meta: Upfile_GuiSo.',
				'type'  => 'text',
				'value' => 'UPLOAD FILE'
			),
			'survey_guide_show' => array(
				'label' => 'Hiện nút "Cẩm nang xây dựng"',
				'desc'  => 'Nút ở đáy khung bên phải (phía trên nút Upload file nếu nút đó đang hiện). Chỉ là nhãn chế độ, không bấm được: ô số điện thoại + nút gửi luôn hiện sẵn; khách gửi số khi chưa tải file thì tính là Cẩm nang. Gửi xong: mail tiêu đề "[ SĐT ] <nhãn nút>", lưu ở danh sách Khảo sát, sự kiện Meta: GuiSo.',
				'type'  => 'switch',
				'value' => 'no',
				'left-choice' => array(
					'value' => 'no',
					'label' => 'Ẩn',
				),
				'right-choice' => array(
					'value' => 'yes',
					'label' => 'Hiện',
				),
			),
			'survey_guide_text' => array(
				'label' => 'Nhãn nút "Cẩm nang xây dựng"',
				'type'  => 'text',
				'value' => 'CẨM NANG XÂY DỰNG'
			),
			'survey_guide_prompt_text' => array(
				'label' => 'Lời nhắn "Cẩm nang xây dựng"',
				'desc'  => 'Hiện sẵn dưới ô số điện thoại khi mở bảng (nếu đang bật Cẩm nang). Để trống thì không hiện gì.',
				'type'  => 'text',
				'value' => ''
			),
			'survey_close_text' => array(
				'label' => 'Nhãn nút "Tắt bảng"',
				'desc'  => 'Nút ở đáy modal, căn giữa.',
				'type'  => 'text',
				'value' => 'TẮT BẢNG'
			),
		),
	),
);
