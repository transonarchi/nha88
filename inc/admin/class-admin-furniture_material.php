<?php
namespace HomeViet;

class Admin_Furniture_Material {

	private static $instance = null;


	private function __construct() {
		if(is_admin()) {

			add_action( 'admin_enqueue_scripts', [$this, 'enqueue_scripts'] );

			add_action( 'created_furniture_material', [$this, 'auto_slug'] );

			add_filter('manage_edit-furniture_material_columns', [$this, 'custom_column_header']);
			//add_filter('manage_furniture_material_custom_column', [$this, 'custom_column_value'], 10, 3);
			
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
		$wpdb->update( $wpdb->terms, ['slug' => 'material-'.$term_id], ['term_id' => $term_id] );
		wp_cache_delete( $term_id, 'terms' );
	}

	public function enqueue_scripts($hook) {
		global $taxonomy;
		if(($hook=='edit-tags.php' || $hook=='term.php') && $taxonomy=='furniture_material') {
			wp_enqueue_style( 'manage-furniture_material', THEME_URI.'/assets/css/manage-furniture_material.css', [], '' );
			wp_enqueue_script('manage-furniture_material', THEME_URI.'/assets/js/manage-furniture_material.js', array('jquery'), '');
		}
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}

Admin_Furniture_Material::instance();