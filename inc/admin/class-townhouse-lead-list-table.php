<?php
namespace HomeViet;

/**
 * Danh sách lead Nhà phố. Chỉ được nạp bởi Townhouse_Lead_Store::render_page() (trang quản trị),
 * vì cần class WP_List_Table.
 */
class Townhouse_Lead_List_Table extends \WP_List_Table {

	const PER_PAGE = 20;

	public function __construct() {
		parent::__construct( [
			'singular' => 'townhouse_lead',
			'plural'   => 'townhouse_leads',
			'ajax'     => false,
		] );
	}

	public function get_columns() {
		return [
			'created_at'  => 'Thời gian',
			'phone'       => 'Số điện thoại',
			'post_title'  => 'Nhà phố',
			'source'      => 'Nguồn',
			'ad'          => 'Quảng cáo',
			'url'         => 'Trang gửi',
			'mail_status' => 'Email',
		];
	}

	public function prepare_items() {
		global $wpdb;

		$this->_column_headers = [ $this->get_columns(), [], [] ];

		$table  = Townhouse_Lead_Store::table();
		$total  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
		$offset = ( max( 1, $this->get_pagenum() ) - 1 ) * self::PER_PAGE;

		// Mới nhất trước. id đi kèm để 2 dòng cùng giây vẫn có thứ tự ổn định.
		$this->items = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table} ORDER BY created_at DESC, id DESC LIMIT %d OFFSET %d",
				self::PER_PAGE,
				$offset
			),
			ARRAY_A
		);

		$this->set_pagination_args( [
			'total_items' => $total,
			'per_page'    => self::PER_PAGE,
			'total_pages' => (int) ceil( $total / self::PER_PAGE ),
		] );
	}

	public function no_items() {
		esc_html_e( 'Chưa có lead nào.', 'homeviet' );
	}

	protected function column_created_at( $item ) {
		// mysql2date: đọc chuỗi giờ site đúng múi giờ, không đổi sang UTC.
		return esc_html( mysql2date( 'd/m/Y H:i', $item['created_at'] ) );
	}

	protected function column_phone( $item ) {
		return '<a href="' . esc_url( 'tel:' . $item['phone'] ) . '">' . esc_html( $item['phone'] ) . '</a>';
	}

	/** Tên bài (bản chụp lúc gửi), kèm link xem nếu bài còn tồn tại. */
	protected function column_post_title( $item ) {
		$title = esc_html( $item['post_title'] );
		$id    = (int) $item['post_id'];

		if ( $id > 0 && 'publish' === get_post_status( $id ) ) {
			return '<a href="' . esc_url( get_permalink( $id ) ) . '" target="_blank" rel="noopener noreferrer">' . $title . '</a>';
		}

		return $title;
	}

	protected function column_url( $item ) {
		if ( '' === $item['url'] ) {
			return '';
		}

		return '<a href="' . esc_url( $item['url'] ) . '" target="_blank" rel="noopener noreferrer">'
			. esc_html( $item['url'] ) . '</a>';
	}

	protected function column_mail_status( $item ) {
		$labels = [
			Townhouse_Lead_Store::MAIL_PENDING => 'Chưa gửi',
			Townhouse_Lead_Store::MAIL_SENT    => 'Đã gửi',
			Townhouse_Lead_Store::MAIL_FAILED  => 'Lỗi',
		];

		$status = $item['mail_status'];
		return esc_html( $labels[ $status ] ?? $status );
	}

	protected function column_default( $item, $column_name ) {
		return isset( $item[ $column_name ] ) ? esc_html( $item[ $column_name ] ) : '';
	}
}
