<?php
namespace HomeViet;

class Theme {

	private static $instance = null;

	private function __construct() {
	
		include_once THEME_DIR.'/inc/global-functions.php';
		// Registry Sofa / Giường / Bàn ăn: nạp sớm vì admin, Unyson options, ajax, REST... đều đọc danh sách loại từ đây
		include_once THEME_DIR.'/inc/class-products.php';
		include_once THEME_DIR.'/inc/unyson/class-unyson.php';
		include_once THEME_DIR.'/inc/simplehtmldom/simple_html_dom.php';
		include_once THEME_DIR.'/inc/admin/class-admin.php';

		include_once THEME_DIR.'/inc/class-custom-types.php';
		include_once THEME_DIR.'/inc/class-background-process.php';
		include_once THEME_DIR.'/inc/class-api.php';
		
		if(class_exists('\\FileBird\\Plugin')) {
			include_once THEME_DIR.'/inc/filebird/class-filebird.php';
		}

		if(class_exists('WPCF7_ContactForm')) {
			include_once THEME_DIR.'/inc/wpcf7/class-wpcf7.php';
		}

		if(class_exists('WP_Statistics')) {
			include_once THEME_DIR.'/inc/wp-statistics/class-wp-statistics.php';
		}

		if(class_exists('Post_Type_Converter')) {
			include_once THEME_DIR.'/inc/post-type-converter/post-type-converter.php';
		}

		if(class_exists('\Yoast\WP\Duplicate_Post\Post_Duplicator')) {
			include_once THEME_DIR.'/inc/duplicate-post/class-duplicate-post.php';
		}

		//include_once THEME_DIR.'/inc/class-authentication.php';
		
		include_once THEME_DIR.'/inc/class-ads.php';
		include_once THEME_DIR.'/inc/class-survey-store.php';
		include_once THEME_DIR.'/inc/class-townhouse-lead-store.php';
		include_once THEME_DIR.'/inc/class-performance.php';
		
		if(unyson_exists()) {

			include_once THEME_DIR.'/inc/class-common.php';
			include_once THEME_DIR.'/inc/class-template-tags.php';
			include_once THEME_DIR.'/inc/class-setup.php';
			include_once THEME_DIR.'/inc/class-query.php';
			include_once THEME_DIR.'/inc/class-assets.php';
			include_once THEME_DIR.'/inc/class-ajax.php';
			include_once THEME_DIR.'/inc/class-townhouse.php';
			include_once THEME_DIR.'/inc/class-townhouse-list.php';
			include_once THEME_DIR.'/inc/class-head.php';
			include_once THEME_DIR.'/inc/class-body.php';
			include_once THEME_DIR.'/inc/class-header.php';
			include_once THEME_DIR.'/inc/class-footer.php';
			include_once THEME_DIR.'/inc/class-survey-modal.php';
			include_once THEME_DIR.'/inc/class-link-popup.php';

			include_once THEME_DIR.'/inc/class-shortcode.php';
			include_once THEME_DIR.'/inc/class-embed-static.php';

			include_once THEME_DIR.'/inc/class-walker-primary-menu.php';
			include_once THEME_DIR.'/inc/class-walker-sidebar-menu.php';
			include_once THEME_DIR.'/inc/class-walker-secondary-menu.php';

			// widgets
			include_once THEME_DIR.'/inc/class-widgets.php';

		}

		//add_action('after_switch_theme', [$this, 'theme_activation']);
		add_action('switch_theme', [$this, 'theme_deactivation']);
	}

	public function theme_activation() {
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		global $table_prefix, $wpdb;
		$charset_collate = $wpdb->get_charset_collate();

		// $table = $table_prefix . "fb_event_logs";

	    // // Tạo bảng nếu chưa có
	    // $wpdb->query("CREATE TABLE IF NOT EXISTS $table (
	    //     id BIGINT AUTO_INCREMENT PRIMARY KEY,
	    //     uid VARCHAR(255),
	    //     ip VARCHAR(50),
	    //     ua TEXT,
	    //     event_name VARCHAR(100),
	    //     duration INT,
	    //     event_date DATE,
	    //     fbc VARCHAR(255),
	    //     fbp VARCHAR(255),
	    //     url VARCHAR(255),
	    //     created_at DATETIME DEFAULT CURRENT_TIMESTAMP
	    // ) {$charset_collate}");

		/*
		$customer_table = $table_prefix . 'customer';
		$order_stats_table = $table_prefix . 'order_stats';
		$order_items_table = $table_prefix . 'order_items';

		if( $wpdb->get_var( "show tables like '{$customer_table}'" ) != $customer_table ) {
			$sql = "CREATE TABLE {$customer_table} (
				customer_id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
				phone_number varchar(13) NOT NULL,
				fullname varchar(100) NOT NULL,
				date_created datetime NULL DEFAULT NULL,
				date_created_gmt datetime NULL DEFAULT NULL,
				PRIMARY KEY (customer_id),
				UNIQUE KEY (phone_number)
			) {$charset_collate};";

			dbDelta( $sql );
		}

		if( $wpdb->get_var( "show tables like '{$order_stats_table}'" ) != $order_stats_table ) {
			$sql = "CREATE TABLE {$order_stats_table} (
				order_id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
				customer_id bigint(20) UNSIGNED NOT NULL,
				utm_source varchar(20) NULL,
				utm_medium varchar(20) NULL,
				url text NULL,
				referrer text NULL,
				user_agent text NULL,
				date_created datetime NULL DEFAULT NULL,
				date_created_gmt datetime NULL DEFAULT NULL,
				PRIMARY KEY (order_id),
				KEY (customer_id)
			) {$charset_collate};";

			dbDelta( $sql );
		}

		if( $wpdb->get_var( "show tables like '{$order_items_table}'" ) != $order_items_table ) {
			$sql = "CREATE TABLE {$order_items_table} (
				order_item_id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
				order_id bigint(20) UNSIGNED NOT NULL,
				item_name text NULL,
				item_image text NULL,
				item_type varchar(10) NULL,
				item_type_text text NULL,
				item_note text NULL,
				item_id bigint(20) NULL DEFAULT NULL,
				PRIMARY KEY (order_item_id),
				KEY (order_id),
				KEY (item_id)
			) {$charset_collate};";

			dbDelta( $sql );
		}
		*/
	}

	public function theme_deactivation() {
		wp_clear_scheduled_hook('cleanup_fb_event_logs_daily');
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}

}

