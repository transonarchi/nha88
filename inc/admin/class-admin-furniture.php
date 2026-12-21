<?php
namespace HomeViet;

class Admin_Furniture {

	private static $instance = null;

	private function __construct() {
		if(is_admin()) {

			add_action( 'admin_enqueue_scripts', [$this, 'enqueue_scripts'] );
			add_action( 'admin_print_footer_scripts-post.php', [$this,'admin_footer_post_scripts'] );
			add_action( 'admin_print_footer_scripts-post-new.php', [$this,'admin_footer_post_scripts'] );

			add_action( 'save_post', array($this, 'ajax_save_post'), 999999, 2 );
			add_action( 'save_post_furniture', [$this, 'save_post_15'], 15, 3 );

			add_action( 'add_meta_boxes', [$this, 'switch_boxes'] );
			add_filter( 'disable_months_dropdown', [$this, 'disable_months_dropdown'], 10, 2 );

			add_action( 'manage_furniture_posts_custom_column', [ $this, 'custom_columns_value' ], 2, 2 );
			add_filter( 'manage_furniture_posts_columns', [ $this, 'add_custom_columns_header' ] );

			add_action( 'wp_ajax_admin_change_furniture_fb_publish_date', [$this, 'ajax_admin_change_furniture_fb_publish_date'] );
			add_action( 'wp_ajax_change_furniture_design_file_original_url', [$this, 'ajax_change_furniture_design_file_original_url'] );
			add_action( 'wp_ajax_change_furniture_price', [$this, 'ajax_change_furniture_price'] );
			add_action( 'wp_ajax_change_furniture_breadth', [$this, 'ajax_change_furniture_breadth'] );
			add_action( 'wp_ajax_change_furniture_length', [$this, 'ajax_change_furniture_length'] );

			add_action( 'wp_ajax_change_furniture_apply_menu', [$this, 'ajax_change_furniture_apply_menu'] );
			add_action( 'wp_ajax_change_furniture_apply_menu_2', [$this, 'ajax_change_furniture_apply_menu_2'] );

		}
		
	}

	public static function ajax_change_furniture_length() {
		
		$post_id = absint($_POST['post_id']);

		check_ajax_referer('quick_edit_'.$post_id, 'nonce');

		if(!current_user_can('edit_posts')){
			wp_send_json_error('Bạn không có quyền.');
		}

		if(!$post_id){
			wp_send_json_error('Thiếu ID bài viết.');
		}

		$length = isset($_POST['length']) ? sanitize_text_field( $_POST['length'] ) : '';

		fw_set_db_post_option($post_id, 'length', $length);

		wp_send_json_success();
	}

	public static function ajax_change_furniture_breadth() {
		
		$post_id = absint($_POST['post_id']);

		check_ajax_referer('quick_edit_'.$post_id, 'nonce');

		if(!current_user_can('edit_posts')){
			wp_send_json_error('Bạn không có quyền.');
		}

		if(!$post_id){
			wp_send_json_error('Thiếu ID bài viết.');
		}

		$breadth = isset($_POST['breadth']) ? sanitize_text_field( $_POST['breadth'] ) : '';

		fw_set_db_post_option($post_id, 'breadth', $breadth);

		wp_send_json_success();
	}

	public static function ajax_change_furniture_price() {
		
		$post_id = absint($_POST['post_id']);

		check_ajax_referer('quick_edit_'.$post_id, 'nonce');

		if(!current_user_can('edit_posts')){
			wp_send_json_error('Bạn không có quyền.');
		}

		if(!$post_id){
			wp_send_json_error('Thiếu ID bài viết.');
		}

		$price = isset($_POST['price']) ? absint( $_POST['price'] ) : '';

		fw_set_db_post_option($post_id, 'price', $price);

		wp_send_json_success();
	}

