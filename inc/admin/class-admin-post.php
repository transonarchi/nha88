<?php
namespace HomeViet;

class Admin_Post {

	private static $instance = null;

	private function __construct() {

		if(is_admin()) {
			
			add_action( 'admin_enqueue_scripts', [$this, 'enqueue_scripts'] );
			
			//add_action( 'admin_print_scripts', [$this,'admin_print_head_scripts'] );
			
			add_action( 'admin_print_styles-edit.php', array($this,'admin_edit_styles') );
			add_action( 'admin_print_footer_scripts-edit.php', array($this,'admin_edit_footer_scripts') );

			add_action( 'admin_print_styles-post.php', [$this,'admin_head_post_styles'] );
			add_action( 'admin_print_styles-post-new.php', [$this,'admin_head_post_styles'] );

			add_action( 'admin_print_footer_scripts-post.php', [$this,'admin_footer_post_scripts'] );
			add_action( 'admin_print_footer_scripts-post-new.php', [$this,'admin_footer_post_scripts'] );

			add_action( 'save_post', array($this, 'ajax_save_post'), 999999, 2 );

			add_action( 'manage_post_posts_custom_column', [ $this, 'custom_columns_value' ], 2, 2 );
			add_filter( 'manage_post_posts_columns', [ $this, 'add_custom_columns_header' ] );

			add_action( 'save_post', [$this, 'save_post_15'], 15, 3 );
			
			add_filter( 'admin_notices', [$this, 'admin_notice'] );

			add_action( 'add_meta_boxes', [$this, 'switch_boxes'] );

			add_filter( 'disable_months_dropdown', [$this, 'disable_months_dropdown'], 10, 2 );

			// add_filter( 'bulk_actions-edit-post', [$this, 'register_custom_bulk_actions'] );
			// add_filter( 'handle_bulk_actions-edit-post', [$this, 'custom_bulk_action_handler'], 10, 3 );

			// add_filter( 'disable_categories_dropdown', '__return_true' );

			add_action( 'post_submitbox_misc_actions', [$this, 'custom_search_suggestion'] );

			add_action( 'wp_ajax_change_allow_order', [$this, 'ajax_change_allow_order'] );
			add_action( 'wp_ajax_change_allow_premium_order', [$this, 'ajax_change_allow_premium_order'] );
			add_action( 'wp_ajax_change_footer_content', [$this, 'ajax_change_footer_content'] );

			add_action( 'wp_ajax_change_breadth', [$this, 'ajax_change_breadth'] );
			add_action( 'wp_ajax_change_length', [$this, 'ajax_change_length'] );
			add_action( 'wp_ajax_change_area_1', [$this, 'ajax_change_area_1'] );
			add_action( 'wp_ajax_change_floors', [$this, 'ajax_change_floors'] );

			add_action( 'wp_ajax_admin_change_fb_publish_date', [$this, 'ajax_admin_change_fb_publish_date'] );

			add_action( 'wp_ajax_change_display_design_price', [$this, 'ajax_change_display_design_price'] );
			add_action( 'wp_ajax_change_display_value', [$this, 'ajax_change_display_value'] );
			add_action( 'wp_ajax_change_use_general_price', [$this, 'ajax_change_use_general_price'] );
			add_action( 'wp_ajax_change_price', [$this, 'ajax_change_price'] );
			add_action( 'wp_ajax_change_total_factor', [$this, 'ajax_change_total_factor'] );

			add_action( 'wp_ajax_change_featured', [$this, 'ajax_change_featured'] );

			//add_action( 'wp_ajax_change_views', [$this, 'ajax_change_views'] );
			add_action( 'wp_ajax_change_design_file_original_url', [$this, 'ajax_change_design_file_original_url'] );
			add_action( 'wp_ajax_change_pc_folder_path', [$this, 'ajax_change_pc_folder_path'] );

			add_action( 'wp_ajax_change_apply_menu', [$this, 'ajax_change_apply_menu'] );
			add_action( 'wp_ajax_change_apply_menu_2', [$this, 'ajax_change_apply_menu_2'] );

			add_filter( 'manage_edit-post_sortable_columns', [$this, 'custom_column_sortable'] );
			add_action( 'pre_get_posts', [$this, 'sort_query'] );

			add_action( 'restrict_manage_posts', [$this, 'filter_post_by_taxonomy'] );

			add_filter( 'parse_query', [$this, 'taxonomy_parse_filter'] );

			//add_action( 'admin_footer', [$this, 'test'] );
		}
		
	}

	public static function ajax_change_apply_menu_2() {
		
		$post_id = absint($_POST['post_id']);

		check_ajax_referer('quick_edit_'.$post_id, 'nonce');

		if(!current_user_can('edit_posts')){
			wp_send_json_error('Bạn không có quyền.');
		}

		if(!$post_id){
			wp_send_json_error('Thiếu ID bài viết.');
		}

		$menu = isset($_POST['menu']) ? absint($_POST['menu']) : 0;
		$menu = ($menu) ? [$menu] : [];

		fw_set_db_post_option($post_id, 'apply_menu_2', $menu);

		wp_send_json_success();
	}

	public static function ajax_change_apply_menu() {
		
		$post_id = absint($_POST['post_id']);

		check_ajax_referer('quick_edit_'.$post_id, 'nonce');

		if(!current_user_can('edit_posts')){
			wp_send_json_error('Bạn không có quyền.');
		}

		if(!$post_id){
			wp_send_json_error('Thiếu ID bài viết.');
		}

		$menu = isset($_POST['menu']) ? absint($_POST['menu']) : 0;
		$menu = ($menu) ? [$menu] : [];

		fw_set_db_post_option($post_id, 'apply_menu', $menu);

		wp_send_json_success();
	}


	public static function ajax_change_pc_folder_path() {
		
		$post_id = absint($_POST['post_id']);

		check_ajax_referer('quick_edit_'.$post_id, 'nonce');

		if(!current_user_can('edit_posts')){
			wp_send_json_error('Bạn không có quyền.');
		}

		if(!$post_id){
			wp_send_json_error('Thiếu ID bài viết.');
		}

		$pc_folder_path = isset($_POST['pc_folder_path']) ? wp_unslash($_POST['pc_folder_path']) : '';

		fw_set_db_post_option($post_id, '_pc_folder_path', $pc_folder_path);

		wp_send_json_success();
	}

	public static function ajax_change_design_file_original_url() {
		
		$post_id = absint($_POST['post_id']);

		check_ajax_referer('quick_edit_'.$post_id, 'nonce');

		if(!current_user_can('edit_posts')){
			wp_send_json_error('Bạn không có quyền.');
		}

		if(!$post_id){
			wp_send_json_error('Thiếu ID bài viết.');
		}

		$design_file_original_url = isset($_POST['design_file_original_url']) ? sanitize_url( $_POST['design_file_original_url'] ) : '';

		fw_set_db_post_option($post_id, '_design_file_original_url', $design_file_original_url);

		wp_send_json_success();
	}

