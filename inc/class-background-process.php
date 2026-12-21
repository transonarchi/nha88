<?php
namespace HomeViet;

class Background_Process {

	private static $instance = null;

	private function __construct() {

		add_action('add_product_order', [$this, 'add_product_order']);

	}

	public function add_product_order($events) {
		// Tiêu đề đơn: họ tên nếu có; form chọn mẫu đã bỏ họ tên nên dùng SĐT (dạng 0xxx) để danh sách đơn không bị "(không có tiêu đề)"
		$name  = isset($events['order_data']['name']) ? trim((string) $events['order_data']['name']) : '';
		$phone = isset($events['order_data']['phone']) ? (string) $events['order_data']['phone'] : '';
		$title = ('' !== $name) ? $name : ( ('' !== $phone && function_exists('phone_8420')) ? phone_8420($phone) : $phone );

		$order_id = wp_insert_post([
            'post_type' => 'product_order',
            'post_title' => sanitize_text_field($title),
            'post_name' => 'order-'.current_time( 'U' ),
            'post_status' => 'pending',
            'post_author' => 0
        ]);

        if( !($order_id instanceof \WP_Error) && $order_id>0 ) {
            update_post_meta($order_id, '_events', $events);
        }
	}

	public function count_order_sent($id) {
		$order_count = absint(get_post_meta($id, '_order_count', true));
		update_post_meta( $id, '_order_count', ++$order_count );
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}

Background_Process::instance();