	public static function ajax_change_furniture_apply_menu_2() {
		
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

	public static function ajax_change_furniture_apply_menu() {
		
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

	public static function ajax_change_furniture_design_file_original_url() {
		
		$post_id = absint($_POST['post_id']);

		check_ajax_referer('quick_edit_'.$post_id, 'nonce');

		if(!current_user_can('edit_posts')){
			wp_send_json_error('Bạn không có quyền.');
		}

		if(!$post_id){
			wp_send_json_error('Thiếu ID bài viết.');
		}

		$design_file_original_url = isset($_POST['design_file_original_url']) ? sanitize_url( $_POST['design_file_original_url'] ) : '';

		fw_set_db_post_option($post_id, 'design_file_original_url', $design_file_original_url);

		wp_send_json_success();
	}

	public function ajax_admin_change_furniture_fb_publish_date() {
		$post_id = isset($_POST['id']) ? absint($_POST['id']) : 0;
		$fb_publish_date = isset($_POST['fb_publish_date']) ? sanitize_text_field($_POST['fb_publish_date']) : '';

		if( check_ajax_referer('quick_edit_'.$post_id, 'nonce', false) && current_user_can('edit_post', $post_id) ) {
			fw_set_db_post_option($post_id, 'fb_publish_date', $fb_publish_date);
		}

		$response = fw_get_db_post_option($post_id, 'fb_publish_date', '');
		
		wp_send_json($response);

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

			case 'fb_publish_date':
				?>
				<input type="text" class="quick-edit-field fb_publish_date" value="<?=esc_attr(fw_get_db_post_option( $post_id, 'fb_publish_date', '' ))?>" data-backup="<?=esc_attr(fw_get_db_post_option( $post_id, 'fb_publish_date', '' ))?>" data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" style="width: 100%;">
				<?php
				break;

			case 'urls':
				$design_file_original_url = fw_get_db_post_option($post_id, 'design_file_original_url', '');
				
				?>
				<p><input type="text" class="large-text design_file_original_url" data-postid="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" data-backup="<?=esc_attr($design_file_original_url)?>" value="<?=esc_attr($design_file_original_url)?>" placeholder="Drive url ảnh gốc"></p>
				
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
			case 'values':
				$price = fw_get_db_post_option($post_id, 'price', '');
				$breadth = fw_get_db_post_option($post_id, 'breadth', '');
				$length = fw_get_db_post_option($post_id, 'length', '');
				?>
				<p style="display: flex; justify-content: space-between;">Giá: <input type="text" class="change_price" value="<?=esc_attr($price)?>" data-postid="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" data-backup="<?=esc_attr($price)?>"></p>
				<p style="display: flex; justify-content: space-between;">Chiều rộng: <input type="text" class="change_breadth" value="<?=esc_attr($breadth)?>" data-postid="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" data-backup="<?=esc_attr($breadth)?>"></p>
				<p style="display: flex; justify-content: space-between;">Chiều sâu: <input type="text" class="change_length" value="<?=esc_attr($length)?>" data-postid="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" data-backup="<?=esc_attr($length)?>"></p>
				<?php
				break;
		}
		
	}

	/**
	 * Tiêu đề các cột thông tin mở rộng cho đối tượng(post)
	 */
	public function add_custom_columns_header( $columns ) {

		$columns['ID'] = 'ID';
		$columns['chooses'] = 'Các lựa chọn';
		$columns['values'] = 'Các giá trị';
		$columns['fb_publish_date'] = 'Ngày đăng FB';
		// $columns['menu_primary'] = 'Menu trên';
		// $columns['menu_secondary'] = 'Menu dưới';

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
		if('furniture'==$post_type) {
			$disable = true;
		}
		return $disable;
	}

	public function switch_boxes() {

		remove_meta_box(
			'slugdiv',
			'furniture',
			'normal'
		);

		remove_meta_box(
			'pageparentdiv',
			'furniture',
			'side'
		);

		remove_meta_box(
			'tagsdiv-post_tag',
			'furniture',
			'side'
		);

		remove_meta_box(
            'postexcerpt' // ID
        ,   'furniture'            // Screen, empty to support all post types
        ,   'normal'      // Context
        );

        add_meta_box(
            'postexcerpt2'     // Reusing just 'postexcerpt' doesn't work.
        ,   __( 'Excerpt' )    // Title
        ,   array ( $this, 'postexcerpt2' ) // Display function
        ,   'furniture'              // Screen, we use all screens with meta boxes.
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

	public function ajax_save_post($post_id, $post) {
		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

		if ( wp_is_post_revision( $post_id ) ) {
        	return;
        }
    	
		if($post->post_type === 'furniture') {
			
			if(isset($_POST['ajax_save_post']) && intval($_POST['ajax_save_post']) === 1){
				wp_send_json_success( null, 200 );
			}
		}
		return $post_id;
	}

	public function save_post_15($post_id, $post, $update) {

		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
		
		if ( wp_is_post_revision( $post_id ) ) return;

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		if(!$update) {
			global $wpdb;
			$wpdb->update( $wpdb->posts, ['post_name' => date('Ymd-His', strtotime($post->post_date))], ['ID' => $post_id] );
			wp_cache_delete( $post_id, 'posts' );
		}
	}

	public function admin_footer_post_scripts() {
		global $post_type;
		
		if('furniture' === $post_type){
		?>
		<script type="text/javascript">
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
                    data.push({name:'ajax_save_furniture', value: 1});
                    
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

			})(jQuery, fwEvents);
		</script>
		<?php
		}
	}

	public function enqueue_scripts($hook) {
		global $post_type;
		if(($hook=='post.php' || $hook=='edit.php') && $post_type=='furniture') {
			wp_enqueue_style( 'furniture', THEME_URI.'/assets/css/admin-furniture.css', [], '' );
			wp_enqueue_script( 'furniture', THEME_URI.'/assets/js/admin-furniture.js', array('jquery'), '', false );
		}
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}

Admin_Furniture::instance();