<?php
namespace HomeViet;

/**
 * 
 */
class Duplicate_Post {
	
	private static $instance = null;

	private function __construct() {
		
		add_action( 'duplicate_post_after_duplicated', [$this, 'duplicate_post_remove_unyson_meta'], 100, 2 );
	}

	public function duplicate_post_remove_unyson_meta($new_id, $post) {
		fw_set_db_post_option($new_id, '_floor_plan_images', '');
		fw_set_db_post_option($new_id, '_design_file', '');
		fw_set_db_post_option($new_id, '_design_file_url', '');
		fw_set_db_post_option($new_id, '_design_file_original_url', '');
		fw_set_db_post_option($new_id, '_pc_folder_path', '');
		fw_set_db_post_option($new_id, '_facebook_image_url', '');
		fw_set_db_post_option($new_id, '_tiktok_image_url', '');
		fw_set_db_post_option($new_id, '_instagram_image_url', '');
		fw_set_db_post_option($new_id, '_x_image_url', '');
		fw_set_db_post_option($new_id, '_pinterest_image_url', '');
		fw_set_db_post_option($new_id, '_youtube_url', '');
		fw_set_db_post_option($new_id, '_facebook_url', '');
		fw_set_db_post_option($new_id, '_tiktok_url', '');
		fw_set_db_post_option($new_id, '_instagram_url', '');
		fw_set_db_post_option($new_id, '_x_url', '');
		fw_set_db_post_option($new_id, '_pinterest_url', '');
		
		fw_set_db_post_option($new_id, 'video_youtube', '');
		fw_set_db_post_option($new_id, 'video_url', '');
		fw_set_db_post_option($new_id, 'video', '');
		fw_set_db_post_option($new_id, 'poster', '');
		fw_set_db_post_option($new_id, 'video_thumbnail', '');
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}

Duplicate_Post::instance();