	public static function ajax_change_views() {
		
		$post_id = absint($_POST['post_id']);

		check_ajax_referer('quick_edit_'.$post_id, 'nonce');

		if(!current_user_can('edit_posts')){
			wp_send_json_error('Bạn không có quyền.');
		}

		if(!$post_id){
			wp_send_json_error('Thiếu ID bài viết.');
		}

		$views = isset($_POST['views']) ? sanitize_text_field( $_POST['views'] ) : '';
		if($views!='') $views = intval($views);

		fw_set_db_post_option($post_id, 'views', $views);

		wp_send_json_success();
	}

	public function taxonomy_parse_filter( $query ) {
		//modify the query only if it admin and main query.
		if( !(is_admin() AND $query->is_main_query()) ){ 
			return $query;
		}

		$post_type = isset($_GET['post_type']) ? $_GET['post_type'] : '';
	
		if($post_type=='post') {
			$tax_query = [];

			$loc = isset($_GET['loc']) ? intval($_GET['loc']) : 0;
			if($loc!=0) {
				$tax_query['loc'] = ['taxonomy' => 'location'];
				if($loc>0) {
					$tax_query['loc']['field'] = 'term_id';
					$tax_query['loc']['terms'] = $loc;
				} else {
					$tax_query['loc']['operator'] = 'NOT EXISTS';
				}

			}

			$stl = isset($_GET['stl']) ? intval($_GET['stl']) : 0;
			if($stl!=0) {
				$tax_query['stl'] = ['taxonomy' => 'exterior_style'];
				if($stl>0) {
					$tax_query['stl']['field'] = 'term_id';
					$tax_query['stl']['terms'] = $stl;
				} else {
					$tax_query['stl']['operator'] = 'NOT EXISTS';
				}

			}
			
			if(!empty($tax_query)) {
				$query->set('tax_query', $tax_query);
			}
		}

		return $query;
	}

	public function filter_post_by_taxonomy($post_type) {
		
		if ($post_type == 'post') {
			wp_dropdown_categories(array(
				'show_option_all' => '- Phong cách -',
				'show_option_none' => '- Chưa có -',
				'taxonomy'        => 'exterior_style',
				'name'            => 'stl',
				'orderby'         => 'name',
				'selected'        => isset($_GET['stl']) ? intval($_GET['stl']) : 0,
				'show_count'      => true,
				'hide_empty'      => true,
				'value_field'	  => 'term_id'
			));

			wp_dropdown_categories(array(
				'show_option_all' => '- Địa điểm -',
				'show_option_none' => '- Chưa có -',
				'taxonomy'        => 'location',
				'name'            => 'loc',
				'orderby'         => 'name',
				'selected'        => isset($_GET['loc']) ? intval($_GET['loc']) : 0,
				'show_count'      => true,
				'hide_empty'      => true,
				'value_field'	  => 'term_id'
			));

		};
	}

	public function test() {
		global $wp_query;

		debug($wp_query->request);
	}

	public function custom_search_suggestion($post) {
		if($post->post_type=='seo_post') {
			$value = get_post_meta($post->ID, '_search_suggested', true);

			echo '<div class="misc-pub-section misc-pub-search_suggested" style="border-top:1px solid #dcdcde;">
			<span>'
			. '<label><input type="checkbox"' . (!empty($value) ? ' checked="checked" ' : null) . 'value="1" name="_search_suggested" /> Gợi ý tìm kiếm sẵn</label>'
			.'</span></div>';
		}
	}

	public function sort_views_posts_clauses($clauses, $query) {
		global $wpdb;

		//debug_log($clauses);
		if(class_exists('WP_Statistics')) {
			$table_join = \WP_STATISTICS\DB::table('pages');

			$clauses['join'] .= "LEFT JOIN {$table_join} ON({$wpdb->posts}.ID={$table_join}.id)";
			$clauses['groupby'] .= "{$wpdb->posts}.ID";
			$clauses['fields'] .= ", SUM({$table_join}.count) as views";
			$clauses['orderby'] = "views {$query->get('order')}";
		}

		return $clauses;
	}

	public function sort_query($query) {
		if (!is_admin() || !$query->is_main_query()) {
			return;
		}

		if ($query->get('orderby') == 'views') {
			add_filter( 'posts_clauses', [$this, 'sort_views_posts_clauses'], 10, 2 );
		} elseif ($query->get('orderby') == 'order_count') {
			$query->set('meta_key','_order_count');
			$query->set('orderby',['meta_value_num' => $query->get('order'), 'date'=>'DESC']);
		}
	}

	public function custom_column_sortable($sortable_columns) {
		if(class_exists('WP_Statistics')) {
			$sortable_columns['views'] = ['views', true];
		}

		$sortable_columns['order_count'] = ['order_count', true];

		return $sortable_columns;
	}

	public function ajax_change_featured() {
		$post_id = isset($_POST['id']) ? absint($_POST['id']) : 0;
		$featured = isset($_POST['featured']) ? sanitize_key($_POST['featured']) : '';

		if($featured !== 'yes') $featured = 'no';

		if( check_ajax_referer('quick_edit_'.$post_id, 'nonce', false) && current_user_can('edit_post', $post_id) ) {
			update_post_meta($post_id, '_featured', $featured);
		}

		$response = false;
		$featured = get_post_meta($post_id, '_featured', true);
		if($featured == 'yes') $response = true;

		wp_send_json($response);
	}

	public function ajax_change_use_general_price() {
		$post_id = isset($_POST['id']) ? absint($_POST['id']) : 0;
		$use_general_price = isset($_POST['use_general_price']) ? sanitize_key($_POST['use_general_price']) : '';

		if($use_general_price !== 'yes') $use_general_price = 'no';

		if( check_ajax_referer('quick_edit_'.$post_id, 'nonce', false) && current_user_can('edit_post', $post_id) ) {
			update_post_meta($post_id, '_use_general_price', $use_general_price);
		}

		$response = false;
		$use_general_price = get_post_meta($post_id, '_use_general_price', true);
		if($use_general_price == 'yes') $response = true;

		wp_send_json($response);
	}

	public function ajax_change_display_value() {
		$post_id = isset($_POST['id']) ? absint($_POST['id']) : 0;
		$display_value = isset($_POST['display_value']) ? sanitize_key($_POST['display_value']) : '';
		$response = false;

		if(in_array($display_value,['no', 'show', 'hide']) && check_ajax_referer('quick_edit_'.$post_id, 'nonce', false) && current_user_can('edit_post', $post_id)) {
			fw_set_db_post_option($post_id, 'display_value', $display_value);
			$response = true;
		}

		wp_send_json($response);
		
	}

