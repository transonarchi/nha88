<?php
namespace HomeViet;

class Admin_Interior_part {

	private static $instance = null;

	private function __construct() {

		if(is_admin()) {

			add_action( 'manage_interior_part_posts_custom_column', [ $this, 'custom_columns_value' ], 2, 2 );
			add_filter( 'manage_interior_part_posts_columns', [ $this, 'add_custom_columns_header' ] );

			add_action( 'add_meta_boxes', [$this, 'switch_boxes'] );
			add_filter( 'disable_months_dropdown', [$this, 'disable_months_dropdown'], 10, 2 );

		}
		
	}

	/**
	 * giá trị các cộng thông tin mởi rộng cho đối tượng(post)
	 */
	public function custom_columns_value( $column, $post_id ) {
		$quick_edit_nonce = wp_create_nonce('quick_edit_'.$post_id);
		$menus = wp_get_nav_menus();

		switch ($column) {
			case 'ID':
				echo esc_html($post_id);
				break;

		}
		
	}

	/**
	 * Tiêu đề các cột thông tin mở rộng cho đối tượng(post)
	 */
	public function add_custom_columns_header( $columns ) {

		$columns['ID'] = 'ID';

		if(isset($columns['wp-statistics-post-hits'])) {
			$hits = $columns['wp-statistics-post-hits'];
			unset($columns['wp-statistics-post-hits']);
		}

		if(isset($hits)) {
			$columns['wp-statistics-post-hits'] = $hits;
		}
		
		return $columns;

	}

	public function disable_months_dropdown($disable, $post_type) {
		if('interior_part'==$post_type) {
			$disable = true;
		}
		return $disable;
	}

	public function switch_boxes() {

		remove_meta_box(
			'slugdiv',
			'interior_part',
			'normal'
		);

		remove_meta_box(
			'pageparentdiv',
			'interior_part',
			'side'
		);

	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}

Admin_Interior_part::instance();