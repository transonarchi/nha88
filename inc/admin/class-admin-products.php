<?php
namespace HomeViet;

/**
 * Admin dùng chung cho Sofa / Giường / Bàn ăn (danh sách loại ở Products::TYPES).
 * Thay cho class-admin-furniture.php (trước đây chỉ áp dụng cho furniture).
 *
 * - Danh sách bài: cột ID, "Các giá trị" (sửa nhanh giá / rộng / sâu), "Ngày đăng FB"; ẩn lọc theo tháng
 * - Sửa bài: ẩn metabox slug / thuộc tính / thẻ, thay khung Tóm tắt bằng trình soạn thảo đầy đủ,
 *   thêm nút "Cập nhật" lưu bằng ajax trên thanh công cụ page builder
 * - Bài mới: slug = ngày giờ đăng (Ymd-His)
 * - Sửa nhanh: 1 action ajax admin_product_quick_edit cho mọi trường (assets/js/admin-product.js)
 */
class Admin_Products {

	private static $instance = null;

	/**
	 * Các trường được phép sửa nhanh ở danh sách bài => cách làm sạch dữ liệu.
	 * Chỉ trường có trong danh sách này mới được ghi (chặn ghi đè option tuỳ ý qua ajax).
	 */
	const QUICK_FIELDS = [
		'price'                    => 'int',
		'breadth'                  => 'text',
		'length'                   => 'text',
		'fb_publish_date'          => 'text',
		'design_file_original_url' => 'url',
		'apply_menu'               => 'menu',
		'apply_menu_2'             => 'menu',
	];

	private function __construct() {
		if(!is_admin()) {
			return;
		}

		add_action( 'admin_enqueue_scripts', [$this, 'enqueue_scripts'] );
		add_action( 'admin_print_footer_scripts-post.php', [$this, 'admin_footer_post_scripts'] );
		add_action( 'admin_print_footer_scripts-post-new.php', [$this, 'admin_footer_post_scripts'] );

		add_action( 'save_post', [$this, 'ajax_save_post'], 999999, 2 );
		add_action( 'add_meta_boxes', [$this, 'switch_boxes'] );
		add_filter( 'disable_months_dropdown', [$this, 'disable_months_dropdown'], 10, 2 );

		foreach ( Products::names() as $post_type ) {
			add_action( 'save_post_'.$post_type, [$this, 'set_slug_on_create'], 15, 3 );
			add_action( 'manage_'.$post_type.'_posts_custom_column', [$this, 'custom_columns_value'], 2, 2 );
			add_filter( 'manage_'.$post_type.'_posts_columns', [$this, 'add_custom_columns_header'] );
		}

		add_action( 'wp_ajax_admin_product_quick_edit', [$this, 'ajax_quick_edit'] );
	}

	/**
	 * Ajax sửa nhanh 1 trường của bài Sofa / Giường / Bàn ăn.
	 * POST: post_id, nonce (quick_edit_{post_id}), field (khoá trong QUICK_FIELDS), value
	 * Trả về: success { value } = giá trị đã lưu (để JS hiển thị lại)
	 */
	public function ajax_quick_edit() {
		$post_id = isset($_POST['post_id']) ? absint($_POST['post_id']) : 0;
		$field = isset($_POST['field']) ? sanitize_key($_POST['field']) : '';

		check_ajax_referer('quick_edit_'.$post_id, 'nonce');

		if(!$post_id) {
			wp_send_json_error('Thiếu ID bài viết.');
		}

		if(!current_user_can('edit_post', $post_id)) {
			wp_send_json_error('Bạn không có quyền.');
		}

		if(!Products::exists(get_post_type($post_id))) {
			wp_send_json_error('Bài viết không thuộc Sofa / Giường / Bàn ăn.');
		}

		if(!isset(self::QUICK_FIELDS[$field])) {
			wp_send_json_error('Trường không hợp lệ.');
		}

		$raw = isset($_POST['value']) ? wp_unslash($_POST['value']) : '';

		switch (self::QUICK_FIELDS[$field]) {
			case 'int':
				// Bỏ dấu chấm/phẩy/khoảng trắng: "15.000.000" => 15000000 (absint thẳng sẽ ra 15)
				$value = absint(preg_replace('/\D/', '', (string) $raw));
				$display = $value;
				break;
			case 'url':
				$value = esc_url_raw($raw);
				$display = $value;
				break;
			case 'menu':
				$menu = absint($raw);
				$value = ($menu) ? [$menu] : [];
				$display = $menu;
				break;
			default:
				$value = sanitize_text_field($raw);
				$display = $value;
				break;
		}

		fw_set_db_post_option($post_id, $field, $value);

		wp_send_json_success(['value' => $display]);
	}