	public function ajax_change_display_design_price() {
		$post_id = isset($_POST['id']) ? absint($_POST['id']) : 0;
		$display_design_price = isset($_POST['display_design_price']) ? sanitize_key($_POST['display_design_price']) : '';

		if($display_design_price !== 'yes') $display_design_price = 'no';

		if( check_ajax_referer('quick_edit_'.$post_id, 'nonce', false) && current_user_can('edit_post', $post_id) ) {
			fw_set_db_post_option($post_id, 'display_design_price', $display_design_price);
		}

		$response = false;
		$display_design_price = fw_get_db_post_option($post_id, 'display_design_price', 'yes');
		if($display_design_price == 'yes') $response = true;

		wp_send_json($response);
	}

	public function ajax_change_total_factor() {
		$post_id = isset($_POST['id']) ? absint($_POST['id']) : 0;
		$total_factor = isset($_POST['total_factor']) ? sanitize_text_field($_POST['total_factor']) : '';

		if( check_ajax_referer('quick_edit_'.$post_id, 'nonce', false) && current_user_can('edit_post', $post_id) ) {
			update_post_meta($post_id, '_total_factor', $total_factor);
		}

		$response = get_post_meta($post_id, '_total_factor', true);
		
		wp_send_json($response);

	}

	public function ajax_change_price() {
		$post_id = isset($_POST['id']) ? absint($_POST['id']) : 0;
		$price = isset($_POST['price']) ? sanitize_text_field($_POST['price']) : '';

		if( check_ajax_referer('quick_edit_'.$post_id, 'nonce', false) && current_user_can('edit_post', $post_id) ) {
			update_post_meta($post_id, '_price', $price);
		}

		$response = get_post_meta($post_id, '_price', true);
		
		wp_send_json($response);

	}

	public function ajax_change_floors() {
		$post_id = isset($_POST['id']) ? absint($_POST['id']) : 0;
		$floors = isset($_POST['floors']) ? sanitize_text_field($_POST['floors']) : '';

		if($floors!='') $floors = floatval($floors);

		if( check_ajax_referer('quick_edit_'.$post_id, 'nonce', false) && current_user_can('edit_post', $post_id) ) {
			update_post_meta($post_id, '_floors', $floors);
		}

		$response = get_post_meta($post_id, '_floors', true);
		
		wp_send_json($response);

	}

	public function ajax_change_area_1() {
		$post_id = isset($_POST['id']) ? absint($_POST['id']) : 0;
		$area_1 = isset($_POST['area_1']) ? sanitize_text_field($_POST['area_1']) : '';

		if($area_1!='') $area_1 = floatval($area_1);

		if( check_ajax_referer('quick_edit_'.$post_id, 'nonce', false) && current_user_can('edit_post', $post_id) ) {
			update_post_meta($post_id, '_area_1', $area_1);
		}

		$response = get_post_meta($post_id, '_area_1', true);
		
		wp_send_json($response);

	}

	public function ajax_admin_change_fb_publish_date() {
		$post_id = isset($_POST['id']) ? absint($_POST['id']) : 0;
		$fb_publish_date = isset($_POST['fb_publish_date']) ? sanitize_text_field($_POST['fb_publish_date']) : '';

		if( check_ajax_referer('quick_edit_'.$post_id, 'nonce', false) && current_user_can('edit_post', $post_id) ) {
			update_post_meta($post_id, '_fb_publish_date', $fb_publish_date);
		}

		$response = get_post_meta($post_id, '_fb_publish_date', true);
		
		wp_send_json($response);

	}

	public function ajax_change_length() {
		$post_id = isset($_POST['id']) ? absint($_POST['id']) : 0;
		$length = isset($_POST['length']) ? sanitize_text_field($_POST['length']) : '';

		if($length!='') $length = floatval($length);

		if( check_ajax_referer('quick_edit_'.$post_id, 'nonce', false) && current_user_can('edit_post', $post_id) ) {
			update_post_meta($post_id, '_length', $length);
		}

		$response = get_post_meta($post_id, '_length', true);
		
		wp_send_json($response);

	}

	public function ajax_change_breadth() {
		$post_id = isset($_POST['id']) ? absint($_POST['id']) : 0;
		$breadth = isset($_POST['breadth']) ? sanitize_text_field($_POST['breadth']) : '';

		if($breadth!='') $breadth = floatval($breadth);

		if( check_ajax_referer('quick_edit_'.$post_id, 'nonce', false) && current_user_can('edit_post', $post_id) ) {
			update_post_meta($post_id, '_breadth', $breadth);
		}

		$response = get_post_meta($post_id, '_breadth', true);
		
		wp_send_json($response);

	}

	public function ajax_change_allow_premium_order() {
		$post_id = isset($_POST['id']) ? absint($_POST['id']) : 0;
		$allow_premium_order = isset($_POST['allow_premium_order']) ? sanitize_key($_POST['allow_premium_order']) : '';

		if($allow_premium_order !== 'yes') $allow_premium_order = 'no';

		if( check_ajax_referer('quick_edit_'.$post_id, 'nonce', false) && current_user_can('edit_post', $post_id) ) {
			update_post_meta($post_id, '_allow_premium_order', $allow_premium_order);
		}

		$response = false;
		$allow_premium_order = get_post_meta($post_id, '_allow_premium_order', true);
		if($allow_premium_order == 'yes') $response = true;

		wp_send_json($response);
	}

	public function ajax_change_allow_order() {
		$post_id = isset($_POST['id']) ? absint($_POST['id']) : 0;
		$allow_order = isset($_POST['allow_order']) ? sanitize_key($_POST['allow_order']) : '';

		if($allow_order !== 'yes') $allow_order = 'no';

		if( check_ajax_referer('quick_edit_'.$post_id, 'nonce', false) && current_user_can('edit_post', $post_id) ) {
			update_post_meta($post_id, '_allow_order', $allow_order);
		}

		$response = false;
		$allow_order = get_post_meta($post_id, '_allow_order', true);
		if($allow_order == 'yes') $response = true;

		wp_send_json($response);
	}

	public function ajax_change_footer_content() {
		$post_id = isset($_POST['id']) ? absint($_POST['id']) : 0;
		$footer_content = isset($_POST['footer_content']) ? sanitize_key($_POST['footer_content']) : '';

		if($footer_content !== 'yes') $footer_content = 'no';

		if( check_ajax_referer('quick_edit_'.$post_id, 'nonce', false) && current_user_can('edit_post', $post_id) ) {
			update_post_meta($post_id, '_footer_content', $footer_content);
		}

		$response = false;
		$footer_content = get_post_meta($post_id, '_footer_content', true);
		if($footer_content == 'yes') $response = true;

		wp_send_json($response);
	}

