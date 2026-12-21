<?php
namespace HomeViet;

class Admin_Segment {

	private static $instance = null;


	private function __construct() {
		if(is_admin()) {

			add_action( 'admin_enqueue_scripts', [$this, 'enqueue_scripts'] );

			add_action( 'created_segment', [$this, 'auto_slug'] );

			add_filter('manage_edit-segment_columns', [$this, 'custom_column_header']);
			//add_filter('manage_segment_custom_column', [$this, 'custom_column_value'], 10, 3);
			
		}
	}

	public function custom_column_value($value, $column_name, $term_id) {

	}

	public function custom_column_header($columns) {
		// if(isset($columns['name'])) {
		// 	$columns['name'] = 'Tên nhóm';
		// }
		// if(isset($columns['description'])) {
		// 	$columns['description'] = 'Giá trị nhiển thị';
		// }
		if(isset($columns['slug'])) {
			unset($columns['slug']);
		}
		if(isset($columns['posts'])) {
			unset($columns['posts']);
		}
		
		return $columns;
	}

	public function auto_slug($term_id) {
		global $wpdb;
		$wpdb->update( $wpdb->terms, ['slug' => current_time( 'U' )], ['term_id' => $term_id] );
		wp_cache_delete( $term_id, 'terms' );
	}

	public function enqueue_scripts($hook) {
		global $taxonomy;
		if(($hook=='edit-tags.php' || $hook=='term.php') && $taxonomy=='segment') {
			wp_enqueue_style( 'manage-segment', THEME_URI.'/assets/css/manage-segment.css', [], '' );
			wp_enqueue_script('manage-segment', THEME_URI.'/assets/js/manage-segment.js', array('jquery'), '');
		}
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}

Admin_Segment::instance();