	/**
	 * Giá trị các cột mở rộng ở danh sách bài
	 */
	public function custom_columns_value( $column, $post_id ) {
		$quick_edit_nonce = wp_create_nonce('quick_edit_'.$post_id);

		switch ($column) {
			case 'ID':
				echo esc_html($post_id);
				break;

			case 'fb_publish_date':
				self::quick_input($post_id, 'fb_publish_date', $quick_edit_nonce, '', 'width: 100%;');
				break;

			case 'urls':
				echo '<p>';
				self::quick_input($post_id, 'design_file_original_url', $quick_edit_nonce, 'Drive url ảnh gốc', '', 'large-text');
				echo '</p>';
				break;

			case 'menu_primary':
				self::quick_menu_select($post_id, 'apply_menu', $quick_edit_nonce);
				break;

			case 'menu_secondary':
				self::quick_menu_select($post_id, 'apply_menu_2', $quick_edit_nonce);
				break;

			case 'values':
				foreach (['price' => 'Giá', 'breadth' => 'Chiều rộng', 'length' => 'Chiều sâu'] as $field => $label) {
					echo '<p style="display: flex; justify-content: space-between;">'.esc_html($label).': ';
					self::quick_input($post_id, $field, $quick_edit_nonce);
					echo '</p>';
				}
				break;
		}
	}

	/** Ô nhập sửa nhanh: lưu khi đổi giá trị (change), lỗi thì trả lại data-backup */
	private static function quick_input( $post_id, $field, $nonce, $placeholder = '', $style = '', $class = '' ) {
		$value = fw_get_db_post_option($post_id, $field, '');
		?>
		<input type="text" class="<?=esc_attr(trim('hv-quick-edit '.$class))?>" value="<?=esc_attr($value)?>" data-field="<?=esc_attr($field)?>" data-postid="<?=absint($post_id)?>" data-nonce="<?=esc_attr($nonce)?>" data-backup="<?=esc_attr($value)?>"<?php
			if($placeholder!='') echo ' placeholder="'.esc_attr($placeholder).'"';
			if($style!='') echo ' style="'.esc_attr($style).'"';
		?>>
		<?php
	}

	/** Chọn menu áp dụng cho bài (lưu dạng [term_id] như option Unyson multi-select) */
	private static function quick_menu_select( $post_id, $field, $nonce ) {
		static $menus = null;
		if($menus === null) {
			$menus = wp_get_nav_menus();
		}

		$menu = fw_get_db_post_option($post_id, $field);
		$menu = ($menu) ? $menu[0] : 0;
		?>
		<select class="hv-quick-edit" data-field="<?=esc_attr($field)?>" data-postid="<?=absint($post_id)?>" data-nonce="<?=esc_attr($nonce)?>" data-backup="<?=esc_attr($menu)?>">
			<option value="0" <?php selected( $menu, 0); ?>>----</option>
			<?php
			if($menus) {
				foreach ($menus as $value) {
					?>
					<option value="<?=absint($value->term_id)?>" <?php selected( $menu, $value->term_id); ?>><?=esc_html($value->name)?></option>
					<?php
				}
			}
			?>
		</select>
		<?php
	}

	/**
	 * Tiêu đề các cột mở rộng ở danh sách bài
	 */
	public function add_custom_columns_header( $columns ) {

		$columns['ID'] = 'ID';
		$columns['values'] = 'Các giá trị';
		$columns['fb_publish_date'] = 'Ngày đăng FB';
		// $columns['urls'] = 'Ảnh gốc';
		// $columns['menu_primary'] = 'Menu trên';
		// $columns['menu_secondary'] = 'Menu dưới';

		// Đưa cột lượt xem của WP Statistics xuống cuối
		if(isset($columns['wp-statistics-post-hits'])) {
			$hits = $columns['wp-statistics-post-hits'];
			unset($columns['wp-statistics-post-hits']);
			$columns['wp-statistics-post-hits'] = $hits;
		}

		return $columns;
	}