	public function custom_bulk_action_handler( $redirect_to, $doaction, $post_ids ) {
		
		if ( $doaction == 'allow_order' || $doaction == 'deny_order' ) {
			if($doaction == 'allow_order') {
				foreach ( $post_ids as $post_id ) {
					update_post_meta($post_id, '_allow_order', 'yes');
				}
			} elseif ($doaction == 'deny_order') {
				foreach ( $post_ids as $post_id ) {
					update_post_meta($post_id, '_allow_order', 'no');
				}
			}
			
			$redirect_to = add_query_arg( 'batps', count( $post_ids ), $redirect_to );
			$redirect_to = add_query_arg( 'act', $doaction, $redirect_to );
		}

		return $redirect_to;
	}

	public function register_custom_bulk_actions($bulk_actions) {

		$bulk_actions['allow_order'] = 'Cho chọn';
		$bulk_actions['deny_order'] = 'Ẩn chọn';

  		return $bulk_actions;
	}

	public function disable_months_dropdown($disable, $post_type) {
		if('post'==$post_type) {
			$disable = true;
		}
		return $disable;
	}

	// public function post_content_editor($post) {
	// 	wp_editor( self::unescape($post->post_content), 'content', [
	// 		'tinymce' => true,
	// 		'textarea_rows' => 15,
	// 	] );
	// }

	public function switch_boxes() {

		remove_meta_box(
			'slugdiv',
			'post',
			'normal'
		);

		remove_meta_box(
			'pageparentdiv',
			'post',
			'side'
		);

		remove_meta_box(
			'tagsdiv-post_tag',
			'post',
			'side'
		);

		remove_meta_box(
            'postexcerpt' // ID
        ,   'post'            // Screen, empty to support all post types
        ,   'normal'      // Context
        );

        add_meta_box(
            'postexcerpt2'     // Reusing just 'postexcerpt' doesn't work.
        ,   __( 'Excerpt' )    // Title
        ,   array ( $this, 'postexcerpt2' ) // Display function
        ,   'post'              // Screen, we use all screens with meta boxes.
        ,   'normal'          // Context
        ,   'core'            // Priority
        );
	}

	public function postexcerpt2( $post ) {
    ?>
        <label class="screen-reader-text" for="excerpt"><?php
        _e( 'Excerpt' )
        ?></label>
        <?php
        // We use the default name, 'excerpt', so we don’t have to care about
        // saving, other filters etc.
        wp_editor(
            self::unescape( $post->post_excerpt ),
            'excerpt',
            array (
	            'textarea_rows' => 15,
	            'media_buttons' => false,
	            'teeny'         => false,
	            'tinymce'       => true
            )
        );
    }

	public static function unescape( $str ) {
		return html_entity_decode( $str, ENT_QUOTES, 'UTF-8' );
	}

	public function admin_notice() {
		global $post, $pagenow;

		// Don't show an initial warning on a new post.
		if ( 'post.php' !== $pagenow ) {
			return;
		}

		if ( ! empty( $_REQUEST['batps'] ) ) {
			$count = intval( $_REQUEST['batps'] );
			$act = isset( $_REQUEST['act'] ) ? sanitize_key( $_REQUEST['act'] ) : '';
			switch ($act) {

				case 'allow_order':
				case 'deny_order':
					echo '<div id="message" class="updated fade"><p>'.(($act=='allow_order')?'&#x22;Cho chọn&#x22;':'&#x22;Ẩn chọn&#x22;').' cho <strong>' . $count . '</strong> bài viết.</p></div>';
					break;

			}
			
		}

		// Show no warning, when the title is empty.
		if ( empty( $post->post_title ) ) {
			return;
		}


	}

	public function save_post_15($post_id, $post, $update) {

		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
		
		if ( wp_is_post_revision( $post_id ) ) return;

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
    	
    	if($post->post_type === 'seo_post' && isset($_POST['_search_suggested'])) {
    		update_post_meta($post_id, '_search_suggested', $_POST['_search_suggested']);
    	}

		if(!$update) {
			global $wpdb;
			$wpdb->update( $wpdb->posts, ['post_name' => date('Ymd-His', strtotime($post->post_date))], ['ID' => $post_id] );
			
			wp_cache_delete( $post_id, 'posts' );
		}

	}

	public function ajax_save_post($post_id, $post) {
		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

		if ( wp_is_post_revision( $post_id ) ) {
        	return;
        }
    	
		if($post->post_type === 'post' || $post->post_type === 'page' || $post->post_type === 'seo_post') {
			
			if(isset($_POST['ajax_save_post']) && intval($_POST['ajax_save_post']) === 1){
				wp_send_json_success( null, 200 );
			}
		}
		return $post_id;
	}

	public function enqueue_scripts($hook) {
		if($hook=='edit.php') {
			//add_thickbox();
			wp_enqueue_script('jquery-input-number', THEME_URI.'/libs/jquery-input-number/jquery-input-number.js', array('jquery'), '', false);
		}

	}

	public function admin_print_head_scripts() {
		?>
		<script type="text/javascript">
			
		</script>
		<?php
		
	}

	public function admin_edit_styles() {
		global $post_type;
		?>
		<style type="text/css">
			
			<?php if($post_type=='post'): ?>
			.column-title {
				width: 250px;
			}
			.costs.column-costs label,
			.dimensions.column-dimensions label {
				display: flex;
				align-items: center;
				margin-bottom: 3px;
			}
			.costs.column-costs label span,
			.dimensions.column-dimensions label span {
				display: block;
			}
			.dimensions.column-dimensions label span:first-child {
				width: 65px;
			}
			.costs.column-costs label span:first-child {
				width: 80px;
			}
			.costs.column-costs label span.ultimate {
				padding: 5px;
				font-weight: bold;
				border-radius: 3px;
			}
			.costs.column-costs input,
			.dimensions.column-dimensions input {
				width: 80px;
				padding-right: 0;
			}
			.code.column-code input,
			.price.column-price input {
				max-width: 90%;
				padding-right: 0;
			}
			<?php endif; ?>
		</style>
		<?php
	}

