<?php
namespace HomeViet;

class Admin_Interior {

	private static $instance = null;

	private function __construct() {

		if(is_admin()) {
			
			add_action( 'admin_print_styles-edit.php', array($this,'admin_edit_styles') );
			add_action( 'admin_print_footer_scripts-edit.php', array($this,'admin_edit_footer_scripts') );

			add_action( 'admin_print_styles-post.php', [$this,'admin_head_post_styles'] );
			add_action( 'admin_print_styles-post-new.php', [$this,'admin_head_post_styles'] );

			add_action( 'admin_print_footer_scripts-post.php', [$this,'admin_footer_post_scripts'] );
			add_action( 'admin_print_footer_scripts-post-new.php', [$this,'admin_footer_post_scripts'] );

			add_action( 'save_post', array($this, 'ajax_save_post'), 999999, 2 );
			add_action( 'save_post_interior', [$this, 'save_post_15'], 15, 3 );

			add_action( 'add_meta_boxes', [$this, 'switch_boxes'] );
			add_filter( 'disable_months_dropdown', [$this, 'disable_months_dropdown'], 10, 2 );

			add_action( 'manage_interior_posts_custom_column', [ $this, 'custom_columns_value' ], 2, 2 );
			add_filter( 'manage_interior_posts_columns', [ $this, 'add_custom_columns_header' ] );

			add_action( 'wp_ajax_admin_change_interior_fb_publish_date', [$this, 'ajax_admin_change_interior_fb_publish_date'] );
			add_action( 'wp_ajax_change_interior_design_file_original_url', [$this, 'ajax_change_interior_design_file_original_url'] );
			add_action( 'wp_ajax_change_interior_pc_folder_path', [$this, 'ajax_change_interior_pc_folder_path'] );

			add_action( 'wp_ajax_change_interior_apply_menu', [$this, 'ajax_change_interior_apply_menu'] );
			add_action( 'wp_ajax_change_interior_apply_menu_2', [$this, 'ajax_change_interior_apply_menu_2'] );

			add_action( 'restrict_manage_posts', [$this, 'filter_post_by_taxonomy'] );
			add_filter( 'parse_query', [$this, 'taxonomy_parse_filter'] );

		}
		
	}

	public function taxonomy_parse_filter( $query ) {
		//modify the query only if it admin and main query.
		if( !(is_admin() AND $query->is_main_query()) ){ 
			return $query;
		}

		$post_type = isset($_GET['post_type']) ? $_GET['post_type'] : '';
	
		if($post_type=='interior') {
			$tax_query = [];

			$icat = isset($_GET['icat']) ? intval($_GET['icat']) : 0;
			if($icat!=0) {
				$tax_query['icat'] = ['taxonomy' => 'interior_cat'];
				if($icat>0) {
					$tax_query['icat']['field'] = 'term_id';
					$tax_query['icat']['terms'] = $icat;
				} else {
					$tax_query['icat']['operator'] = 'NOT EXISTS';
				}

			}
			
			$istyle = isset($_GET['istyle']) ? intval($_GET['istyle']) : 0;
			if($istyle!=0) {
				$tax_query['istyle'] = ['taxonomy' => 'interior_style'];
				if($istyle>0) {
					$tax_query['istyle']['field'] = 'term_id';
					$tax_query['istyle']['terms'] = $istyle;
				} else {
					$tax_query['istyle']['operator'] = 'NOT EXISTS';
				}

			}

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
			
			if(!empty($tax_query)) {
				$query->set('tax_query', $tax_query);
			}
		}

		return $query;
	}

