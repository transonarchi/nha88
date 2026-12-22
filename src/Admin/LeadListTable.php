<?php
declare(strict_types=1);

namespace Nha88\Admin;

use Nha88\Lead\LeadRepository;

if ( ! class_exists( '\WP_List_Table' ) ) {
	require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

/** Bảng yêu cầu tư vấn trong admin. */
final class LeadListTable extends \WP_List_Table {

	public function __construct() {
		parent::__construct( [ 'singular' => 'lead', 'plural' => 'leads', 'ajax' => false ] );
	}

	public function get_columns(): array {
		return [
			'cb'         => '<input type="checkbox">',
			'created_at' => 'Thời gian',
			'contact'    => 'Khách',
			'project'    => 'Dự án',
			'context'    => 'Loại căn / nội dung',
			'source'     => 'Nguồn',
			'mail'       => 'Mail',
		];
	}

	protected function get_bulk_actions(): array {
		return current_user_can( 'manage_options' ) ? [ 'delete' => 'Xoá' ] : [];
	}

	public function process_bulk_action(): void {
		if ( 'delete' !== $this->current_action() || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		check_admin_referer( 'bulk-' . $this->_args['plural'] );
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- absint bên trong delete().
		LeadRepository::delete( isset( $_REQUEST['lead'] ) ? (array) wp_unslash( $_REQUEST['lead'] ) : [] );
	}

	public function prepare_items(): void {
		$per_page = 30;
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$search = isset( $_REQUEST['s'] ) ? sanitize_text_field( wp_unslash( (string) $_REQUEST['s'] ) ) : '';
		$result = LeadRepository::search( $search, $this->get_pagenum(), $per_page );

		$this->items           = $result['rows'];
		$this->_column_headers = [ $this->get_columns(), [], [] ];
		$this->set_pagination_args( [ 'total_items' => $result['total'], 'per_page' => $per_page ] );
	}

	/** @param array<string, mixed> $item */
	protected function column_cb( $item ): string {
		return sprintf( '<input type="checkbox" name="lead[]" value="%d">', (int) $item['id'] );
	}

	/** @param array<string, mixed> $item */
	protected function column_default( $item, $column_name ): string {
		return match ( $column_name ) {
			'created_at' => esc_html( get_date_from_gmt( (string) $item['created_at'], 'H:i d/m/Y' ) ),
			'contact'    => sprintf( '<b><a href="tel:%1$s">%1$s</a></b><br>%2$s', esc_html( (string) $item['phone'] ), esc_html( (string) $item['name'] ) ),
			'project'    => esc_html( trim( $item['project_name'] . ( '' !== $item['unit'] ? ' · ' . $item['unit'] : '' ), ' ·' ) ),
			'context'    => $this->context_cell( $item ),
			'source'     => esc_html( (string) $item['source'] ) . ( '' !== (string) $item['page_url'] ? '<br><a href="' . esc_url( (string) $item['page_url'] ) . '" target="_blank" rel="noopener">trang gửi</a>' : '' ),
			'mail'       => esc_html( [ 'sent' => 'Đã gửi', 'failed' => 'Lỗi', 'pending' => 'Chờ' ][ $item['mail_status'] ] ?? (string) $item['mail_status'] ),
			default      => '',
		};
	}

	/** @param array<string, mixed> $item */
	private function context_cell( array $item ): string {
		$parts = [];

		if ( '' !== (string) $item['design_title'] ) {
			$parts[] = '<b>' . esc_html( (string) $item['design_title'] ) . '</b>' . ( '' !== (string) $item['style_name'] ? ' · ' . esc_html( (string) $item['style_name'] ) : '' );
		} elseif ( '' !== (string) $item['context'] ) {
			$parts[] = esc_html( (string) $item['context'] );
		}

		if ( '' !== (string) $item['note'] ) {
			$parts[] = nl2br( esc_html( (string) $item['note'] ) );
		}

		if ( '' !== (string) $item['estimate'] ) {
			$parts[] = '<small>' . esc_html( (string) $item['estimate'] ) . '</small>';
		}

		return implode( '<br>', $parts );
	}

	public function no_items(): void {
		echo 'Chưa có yêu cầu nào.';
	}
}