	public function admin_edit_footer_scripts() {
		global $post_type;
		?>
		<script type="text/javascript">
			jQuery(function($){
				let post_type = '<?=$post_type?>';
				if(post_type=='post') {
					$(document).on('click', '.row-actions .editinline', function(e){
						let _this = $(this),
							tr = _this.parents('tr'),
							id = tr.find('input[name="post[]"]').val();

						setTimeout(function(){
							$('body').find('tr#edit-'+id).find('input[name="post_name"]').attr('readonly', true);

							let $category_checklist = $('body').find('tr#edit-'+id).find('ul.category-checklist');
							$('<span class="input-text-wrap"><input class="find-list-category" type="text" placeholder="Tìm..."></span>').insertBefore($category_checklist);

							let $location_checklist = $('body').find('tr#edit-'+id).find('ul.location-checklist');
							$('<span class="input-text-wrap"><input class="find-list-location" type="text" placeholder="Tìm..."></span>').insertBefore($location_checklist);
						}, 100);
					});

					$(document).on('keyup change', 'input.find-list-category', function(e){
						let that = $(this),
							s = that.val().toLowerCase();
						$('ul.category-checklist li').filter(function() {
							$(this).toggle($(this).text().toLowerCase().indexOf(s) > -1);
						});
					});

					$(document).on('keyup change', 'input.find-list-location', function(e){
						let that = $(this),
							s = that.val().toLowerCase();
						$('ul.location-checklist li').filter(function() {
							$(this).toggle($(this).text().toLowerCase().indexOf(s) > -1);
						});
					});

					$('.change_featured').on('click', function(e){
						let _this = $(this), id = _this.data('id'), nonce = _this.data('nonce'), featured = (_this.prop('checked'))?'yes':'no';
						$.ajax({
							url: ajaxurl,
							type: 'post',
							dataType: 'json',
							data: {id: id, nonce: nonce, action:'change_featured', featured: featured},
							beforeSend: function() {
								_this.prop('disabled', true);
							},
							success: function(response) {
								if(response) {
									_this.prop('checked', true);
								} else {
									_this.prop('checked', false);
								}
							},
							complete: function() {
								_this.prop('disabled', false);
							}
						});
					});

					$('.change_allow_order').on('click', function(e){
						let _this = $(this), id = _this.data('id'), nonce = _this.data('nonce'), allow_order = (_this.prop('checked'))?'yes':'no';
						_this.prop('disabled', true);
						$.ajax({
							url: ajaxurl,
							type: 'post',
							dataType: 'json',
							data: {id: id, nonce: nonce, action:'change_allow_order', allow_order: allow_order},
							beforeSend: function() {
								
							},
							success: function(response) {
								if(response) {
									_this.prop('checked', true);
								} else {
									_this.prop('checked', false);
								}
							},
							complete: function() {
								_this.prop('disabled', false);
							}
						});
					});

					$('.change_allow_premium_order').on('click', function(e){
						let _this = $(this), id = _this.data('id'), nonce = _this.data('nonce'), allow_premium_order = (_this.prop('checked'))?'yes':'no';
						_this.prop('disabled', true);
						$.ajax({
							url: ajaxurl,
							type: 'post',
							dataType: 'json',
							data: {id: id, nonce: nonce, action:'change_allow_premium_order', allow_premium_order: allow_premium_order},
							beforeSend: function() {
								
							},
							success: function(response) {
								if(response) {
									_this.prop('checked', true);
								} else {
									_this.prop('checked', false);
								}
							},
							complete: function() {
								_this.prop('disabled', false);
							}
						});
					});

					$('.change_footer_content').on('click', function(e){
						let _this = $(this), id = _this.data('id'), nonce = _this.data('nonce'), footer_content = (_this.prop('checked'))?'yes':'no';
						$.ajax({
							url: ajaxurl,
							type: 'post',
							dataType: 'json',
							data: {id: id, nonce: nonce, action:'change_footer_content', footer_content: footer_content},
							beforeSend: function() {
								_this.prop('disabled', true);
							},
							success: function(response) {
								if(response) {
									_this.prop('checked', true);
								} else {
									_this.prop('checked', false);
								}
							},
							complete: function() {
								_this.prop('disabled', false);
							}
						});
					});

					$('.change_use_general_price').on('click', function(e){
						let _this = $(this), id = _this.data('id'), nonce = _this.data('nonce'), use_general_price = (_this.prop('checked'))?'yes':'no';
						$.ajax({
							url: ajaxurl,
							type: 'post',
							dataType: 'json',
							data: {id: id, nonce: nonce, action:'change_use_general_price', use_general_price: use_general_price},
							beforeSend: function() {
								_this.prop('disabled', true);
							},
							success: function(response) {
								if(response) {
									_this.prop('checked', true);
								} else {
									_this.prop('checked', false);
								}
							},
							complete: function() {
								_this.prop('disabled', false);
							}
						});
					});

					$('.change_display_design_price').on('click', function(e){
						let _this = $(this), id = _this.data('id'), nonce = _this.data('nonce'), display_design_price = (_this.prop('checked'))?'yes':'no';
						$.ajax({
							url: ajaxurl,
							type: 'post',
							dataType: 'json',
							data: {id: id, nonce: nonce, action:'change_display_design_price', display_design_price: display_design_price},
							beforeSend: function() {
								_this.prop('disabled', true);
							},
							success: function(response) {
								if(response) {
									_this.prop('checked', true);
								} else {
									_this.prop('checked', false);
								}
							},
							complete: function() {
								_this.prop('disabled', false);
							}
						});
					});

					$('.quick-edit-field._breadth').on('change', function(e){
						let _this = $(this), id = _this.data('id'), nonce = _this.data('nonce'), breadth = _this.val();
						$.ajax({
							url: ajaxurl,
							type: 'post',
							dataType: 'json',
							data: {id: id, nonce: nonce, action:'change_breadth', breadth: breadth},
							beforeSend: function() {
								_this.prop('disabled', true);
							},
							success: function(response) {
								//console.log(response);
								_this.val(response);
							},
							complete: function() {
								_this.prop('disabled', false);
							}
						});
					});

					$('.quick-edit-field._floors').on('change', function(e){
						let _this = $(this), id = _this.data('id'), nonce = _this.data('nonce'), floors = _this.val();
						$.ajax({
							url: ajaxurl,
							type: 'post',
							dataType: 'json',
							data: {id: id, nonce: nonce, action:'change_floors', floors: floors},
							beforeSend: function() {
								_this.prop('disabled', true);
							},
							success: function(response) {
								//console.log(response);
								_this.val(response);
							},
							complete: function() {
								_this.prop('disabled', false);
							}
						});
					});

					$('.quick-edit-field._area_1').on('change', function(e){
						let _this = $(this), id = _this.data('id'), nonce = _this.data('nonce'), area_1 = _this.val();
						$.ajax({
							url: ajaxurl,
							type: 'post',
							dataType: 'json',
							data: {id: id, nonce: nonce, action:'change_area_1', area_1: area_1},
							beforeSend: function() {
								_this.prop('disabled', true);
							},
							success: function(response) {
								//console.log(response);
								_this.val(response);
							},
							complete: function() {
								_this.prop('disabled', false);
							}
						});
					});

					$('.quick-edit-field._length').on('change', function(e){
						let _this = $(this), id = _this.data('id'), nonce = _this.data('nonce'), length = _this.val();
						$.ajax({
							url: ajaxurl,
							type: 'post',
							dataType: 'json',
							data: {id: id, nonce: nonce, action:'change_length', length: length},
							beforeSend: function() {
								_this.prop('disabled', true);
							},
							success: function(response) {
								//console.log(response);
								_this.val(response);
							},
							complete: function() {
								_this.prop('disabled', false);
							}
						});
					});

					$('.quick-edit-field._price').on('change', function(e){
						let _this = $(this), id = _this.data('id'), nonce = _this.data('nonce'), price = _this.val();
						$.ajax({
							url: ajaxurl,
							type: 'post',
							dataType: 'json',
							data: {id: id, nonce: nonce, action:'change_price', price: price},
							beforeSend: function() {
								_this.prop('disabled', true);
							},
							success: function(response) {
								//console.log(response);
								_this.val(response);
							},
							complete: function() {
								_this.prop('disabled', false);
							}
						});
					});

					$('.quick-edit-field._total_factor').on('change', function(e){
						let _this = $(this), id = _this.data('id'), nonce = _this.data('nonce'), total_factor = _this.val();
						$.ajax({
							url: ajaxurl,
							type: 'post',
							dataType: 'json',
							data: {id: id, nonce: nonce, action:'change_total_factor', total_factor: total_factor},
							beforeSend: function() {
								_this.prop('disabled', true);
							},
							success: function(response) {
								//console.log(response);
								_this.val(response);
							},
							complete: function() {
								_this.prop('disabled', false);
							}
						});
					});

					$('.quick-edit-field._fb_publish_date').on('change', function(e){
						let _this = $(this), id = _this.data('id'), nonce = _this.data('nonce'), fb_publish_date = _this.val();
						$.ajax({
							url: ajaxurl,
							type: 'post',
							dataType: 'json',
							data: {id: id, nonce: nonce, action:'admin_change_fb_publish_date', fb_publish_date: fb_publish_date},
							beforeSend: function() {
								_this.prop('disabled', true);
							},
							success: function(response) {
								_this.val(response);
							},
							error: function(){
								_this.val(_this.data('backup'));
							},
							complete: function() {
								_this.prop('disabled', false);
							}
						});
					});

					$('.change_display_value').on('click', function(e){
						let _this = $(this),
							id = _this.data('id'),
							nonce = _this.data('nonce'),
							display_value = _this.val(),
							$radios = $('input[data-name="'+_this.data('name')+'"]'),
							$backup = $('input[data-name="'+_this.data('name')+'"][value="'+_this.data('backup')+'"]');

						$radios.prop('checked', false);
						_this.prop('checked', true);
						
						$.ajax({
							url: ajaxurl,
							type: 'post',
							dataType: 'json',
							data: {id: id, nonce: nonce, action:'change_display_value', display_value: display_value},
							beforeSend: function() {
								_this.prop('disabled', true);
							},
							success: function(response) {
								//console.log(response);
								if(response==false) {
									$radios.prop('checked', false);
									$backup.prop('checked', true);
								}
							},
							complete: function() {
								_this.prop('disabled', false);
							}
						});
					});

					$(document).on('change', '.design_file_original_url', function(e){
						e.preventDefault();
						var $input = $(this);
						var postId = $input.data('postid');
						var design_file_original_url = $input.val();

						$input.prop('disabled', true);

						$.ajax({
							url: ajaxurl,
							type: 'POST',
							data: {
								action: 'change_design_file_original_url',
								nonce: $input.data('nonce'),
								post_id: postId,
								design_file_original_url: design_file_original_url
							},
							success: function(response){
								if(!response.success){
								alert('Lỗi: ' + response.data);
								}
							},
							error: function(){
								$input.val($input.data('backup'));
								alert('Lỗi khi gửi AJAX.');
							},
							complete: function() {
								$input.prop('disabled', false);
							}
						});
					});

					$(document).on('change', '.pc_folder_path', function(e){
						e.preventDefault();
						var $input = $(this);
						var postId = $input.data('postid');
						var pc_folder_path = $input.val();

						$input.prop('disabled', true);

						$.ajax({
							url: ajaxurl,
							type: 'POST',
							data: {
								action: 'change_pc_folder_path',
								nonce: $input.data('nonce'),
								post_id: postId,
								pc_folder_path: pc_folder_path
							},
							success: function(response){
								if(!response.success){
								alert('Lỗi: ' + response.data);
								}
							},
							error: function(){
								$input.val($input.data('backup'));
								alert('Lỗi khi gửi AJAX.');
							},
							complete: function() {
								$input.prop('disabled', false);
							}
						});
					});

					$(document).on('change', '.apply_menu', function(e){
						e.preventDefault();
						var $select = $(this);
						var postId = $select.data('postid');
						var menu = $select.val();

						$select.prop('disabled', true);

						$.ajax({
							url: ajaxurl,
							type: 'POST',
							data: {
								action: 'change_apply_menu',
								nonce: $select.data('nonce'),
								post_id: postId,
								menu: menu
							},
							success: function(response){
								if(!response.success){
									alert('Lỗi: ' + response.data);
								}
							},
							error: function(){
								$select.val($select.data('backup'));
								alert('Lỗi khi gửi AJAX.');
							},
							complete: function() {
								$select.prop('disabled', false);
							}
						});
					});

					$(document).on('change', '.apply_menu_2', function(e){
						e.preventDefault();
						var $select = $(this);
						var postId = $select.data('postid');
						var menu = $select.val();

						$select.prop('disabled', true);

						$.ajax({
							url: ajaxurl,
							type: 'POST',
							data: {
								action: 'change_apply_menu_2',
								nonce: $select.data('nonce'),
								post_id: postId,
								menu: menu
							},
							success: function(response){
								if(!response.success){
									alert('Lỗi: ' + response.data);
								}
							},
							error: function(){
								$select.val($select.data('backup'));
								alert('Lỗi khi gửi AJAX.');
							},
							complete: function() {
								$select.prop('disabled', false);
							}
						});
					});
				}
				
			});
		</script>
		<?php

	}

