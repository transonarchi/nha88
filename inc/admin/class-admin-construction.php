<?php
namespace HomeViet;

class Admin_Construction {

	private static $instance = null;

	private function __construct() {

		if(is_admin()) {
			
			add_action( 'admin_print_styles-post.php', [$this,'admin_head_post_styles'] );
			add_action( 'admin_print_styles-post-new.php', [$this,'admin_head_post_styles'] );

			add_action( 'admin_print_footer_scripts-post.php', [$this,'admin_footer_post_scripts'] );
			add_action( 'admin_print_footer_scripts-post-new.php', [$this,'admin_footer_post_scripts'] );

			add_action( 'manage_construction_posts_custom_column', [ $this, 'custom_columns_value' ], 2, 2 );
			add_filter( 'manage_construction_posts_columns', [ $this, 'add_custom_columns_header' ] );

			add_action( 'save_post', array($this, 'ajax_save_post'), 999999, 2 );
			//add_action( 'save_post_construction', [$this, 'save_post_15'], 15, 3 );

			add_action( 'add_meta_boxes', [$this, 'switch_boxes'] );
			add_filter( 'disable_months_dropdown', [$this, 'disable_months_dropdown'], 10, 2 );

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
	
		if($post_type=='construction') {
			$tax_query = [];

			$ccat = isset($_GET['ccat']) ? intval($_GET['ccat']) : 0;
			if($ccat!=0) {
				$tax_query['ccat'] = ['taxonomy' => 'construction_cat'];
				if($ccat>0) {
					$tax_query['ccat']['field'] = 'term_id';
					$tax_query['ccat']['terms'] = $ccat;
				} else {
					$tax_query['ccat']['operator'] = 'NOT EXISTS';
				}

			}
			
			$cstyle = isset($_GET['cstyle']) ? intval($_GET['cstyle']) : 0;
			if($cstyle!=0) {
				$tax_query['cstyle'] = ['taxonomy' => 'construction_style'];
				if($cstyle>0) {
					$tax_query['cstyle']['field'] = 'term_id';
					$tax_query['cstyle']['terms'] = $cstyle;
				} else {
					$tax_query['cstyle']['operator'] = 'NOT EXISTS';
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
		
		if ($post_type == 'construction') {
			wp_dropdown_categories(array(
				'show_option_all' => '- Phân loại -',
				'show_option_none' => '- Chưa có -',
				'taxonomy'        => 'construction_cat',
				'name'            => 'ccat',
				'orderby'         => 'name',
				'selected'        => isset($_GET['ccat']) ? intval($_GET['ccat']) : 0,
				'show_count'      => true,
				'hide_empty'      => true,
				'value_field'	  => 'term_id'
			));

			wp_dropdown_categories(array(
				'show_option_all' => '- Phong cách -',
				'show_option_none' => '- Chưa có -',
				'taxonomy'        => 'construction_style',
				'name'            => 'cstyle',
				'orderby'         => 'name',
				'selected'        => isset($_GET['cstyle']) ? intval($_GET['cstyle']) : 0,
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
		if('construction'==$post_type) {
			$disable = true;
		}
		return $disable;
	}

	public function switch_boxes() {

		remove_meta_box(
			'slugdiv',
			'construction',
			'normal'
		);

		remove_meta_box(
			'pageparentdiv',
			'construction',
			'side'
		);

		remove_meta_box(
			'tagsdiv-post_tag',
			'construction',
			'side'
		);

		remove_meta_box(
            'postexcerpt' // ID
        ,   'construction'            // Screen, empty to support all post types
        ,   'normal'      // Context
        );

        add_meta_box(
            'postexcerpt2'     // Reusing just 'postexcerpt' doesn't work.
        ,   __( 'Excerpt' )    // Title
        ,   array ( $this, 'postexcerpt2' ) // Display function
        ,   'construction'              // Screen, we use all screens with meta boxes.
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
    	
		if($post->post_type === 'construction') {
			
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

	public function admin_head_post_styles() {
		global $post_type;
		?>
		<style type="text/css">
			<?php if('construction' === $post_type){ ?>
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
		
		if('construction' === $post_type){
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
				
				$('<input id="find-construction_catchecklist" type="text" placeholder="Tìm..." style="width:100%">').insertBefore($('#construction_cat-tabs'));
				$(document).on('keyup', '#find-construction_catchecklist', function(){
					let that = $(this),
						s = that.val().toLowerCase();
					$('#construction_catchecklist li').filter(function() {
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

Admin_Construction::instance();