	public function filter_post_by_taxonomy($post_type) {
		
		if ($post_type == 'interior') {
			wp_dropdown_categories(array(
				'show_option_all' => '- Phân loại -',
				'show_option_none' => '- Chưa có -',
				'taxonomy'        => 'interior_cat',
				'name'            => 'icat',
				'orderby'         => 'name',
				'selected'        => isset($_GET['icat']) ? intval($_GET['icat']) : 0,
				'show_count'      => true,
				'hide_empty'      => true,
				'value_field'	  => 'term_id'
			));

			wp_dropdown_categories(array(
				'show_option_all' => '- Phong cách -',
				'show_option_none' => '- Chưa có -',
				'taxonomy'        => 'interior_style',
				'name'            => 'istyle',
				'orderby'         => 'name',
				'selected'        => isset($_GET['istyle']) ? intval($_GET['istyle']) : 0,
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

	public static function ajax_change_interior_apply_menu_2() {
		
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

	public static function ajax_change_interior_apply_menu() {
		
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

	public static function ajax_change_interior_pc_folder_path() {
		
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

	public static function ajax_change_interior_design_file_original_url() {
		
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

	public function ajax_admin_change_interior_fb_publish_date() {
		$post_id = isset($_POST['id']) ? absint($_POST['id']) : 0;
		$fb_publish_date = isset($_POST['fb_publish_date']) ? sanitize_text_field($_POST['fb_publish_date']) : '';

		if( check_ajax_referer('quick_edit_'.$post_id, 'nonce', false) && current_user_can('edit_post', $post_id) ) {
			update_post_meta($post_id, '_fb_publish_date', $fb_publish_date);
		}

		$response = get_post_meta($post_id, '_fb_publish_date', true);
		
		wp_send_json($response);

	}

	public function admin_edit_footer_scripts() {
		global $post_type;
		?>
		<script type="text/javascript">
			jQuery(function($){
				let post_type = '<?=$post_type?>';
				if(post_type=='interior') {
					
					$('.quick-edit-field._fb_publish_date').on('change', function(e){
						let _this = $(this), id = _this.data('id'), nonce = _this.data('nonce'), fb_publish_date = _this.val();
						$.ajax({
							url: ajaxurl,
							type: 'post',
							dataType: 'json',
							data: {id: id, nonce: nonce, action:'admin_change_interior_fb_publish_date', fb_publish_date: fb_publish_date},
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
								action: 'change_interior_design_file_original_url',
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
								action: 'change_interior_pc_folder_path',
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
								action: 'change_interior_apply_menu',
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
								action: 'change_interior_apply_menu_2',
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
			case 'ID':
				echo esc_html($post_id);
				break;

			case 'fb_publish_date':
				?>
				<input type="text" class="quick-edit-field _fb_publish_date" value="<?=esc_attr(get_post_meta( $post_id, '_fb_publish_date', true ))?>" data-backup="<?=esc_attr(get_post_meta( $post_id, '_fb_publish_date', true ))?>" data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>" style="width: 100%;">
				<?php
				break;

			case 'urls':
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

		$columns['ID'] = 'ID';
		$columns['urls'] = 'URLs';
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
		if('interior'==$post_type) {
			$disable = true;
		}
		return $disable;
	}

	public function switch_boxes() {

		remove_meta_box(
			'slugdiv',
			'interior',
			'normal'
		);

		remove_meta_box(
			'pageparentdiv',
			'interior',
			'side'
		);

		remove_meta_box(
			'tagsdiv-post_tag',
			'interior',
			'side'
		);

		remove_meta_box(
            'postexcerpt' // ID
        ,   'interior'            // Screen, empty to support all post types
        ,   'normal'      // Context
        );

        add_meta_box(
            'postexcerpt2'     // Reusing just 'postexcerpt' doesn't work.
        ,   __( 'Excerpt' )    // Title
        ,   array ( $this, 'postexcerpt2' ) // Display function
        ,   'interior'              // Screen, we use all screens with meta boxes.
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

	public function ajax_save_post($post_id, $post) {
		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

		if ( wp_is_post_revision( $post_id ) ) {
        	return;
        }
    	
		if($post->post_type === 'interior') {
			
			if(isset($_POST['ajax_save_post']) && intval($_POST['ajax_save_post']) === 1){
				wp_send_json_success( null, 200 );
			}
		}
		return $post_id;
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
		<?php if($post_type=='interior'): ?>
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

	public function admin_head_post_styles() {
		global $post_type;
		?>
		<style type="text/css">
			<?php if('interior' === $post_type){ ?>
				#edit-slug-box {
					display: none;
				}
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
		
		if('interior' === $post_type){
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
				
				$('<input id="find-interior_catchecklist" type="text" placeholder="Tìm..." style="width:100%">').insertBefore($('#interior_cat-tabs'));
				$(document).on('keyup', '#find-interior_catchecklist', function(){
					let that = $(this),
						s = that.val().toLowerCase();
					$('#interior_catchecklist li').filter(function() {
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

Admin_Interior::instance();