	/**
	 * giá trị các cộng thông tin mởi rộng cho đối tượng(post)
	 */
	public function custom_columns_value( $column, $post_id ) {
		$quick_edit_nonce = wp_create_nonce('quick_edit_'.$post_id);
		$menus = wp_get_nav_menus();

		switch ($column) {

			case 'display_value':
				$display_value = fw_get_db_post_option($post_id, 'display_value', 'no');

				?>
				<p>
					<label><input type="radio" data-name="display_value_<?=$post_id?>" value="no" class="change_display_value" <?php checked( $display_value, 'no', true); ?> data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" data-backup="<?=esc_attr($display_value)?>"> Áp dụng chung</label>
				</p>
				<p>
					<label><input type="radio" data-name="display_value_<?=$post_id?>" value="show" class="change_display_value" <?php checked( $display_value, 'show', true); ?> data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" data-backup="<?=esc_attr($display_value)?>"> Hiển thị</label>
				</p>
				<p>
					<label><input type="radio" data-name="display_value_<?=$post_id?>" value="hide" class="change_display_value" <?php checked( $display_value, 'hide', true); ?> data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" data-backup="<?=esc_attr($display_value)?>"> Ẩn đi</label>
				</p>
				<?php
				break;

			case 'value':
				$_price = absint(get_post_meta($post_id, '_price', true)); //giá đầu tư
				$general_price = absint(get_option('product_price'));
				$_use_general_price = get_post_meta($post_id, '_use_general_price', true);
				$price = ($_use_general_price=='yes') ? $general_price : $_price;

				$_area_1 = floatval(get_post_meta($post_id, '_area_1', true));
				$_floors = floatval(get_post_meta($post_id, '_floors', true));
				$area = $_area_1*$_floors;

				$_total_factor = floatval(get_post_meta($post_id, '_total_factor', true));
				if($_total_factor==0) $_total_factor=1;

				$_total_amount = $price * $area * $_total_factor / 1000000; // tỷ

				echo esc_html(number_format($_total_amount, 2, '.', ',').' tỷ');
				break;
			
			case 'tasks':
				$footer_content = get_post_meta($post_id, '_footer_content', 'no');
				$use_general_price = get_post_meta($post_id, '_use_general_price', 'no');
				$display_design_price = fw_get_db_post_option($post_id, 'display_design_price', 'yes');
				?>
				
				<p>
					<label><input type="checkbox" class="change_footer_content" <?php checked( $footer_content, 'yes', true); ?> data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>"> Hiện nội dung dưới cuối?</label>
				</p>
				
				<p>
					<label><input type="checkbox" class="change_use_general_price" <?php checked( $use_general_price, 'yes', true); ?> data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>"> Dùng giá ĐT chung?</label>
				</p>
				<!-- <p>
					<label><input type="checkbox" class="change_display_design_price" <?php checked( $display_design_price, 'yes', true); ?> data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>"> Hiện giá thiết kế?</label>
				</p> -->
				<?php
				break;

			case 'feature':
				
				$featured = fw_get_db_post_option($post_id, '_featured', 'no');
				$allow_order = fw_get_db_post_option($post_id, '_allow_order', 'no');
				$allow_premium_order = fw_get_db_post_option($post_id, '_allow_premium_order', 'no');
				
				?>
				<p>
					<label><input type="checkbox" class="change_featured" <?php checked( $featured, 'yes', true); ?> data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>"> Nổi bật?</label>
				</p>
				<p>
					<label><input type="checkbox" class="change_allow_order" <?php checked( $allow_order, 'yes', true); ?> data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>"> Chọn mẫu?</label>
				</p>
				<p>
					<label><input type="checkbox" class="change_allow_premium_order" <?php checked( $allow_premium_order, 'yes', true); ?> data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>"> Thăm quan?</label>
				</p>
				
				<?php
				break;
			
			case 'dimensions':
				$_breadth = floatval(get_post_meta($post_id, '_breadth', true));
				$_length = floatval(get_post_meta($post_id, '_length', true));
				$_area_1 = floatval(get_post_meta($post_id, '_area_1', true));
				$_floors = floatval(get_post_meta($post_id, '_floors', true));

				if($_breadth==0) $_breadth = '';
				if($_length==0) $_length = '';
				if($_area_1==0) $_area_1 = '';
				if($_floors==0) $_floors = '';
				?>
				<label><span>Mặt tiền:</span><input type="text" class="quick-edit-field _breadth" data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" value="<?=esc_attr($_breadth)?>"><span>m</span></label>
				<label><span>Chiều sâu:</span><input type="text" class="quick-edit-field _length" data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" value="<?=esc_attr($_length)?>"><span>m</span></label>
				<label><span>DT 1 sàn:</span><input type="text" class="quick-edit-field _area_1" data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" value="<?=esc_attr($_area_1)?>"><span>m2</span></label>
				<label><span>Số tầng:</span><input type="text" class="quick-edit-field _floors" data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" value="<?=esc_attr($_floors)?>"></label>
				<?php
				break;
			case 'costs':
				$_price = get_post_meta($post_id, '_price', true);
				$_total_factor = get_post_meta($post_id, '_total_factor', true);

				?>
				<label><span>Giá đầu tư:</span><input type="text" class="quick-edit-field _price" data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" value="<?=esc_attr($_price)?>"><span>k/m2</span></label>
				<label><span>Hệ số đầu tư:</span><input type="text" class="quick-edit-field _total_factor" data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" value="<?=esc_attr($_total_factor)?>"><span></span></label>
				<?php
				break;

			case 'views':
				if(class_exists('WP_Statistics')) {
					echo absint(wp_statistics_pages('total', '', $post_id));
				}
				break;

			case 'ID':
				echo esc_html($post_id);
				break;

			case 'RID':
				echo esc_html(fw_get_db_post_option($post_id, '_ref'));
				break;

			case 'order_count':
				echo absint(get_post_meta( $post_id, '_order_count', true ));
				break;

			case 'fb_publish_date':
				?>
				<input type="text" class="quick-edit-field _fb_publish_date" value="<?=esc_attr(get_post_meta( $post_id, '_fb_publish_date', true ))?>" data-backup="<?=esc_attr(get_post_meta( $post_id, '_fb_publish_date', true ))?>" data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" style="width: 100%;">
				<?php
				break;

			case 'slider':
				$_images = get_post_meta( $post_id, '_images', true );
				if(empty($_images)) {
					echo 'Chưa có ảnh slide';
				}
				break;
			case 'format':
				$video_local = fw_get_db_post_option($post_id, 'video');
				$video_url = fw_get_db_post_option($post_id, 'video_url');
				$video_youtube = fw_get_db_post_option($post_id, 'video_youtube');
				$_images = get_post_meta($post_id, '_images', true);

				if($video_youtube!='' || $video_url!='' || !empty($video_local)) {
					echo 'Video';
				} else if(!empty($_images)) {
					echo 'Slide ảnh';
				} else {
					echo 'Văn bản';
				}
				break;
			case 'add_to_views':
				$views = fw_get_db_post_option($post_id, 'views', '');
				?>
				<input type="number" class="views" data-postid="<?=$post_id?>" value="<?=esc_attr($views)?>" data-backup="<?=esc_attr($views)?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" style="width: 100px;">
				<?php
				break;
			case 'floor_plan':
				$floor_plan_images = fw_get_db_post_option($post_id, '_floor_plan_images', []);
				if($floor_plan_images) {
					foreach ($floor_plan_images as $img) {
						?>
						<p><?=esc_html(basename($img['url']))?></p>
						<?php
					}
				}
				break;
			case 'urls':
				$design_file = fw_get_db_post_option($post_id, '_design_file', '');
				$design_file_url = fw_get_db_post_option($post_id, '_design_file_url', '');
				
				if($design_file) {
					?>
					<p><?=esc_html(basename($design_file['url']))?></p>
					<?php
				}

				if($design_file_url) {
					?>
					<p><?=esc_html($design_file_url)?></p>
					<?php
				}

				$design_file_original_url = fw_get_db_post_option($post_id, '_design_file_original_url', '');
				$pc_folder_path = fw_get_db_post_option($post_id, '_pc_folder_path', '');
				?>
				<p><input type="text" class="large-text design_file_original_url" data-postid="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" data-backup="<?=esc_attr($design_file_original_url)?>" value="<?=esc_attr($design_file_original_url)?>" placeholder="Drive url ảnh gốc"></p>
				<p><input type="text" class="large-text pc_folder_path" data-postid="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" data-backup="<?=esc_attr($pc_folder_path)?>" value="<?=esc_attr($pc_folder_path)?>" placeholder="Đường dẫn thư mục máy tính"></p>
				<?php
				break;
			case 'menu_primary':
				$menu = fw_get_db_post_option($post_id, 'apply_menu');
				$menu = ($menu) ? $menu[0] : 0;
				?>
				<select class="apply_menu" data-postid="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" data-backup="<?=$menu?>">
					<option value="0" <?php selected( $menu, 0); ?>>----</option>
					<?php
					if($menus) {
						foreach ($menus as $key => $value) {
							?>
							<option value="<?=$value->term_id?>" <?php selected( $menu, $value->term_id); ?>><?=esc_html($value->name)?></option>
							<?php
						}
					}
					?>
				</select>
				<?php
				
				break;

			case 'menu_secondary':
				$menu = fw_get_db_post_option($post_id, 'apply_menu_2');
				$menu = ($menu) ? $menu[0] : 0;
				?>
				<select class="apply_menu_2" data-postid="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" data-backup="<?=$menu?>">
					<option value="0" <?php selected( $menu, 0); ?>>----</option>
					<?php
					if($menus) {
						foreach ($menus as $key => $value) {
							?>
							<option value="<?=$value->term_id?>" <?php selected( $menu, $value->term_id); ?>><?=esc_html($value->name)?></option>
							<?php
						}
					}
					?>
				</select>
				<?php
				break;
		}
		
	}