	public function disable_months_dropdown( $disable, $post_type ) {
		if(Products::exists($post_type)) {
			$disable = true;
		}
		return $disable;
	}

	public function switch_boxes() {
		foreach ( Products::names() as $post_type ) {
			remove_meta_box( 'slugdiv', $post_type, 'normal' );
			remove_meta_box( 'pageparentdiv', $post_type, 'side' );
			remove_meta_box( 'tagsdiv-post_tag', $post_type, 'side' );
			remove_meta_box( 'postexcerpt', $post_type, 'normal' );

			add_meta_box(
				'postexcerpt2',              // Dùng lại id 'postexcerpt' không chạy
				__( 'Excerpt' ),
				[$this, 'postexcerpt2'],
				$post_type,
				'normal',
				'core'
			);
		}
	}

	/** Khung Tóm tắt dùng wp_editor đầy đủ; giữ name="excerpt" nên WordPress tự lưu như cũ */
	public function postexcerpt2( $post ) {
		?>
		<label class="screen-reader-text" for="excerpt"><?php _e( 'Excerpt' ); ?></label>
		<?php
		wp_editor(
			html_entity_decode( $post->post_excerpt, ENT_QUOTES, 'UTF-8' ),
			'excerpt',
			[
				'textarea_rows' => 15,
				'media_buttons' => false,
				'teeny'         => false,
				'tinymce'       => true,
			]
		);
	}

	/** Nút "Cập nhật" ajax gửi kèm ajax_save_post=1: dừng sớm sau khi WordPress lưu xong, không tải lại trang */
	public function ajax_save_post( $post_id, $post ) {
		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

		if ( wp_is_post_revision( $post_id ) ) return;

		if(Products::exists($post->post_type) && isset($_POST['ajax_save_post']) && intval($_POST['ajax_save_post']) === 1) {
			wp_send_json_success( null, 200 );
		}
	}

	/** Bài mới: đặt slug theo ngày giờ đăng (Ymd-His) */
	public function set_slug_on_create( $post_id, $post, $update ) {
		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

		if ( wp_is_post_revision( $post_id ) ) return;

		if ( ! current_user_can( 'edit_post', $post_id ) ) return;

		if(!$update) {
			global $wpdb;
			// Cập nhật thẳng bằng $wpdb để không gọi lại save_post
			$wpdb->update( $wpdb->posts, ['post_name' => date('Ymd-His', strtotime($post->post_date))], ['ID' => $post_id] );
			wp_cache_delete( $post_id, 'posts' );
		}
	}

	public function admin_footer_post_scripts() {
		global $post_type;

		if(!Products::exists($post_type)) return;
		?>
		<script type="text/javascript">
			(function ($, fwe) {

				function ajax_save() {
					var post_new_status = $('#post_status').val();
					var post_status = $('#original_post_status').val();

					var button1 = $('#publish');

					// Đổi trạng thái (nháp -> đăng...) thì để form gửi bình thường
					if(post_status!='private' && post_status!=post_new_status) {
						return true;
					}

					var button2 = $('#ajax-save');
					var postURL = '<?=esc_js(admin_url('post.php'))?>';

					var data = $('form#post').serializeArray();
					data.push({name:'ajax_save_post', value: 1}); // xem ajax_save_post()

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
					});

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

	public function enqueue_scripts( $hook ) {
		global $post_type;
		if(($hook=='post.php' || $hook=='post-new.php' || $hook=='edit.php') && Products::exists($post_type)) {
			$css = THEME_DIR.'/assets/css/admin-product.css';
			$js = THEME_DIR.'/assets/js/admin-product.js';
			wp_enqueue_style( 'admin-product', THEME_URI.'/assets/css/admin-product.css', [], filemtime($css) );
			wp_enqueue_script( 'admin-product', THEME_URI.'/assets/js/admin-product.js', ['jquery'], filemtime($js), false );
			// Loại bài hiện tại cho ô tìm phân loại (#{type}_catchecklist)
			wp_localize_script( 'admin-product', 'hvAdminProduct', ['type' => $post_type] );
		}
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}

Admin_Products::instance();
