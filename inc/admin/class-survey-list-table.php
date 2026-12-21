<?php
namespace HomeViet;

/**
 * Danh sách khảo sát nhận được: mỗi trường của form là 1 cột.
 * Chỉ được nạp bởi Survey_Store::render_page() (trang quản trị), vì cần class WP_List_Table.
 */
class Survey_List_Table extends \WP_List_Table {

	const PER_PAGE = 20;

	public function __construct() {
		parent::__construct( [
			'singular' => 'survey',
			'plural'   => 'surveys',
			'ajax'     => false,
		] );
	}

	public function get_columns() {
		return [
			'created_at'  => 'Thời gian',
			'phone'       => 'Số điện thoại',
			'width'       => 'Chiều ngang',
			'depth'       => 'Chiều sâu',
			'style'       => 'Phong cách',
			'file_url'    => 'Link file',
			'source'      => 'Nguồn',
			'url'         => 'Trang gửi',
			'meta_status' => 'Meta',
		];
	}

	public function prepare_items() {
		global $wpdb;

		$this->_column_headers = [ $this->get_columns(), [], [] ];

		$table  = Survey_Store::table();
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
		esc_html_e( 'Chưa có khảo sát nào.', 'homeviet' );
	}

	protected function column_created_at( $item ) {
		// mysql2date: đọc chuỗi giờ site đúng múi giờ, không đổi sang UTC.
		return esc_html( mysql2date( 'd/m/Y H:i', $item['created_at'] ) );
	}

	protected function column_url( $item ) {
		if ( '' === $item['url'] ) {
			return '';
		}

		return '<a href="' . esc_url( $item['url'] ) . '" target="_blank" rel="noopener noreferrer">'
			. esc_html( $item['url'] ) . '</a>';
	}

	/** Lượt gửi từ nút UPLOAD FILE: link mở file ở tab mới. Lượt khảo sát: trống. */
	protected function column_file_url( $item ) {
		$file_url = (string) ( $item['file_url'] ?? '' );
		if ( '' === $file_url ) {
			return '';
		}

		return '<a href="' . esc_url( $file_url ) . '" target="_blank" rel="noopener noreferrer">'
			. esc_html( wp_basename( $file_url ) ) . '</a>';
	}

	protected function column_meta_status( $item ) {
		$labels = [
			Survey_Store::META_NONE      => 'Không gửi',
			Survey_Store::META_QUEUED    => 'Đang chờ gửi',
			Survey_Store::META_SENT      => 'Đã gửi',
			Survey_Store::META_FAILED    => 'Lỗi',
			Survey_Store::META_DUPLICATE => 'Trùng SĐT',
		];

		$status = $item['meta_status'];
		return esc_html( $labels[ $status ] ?? $status );
	}

	protected function column_default( $item, $column_name ) {
		return isset( $item[ $column_name ] ) ? esc_html( $item[ $column_name ] ) : '';
	}
}