	/**
	 * Tiêu đề các cột thông tin mở rộng cho đối tượng(post)
	 */
	public function add_custom_columns_header( $columns ) {
		
		if(isset($columns['tags'])) {
			unset($columns['tags']);
		}

		// $columns['format'] = 'Loại nội dung';
		$columns['ID'] = 'ID';
		$columns['urls'] = 'URLs';
		$columns['floor_plan'] = 'Mặt bằng';
		// $columns['RID'] = 'RID';
		$columns['fb_publish_date'] = 'Ngày đăng FB';
		$columns['feature'] = 'Đặc tính';
		$columns['dimensions'] = 'Kích thước';
		$columns['costs'] = 'Chi phí';
		$columns['tasks'] = 'Tác vụ';
		$columns['display_value'] = 'Tổng đầu tư';
		$columns['value'] = 'Mức đầu tư';
		// $columns['menu_primary'] = 'Menu trên';
		// $columns['menu_secondary'] = 'Menu dưới';
		

		if(isset($columns['wp-statistics-post-hits'])) {
			$hits = $columns['wp-statistics-post-hits'];
			unset($columns['wp-statistics-post-hits']);
		}

		$columns['add_to_views'] = '+ lượt xem';

		if(isset($hits)) {
			$columns['wp-statistics-post-hits'] = $hits;
		}

		// $columns['order_count'] = 'Lượt gửi sđt';
		// $columns['slider'] = 'Slider';
		
		return $columns;

	}

