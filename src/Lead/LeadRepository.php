<?php
declare(strict_types=1);

namespace Nha88\Lead;

/**
 * Lưu yêu cầu tư vấn vào bảng {prefix}nha88_leads. Bảng tự tạo/nâng cấp bằng dbDelta khi đổi SCHEMA_VERSION.
 * Cột unit, estimate chỉ còn dữ liệu của form cũ (trước bố cục 1.0).
 */
final class LeadRepository {

	private const SCHEMA_VERSION = '3';
	private const SCHEMA_OPTION  = 'nha88_leads_schema';

	public const MAIL_PENDING = 'pending';
	public const MAIL_SENT    = 'sent';
	public const MAIL_FAILED  = 'failed';

	public static function table(): string {
		global $wpdb;

		return $wpdb->prefix . 'nha88_leads';
	}

	public static function maybe_install(): void {
		if ( self::SCHEMA_VERSION === get_option( self::SCHEMA_OPTION ) ) {
			return;
		}

		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$table   = self::table();
		$charset = $wpdb->get_charset_collate();

		dbDelta(
			"CREATE TABLE {$table} (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				created_at datetime NOT NULL,
				name varchar(100) NOT NULL DEFAULT '',
				phone varchar(20) NOT NULL,
				project_id bigint(20) unsigned NOT NULL DEFAULT 0,
				project_name varchar(200) NOT NULL DEFAULT '',
				unit varchar(100) NOT NULL DEFAULT '',
				design_id bigint(20) unsigned NOT NULL DEFAULT 0,
				design_title varchar(255) NOT NULL DEFAULT '',
				style_name varchar(200) NOT NULL DEFAULT '',
				context varchar(255) NOT NULL DEFAULT '',
				estimate varchar(255) NOT NULL DEFAULT '',
				note text NULL,
				page_url text NULL,
				referrer text NULL,
				source varchar(100) NOT NULL DEFAULT '',
				ip varchar(45) NOT NULL DEFAULT '',
				user_agent varchar(500) NOT NULL DEFAULT '',
				mail_status varchar(10) NOT NULL DEFAULT 'pending',
				PRIMARY KEY  (id),
				KEY phone (phone),
				KEY created_at (created_at)
			) {$charset};"
		);

		update_option( self::SCHEMA_OPTION, self::SCHEMA_VERSION, false );
	}

	/** @return int ID dòng mới, 0 nếu lỗi. */
	public static function insert( LeadRequest $lead ): int {
		global $wpdb;

		self::maybe_install();

		$row               = $lead->to_row();
		$row['created_at'] = current_time( 'mysql', true );
		$row['mail_status'] = self::MAIL_PENDING;

		return false === $wpdb->insert( self::table(), $row ) ? 0 : (int) $wpdb->insert_id;
	}

	public static function set_mail_status( int $id, string $status ): void {
		global $wpdb;

		$wpdb->update( self::table(), [ 'mail_status' => $status ], [ 'id' => $id ] );
	}

	/**
	 * @return array{rows: list<array<string, mixed>>, total: int}
	 */
	public static function search( string $keyword = '', int $page = 1, int $per_page = 20 ): array {
		global $wpdb;

		self::maybe_install();

		$table  = self::table();
		$where  = '1=1';
		$params = [];

		if ( '' !== $keyword ) {
			$like     = '%' . $wpdb->esc_like( $keyword ) . '%';
			$where    = '(phone LIKE %s OR name LIKE %s OR project_name LIKE %s OR design_title LIKE %s OR style_name LIKE %s)';
			$params   = array_fill( 0, 5, $like );
		}

		// phpcs:disable WordPress.DB.PreparedSQL, WordPress.DB.PreparedSQLPlaceholders -- tên bảng cố định, điều kiện đã prepare.
		$total = (int) $wpdb->get_var( $params ? $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE {$where}", $params ) : "SELECT COUNT(*) FROM {$table}" );
		$sql   = "SELECT * FROM {$table} WHERE {$where} ORDER BY id DESC LIMIT %d OFFSET %d";
		$rows  = $wpdb->get_results( $wpdb->prepare( $sql, array_merge( $params, [ $per_page, max( 0, ( $page - 1 ) * $per_page ) ] ) ), ARRAY_A );
		// phpcs:enable

		return [ 'rows' => is_array( $rows ) ? $rows : [], 'total' => $total ];
	}

	/** @return list<array<string, mixed>> */
	public static function all_for_export(): array {
		global $wpdb;

		self::maybe_install();

		$rows = $wpdb->get_results( 'SELECT * FROM ' . self::table() . ' ORDER BY id DESC', ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared

		return is_array( $rows ) ? $rows : [];
	}

	/** @param list<int> $ids */
	public static function delete( array $ids ): void {
		global $wpdb;

		$ids = array_values( array_filter( array_map( 'absint', $ids ) ) );

		if ( $ids ) {
			$wpdb->query( $wpdb->prepare( 'DELETE FROM ' . self::table() . ' WHERE id IN (' . implode( ',', array_fill( 0, count( $ids ), '%d' ) ) . ')', $ids ) ); // phpcs:ignore WordPress.DB.PreparedSQL
		}
	}
}
