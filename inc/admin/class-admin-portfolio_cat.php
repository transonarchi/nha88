<?php
namespace HomeViet;

class Admin_Portfolio_Cat {

	private static $instance = null;


	private function __construct() {
		if(is_admin()) {

			add_action( 'admin_enqueue_scripts', [$this, 'enqueue_scripts'] );

			add_action( 'created_portfolio_cat', [$this, 'auto_slug'] );

			add_filter('manage_edit-portfolio_cat_columns', [$this, 'custom_column_header']);
			//add_filter('manage_portfolio_cat_custom_column', [$this, 'custom_column_value'], 10, 3);
			
		}
	}

	public function custom_column_value($value, $column_name, $term_id) {

	}

	public function custom_column_header($columns) {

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
		$wpdb->update( $wpdb->terms, ['slug' => $term_id], ['term_id' => $term_id] );
		wp_cache_delete( $term_id, 'terms' );
	}

	public function enqueue_scripts($hook) {
		global $taxonomy;
		if(($hook=='edit-tags.php' || $hook=='term.php') && $taxonomy=='portfolio_cat') {
			wp_enqueue_style( 'manage-portfolio_cat', THEME_URI.'/assets/css/manage-portfolio_cat.css', [], '' );
			//wp_enqueue_script('manage-portfolio_cat', THEME_URI.'/assets/js/manage-portfolio_cat.js', array('jquery'), '');
		}
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}

Admin_Portfolio_Cat::instance();