	public function admin_head_post_styles() {
		global $post_type;
		?>
		<style type="text/css">
			<?php if('post' === $post_type){ ?>
				#edit-slug-box {
					display: none;
				}
			<?php } ?>

			<?php if('post' === $post_type || 'page' === $post_type || 'seo_post' === $post_type){ ?>
				#ajax-save {
					float:right;
					margin-top:-5px;
					margin-right:10px;
				}
			<?php } ?>
		</style>
		<?php
	}

	/**
	 * 
	 */
	public function admin_footer_post_scripts() {
		global $post_type;
		
		if('post' === $post_type || 'page' === $post_type || 'seo_post' === $post_type){
		?>
		<script type="text/javascript">
			let post_type = '<?=$post_type?>';
			(function ($, fwe) {

				function ajax_save() {
					var post_new_status = $('#post_status').val();
					var post_status = $('#original_post_status').val();
					
					var button1 = $('#publish');

					if(post_status!='private' && post_status!=post_new_status) {
						return true;
					}

					var button2 = $('#ajax-save');
					var postURL = '<?=admin_url('post.php')?>';

                    //Collate all post form data
                    var data = $('form#post').serializeArray();

                    //Set a trigger for our save_post action
                    data.push({name:'ajax_save_post', value: 1});
                    
                    var btntext1 = button1.val();
                    
                    var btntext2 = button2.val();
                    button1.val('Đang lưu..').prop( "disabled", true );
                    button2.val('Đang lưu..').prop( "disabled", true );
                    
                    $.ajax({
                    	url:postURL,
                    	type: 'POST',
                    	data:data,
                    	error: function(xhr) {
                    		alert('Lỗi! Thay đổi chưa được lưu.');
                    	},
                    	complete:function(xhr) {
							button1.val(btntext1).prop( "disabled", false );
							button2.val(btntext2).prop( "disabled", false );
                    	}
                    })
                   
					return false;
				}
				
				fwe.on('fw:option-type:builder:init', function (data) {
					var fw_builder_header_tools = $('.fw-builder-header-tools');
					if(fw_builder_header_tools.length>0) {
						fw_builder_header_tools.append('<input type="submit" name="ajax_save" id="ajax-save" class="button button-primary" value="'+($('#publish').attr('name')=='publish'?'Đăng':'Cập nhật')+'">');
					}
				});

				$(document).on('click', '#ajax-save', function(e){
					ajax_save();
					return false;
				});

				<?php if('post' === $post_type) { ?>
					$('<input id="find-categorychecklist" type="text" placeholder="Tìm..." style="width:100%">').insertBefore($('#category-tabs'));
					$(document).on('keyup', '#find-categorychecklist', function(){
						let that = $(this),
							s = that.val().toLowerCase();
						$('#categorychecklist li').filter(function() {
							$(this).toggle($(this).text().toLowerCase().indexOf(s) > -1);
						});
					});

					$('<input id="find-locationchecklist" type="text" placeholder="Tìm..." style="width:100%">').insertBefore($('#location-tabs'));
					$(document).on('keyup', '#find-locationchecklist', function(){
						let that = $(this),
							s = that.val().toLowerCase();
						$('#locationchecklist li').filter(function() {
							$(this).toggle($(this).text().toLowerCase().indexOf(s) > -1);
						});
					});
				<?php } ?>
				
			})(jQuery, fwEvents);
		</script>
		<?php
		}
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}

Admin_Post::instance();