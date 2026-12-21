<?php
namespace HomeViet;

/**
 * Loại nội dung NHÀ PHỐ (post type townhouse).
 *
 * Module độc lập, KHÔNG nằm trong registry Products::TYPES (registry đó gắn với modal đặt mua, nút báo giá,
 * masonry... của Sofa / Giường / Bàn ăn mà Nhà phố không dùng).
 *
 * Dữ liệu:
 *   post type  townhouse (slug nha-pho)
 *   taxonomy   townhouse_style (Hiện đại, Tân cổ điển) - metabox checkbox mặc định của WP, JS + server ép chọn tối đa 1
 *   post-meta  _th_price (số, đồng) | _th_width (số, m)   khai ở options/posts/townhouse.php
 *              _th_floors (4..8)   metabox checkbox riêng ở class này, JS + server ép chọn tối đa 1
 *   option     images (fw_options, danh sách ảnh)
 *   Theme Settings > tab "Nhà phố" (options/townhouse-settings.php):
 *              townhouse_spec_content (wp_options), townhouse_form_button_text, townhouse_form_placeholder,
 *              townhouse_form_success_text
 *
 * Form đăng ký tư vấn (chỉ SĐT, gắn với 1 bài): REST POST theme-api/v1/townhouse/consult
 *   honeypot + reCAPTCHA v3 + giới hạn theo IP, KHÔNG dùng nonce vì trang công khai được cache
 *   (nonce nằm trong HTML cache sẽ hết hạn và khách thật bị từ chối - cùng lý do với form khảo sát).
 *   Client chỉ gửi post_id + SĐT; tên bài, giá, ảnh... server tự lấy từ bài.
 *   Luồng: lưu DB (Townhouse_Lead_Store) -> gửi mail -> do_action('homeviet_townhouse_lead_submitted').
 *
 * Giao diện: single-townhouse.php, assets/css/townhouse.css, assets/js/townhouse.js.
 */
final class Townhouse {

	private static $instance = null;

	const POST_TYPE = 'townhouse';
	const TAX       = 'townhouse_style';

	/** Số tầng cho phép (khớp radio ở options/posts/townhouse.php). */
	const DEFAULT_FLOORS = [ 4, 5, 6, 7, 8 ]; // dùng khi Theme Settings > Nhà phố chưa nhập danh sách số tầng

	const RECAPTCHA_ACTION = 'townhouseConsult';
	const RATE_LIMIT_MAX    = 5;
	const RATE_LIMIT_WINDOW = HOUR_IN_SECONDS;
	const DUPLICATE_WINDOW  = 5 * MINUTE_IN_SECONDS; // gửi lại cùng SĐT + cùng bài trong khoảng này thì không lưu / gửi mail thêm

	private function __construct() {
		add_action( 'init', [ $this, 'register' ], 10 );
		add_action( 'init', [ $this, 'seed_terms' ], 20 );

		add_action( 'add_meta_boxes_' . self::POST_TYPE, [ $this, 'add_floors_metabox' ] );
		add_action( 'save_post_' . self::POST_TYPE, [ $this, 'save_floors' ], 10, 1 );
		add_action( 'save_post_' . self::POST_TYPE, [ $this, 'enforce_single_style' ], 20, 1 ); // sau khi core đã lưu tax_input
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );

		add_action( 'rest_api_init', [ $this, 'register_routes' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ], 60 ); // sau Assets (50) để đã có style 'TranSon', script owlcarousel

		if ( is_admin() ) {
			add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', [ $this, 'admin_columns' ] );
			add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', [ $this, 'admin_column_content' ], 10, 2 );
			add_filter( 'manage_edit-' . self::POST_TYPE . '_sortable_columns', [ $this, 'admin_sortable_columns' ] );
			add_filter( 'manage_edit-' . self::TAX . '_columns', [ $this, 'admin_term_columns' ] );
			add_action( 'pre_get_posts', [ $this, 'admin_sort' ] );
		}
	}

	/* ------------------------------------------------------------------
	 * Post type + taxonomy
	 * ----------------------------------------------------------------*/

	public function register() {
		register_post_type( self::POST_TYPE, [
			'labels'              => [
				'name'               => 'Nhà phố',
				'singular_name'      => 'Nhà phố',
				'add_new'            => 'Thêm mới Nhà phố',
				'add_new_item'       => 'Thêm mới Nhà phố',
				'edit_item'          => 'Sửa Nhà phố',
				'new_item'           => 'Nhà phố mới',
				'view_item'          => 'Xem Nhà phố',
				'search_items'       => 'Tìm Nhà phố',
				'not_found'          => 'Không có Nhà phố nào',
				'not_found_in_trash' => 'Không có Nhà phố nào trong Thùng rác',
				'all_items'          => 'Tất cả Nhà phố',
				'menu_name'          => 'Nhà phố',
			],
			'public'              => true,
			'publicly_queryable'  => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_admin_bar'   => true,
			'show_in_nav_menus'   => true,
			'exclude_from_search' => false,
			'has_archive'         => true, // /nha-pho/ — template: archive-townhouse.php, module: inc/class-townhouse-list.php
			'hierarchical'        => false,
			'menu_position'       => 5,
			'menu_icon'           => 'dashicons-admin-home',
			'query_var'           => true,
			'can_export'          => true,
			'rewrite'             => [ 'slug' => 'nha-pho', 'with_front' => false ],
			'capability_type'     => 'post',
			'supports'            => [ 'title', 'editor', 'thumbnail', 'revisions' ],
		] );

		register_taxonomy( self::TAX, [ self::POST_TYPE ], [
			'hierarchical'      => true,
			'labels'            => [
				'name'          => 'Phong cách Nhà phố',
				'singular_name' => 'Phong cách Nhà phố',
				'search_items'  => 'Tìm Phong cách',
				'all_items'     => 'Tất cả Phong cách',
				'edit_item'     => 'Sửa Phong cách',
				'update_item'   => 'Cập nhật Phong cách',
				'add_new_item'  => 'Thêm Phong cách mới',
				'new_item_name' => 'Phong cách mới',
				'menu_name'     => 'Phong cách',
			],
			'public'            => true, // có trang riêng /phong-cach-nha-pho/{slug}/ (taxonomy-townhouse_style.php)
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => true,
			'show_tagcloud'     => false,
			'query_var'         => false,
			'rewrite'           => [ 'slug' => 'phong-cach-nha-pho', 'with_front' => false, 'hierarchical' => false ],
		] );

		// Đăng ký rewrite mới thì phải flush 1 lần để /nha-pho/... chạy ngay sau khi deploy (không phải vào Đường dẫn tĩnh bấm Lưu).
		// Đổi số phiên bản ở đây khi sau này đổi slug. (2: thêm trang danh sách /nha-pho/ và /phong-cach-nha-pho/)
		if ( '2' !== get_option( 'hv_townhouse_rewrite_version' ) ) {
			flush_rewrite_rules( false );
			update_option( 'hv_townhouse_rewrite_version', '2' );
		}
	}

	/** Tạo sẵn 2 phong cách lần đầu. Sau đó quản lý tự do ở Nhà phố > Phong cách. */
	public function seed_terms() {
		if ( get_option( 'hv_townhouse_terms_seeded' ) ) {
			return;
		}

		foreach ( [ 'Hiện đại', 'Tân cổ điển' ] as $name ) {
			if ( ! term_exists( $name, self::TAX ) ) {
				wp_insert_term( $name, self::TAX );
			}
		}

		update_option( 'hv_townhouse_terms_seeded', 1 );
	}

	/* ------------------------------------------------------------------
	 * Metabox: Số tầng + ép chọn tối đa 1 (Số tầng, Phong cách)
	 *
	 * Giao diện dùng checkbox; assets/js/admin-townhouse.js bỏ chọn các ô khác khi tick 1 ô.
	 * JS chỉ là tiện lợi - nơi quyết định là PHP (save_floors, enforce_single_style) vì request có thể
	 * không qua JS (Quick Edit, JS lỗi, request giả).
	 * ----------------------------------------------------------------*/

	public function add_floors_metabox() {
		add_meta_box( 'th-floors-box', 'Số tầng', [ $this, 'render_floors_metabox' ], self::POST_TYPE, 'side', 'default' );
	}

	/** @param \WP_Post $post */
	public function render_floors_metabox( $post ) {
		$current = (int) get_post_meta( $post->ID, '_th_floors', true );

		// Danh sách lấy từ Theme Settings > Nhà phố. Giá trị đang lưu của bài mà đã bị bỏ khỏi danh sách vẫn hiện ra,
		// để không mất dữ liệu khi bấm Cập nhật (bỏ chọn thì mới xoá).
		$options = self::get_floor_options();
		if ( $current > 0 && ! in_array( $current, $options, true ) ) {
			$options[] = $current;
			sort( $options );
		}

		wp_nonce_field( 'hv_townhouse_floors', 'hv_townhouse_floors_nonce' );
		?>
		<div id="th-floors-box-list">
			<?php foreach ( $options as $floors ) : ?>
				<label style="display:block;margin-bottom:4px;">
					<input type="checkbox" name="th_floors[]" value="<?php echo esc_attr( $floors ); ?>" <?php checked( $floors, $current ); ?>>
					<?php echo esc_html( $floors ); ?> tầng
				</label>
			<?php endforeach; ?>
			<p class="description">Chỉ chọn được 1 ô, hoặc không chọn ô nào.</p>
		</div>
		<?php
	}

	/** Lưu _th_floors: đúng 1 giá trị hợp lệ, hoặc xoá meta nếu không chọn. */
	public function save_floors( $post_id ) {
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
			return;
		}

		// Chỉ xử lý khi request đến từ metabox này (Quick Edit / Bulk Edit không gửi nonce => không đụng vào dữ liệu)
		if ( ! isset( $_POST['hv_townhouse_floors_nonce'] )
			|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hv_townhouse_floors_nonce'] ) ), 'hv_townhouse_floors' ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$submitted = isset( $_POST['th_floors'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['th_floors'] ) ) : [];
		$allowed   = self::get_floor_options();
		$existing  = (int) get_post_meta( $post_id, '_th_floors', true ); // giữ được giá trị cũ đã bị bỏ khỏi danh sách
		if ( $existing > 0 ) {
			$allowed[] = $existing;
		}
		$valid = array_values( array_intersect( $submitted, $allowed ) );

		if ( empty( $valid ) ) {
			delete_post_meta( $post_id, '_th_floors' );
			return;
		}

		// Nhiều hơn 1 ô (JS không chạy): lấy ô đầu tiên, để dữ liệu luôn là 1 giá trị
		update_post_meta( $post_id, '_th_floors', $valid[0] );
	}

	/**
	 * Phong cách: metabox mặc định của WP cho chọn nhiều term, nên sau khi core lưu xong thì giữ lại tối đa 1 term
	 * (term đầu tiên theo thứ tự term_id). Chạy ở save_post priority 20, sau khi WP đã lưu tax_input.
	 */
	public function enforce_single_style( $post_id ) {
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$term_ids = wp_get_object_terms( $post_id, self::TAX, [ 'fields' => 'ids', 'orderby' => 'term_id' ] );
		if ( is_wp_error( $term_ids ) || count( $term_ids ) <= 1 ) {
			return;
		}

		wp_set_object_terms( $post_id, [ (int) $term_ids[0] ], self::TAX, false );
	}

	/** Danh sách Phong cách: bỏ cột Mô tả (không dùng). */
	public function admin_term_columns( $columns ) {
		unset( $columns['description'] );
		return $columns;
	}

	public function enqueue_admin_assets( $hook ) {
		$screen = get_current_screen();
		if ( ! $screen ) {
			return;
		}

		// Màn hình thêm / sửa Phong cách: ẩn ô Danh mục cha và Mô tả (taxonomy chỉ dùng tên)
		if ( in_array( $hook, [ 'edit-tags.php', 'term.php' ], true ) && self::TAX === $screen->taxonomy ) {
			$css = THEME_DIR . '/assets/css/admin-townhouse-terms.css';
			wp_enqueue_style( 'hv-admin-townhouse-terms', THEME_URI . '/assets/css/admin-townhouse-terms.css', [], file_exists( $css ) ? filemtime( $css ) : null );
			return;
		}

		if ( ! in_array( $hook, [ 'post.php', 'post-new.php', 'edit.php' ], true ) || self::POST_TYPE !== $screen->post_type ) {
			return;
		}

		$js = THEME_DIR . '/assets/js/admin-townhouse.js';
		wp_enqueue_script( 'hv-admin-townhouse', THEME_URI . '/assets/js/admin-townhouse.js', [ 'jquery' ], file_exists( $js ) ? filemtime( $js ) : null, true );
	}

	/* ------------------------------------------------------------------
	 * Đọc dữ liệu (dùng cho template, mail, cột admin)
	 * ----------------------------------------------------------------*/

	/**
	 * Thông số của 1 bài, đã ép kiểu và giới hạn giá trị hợp lệ. Giá trị trống/không hợp lệ => 0 hoặc ''.
	 *
	 * @return array{price:int,width:float,floors:int,style:string}
	 */
	public static function get_specs( $post_id ) {
		$post_id = (int) $post_id;

		$price  = max( 0, (int) round( (float) get_post_meta( $post_id, '_th_price', true ) ) );
		$width  = max( 0.0, round( (float) get_post_meta( $post_id, '_th_width', true ), 1 ) );
		$floors = (int) get_post_meta( $post_id, '_th_floors', true );
		if ( ! self::is_valid_floor( $floors ) ) {
			$floors = 0;
		}

		$terms = get_the_terms( $post_id, self::TAX );
		$style = ( is_array( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : '';

		return [
			'price'  => $price,
			'width'  => $width,
			'floors' => $floors,
			'style'  => $style,
		];
	}

	/**
	 * Danh sách số tầng để chọn: Theme Settings > Nhà phố > "Danh sách số tầng" (nhập "4, 5, 6, 7, 8").
	 * Chỉ nhận số nguyên 1 đến 99, bỏ trùng, xếp tăng dần; trống hoặc không hợp lệ thì dùng mặc định.
	 * Dùng cho: ô chọn ở trang sửa bài, thanh lọc, shortcode.
	 *
	 * @return int[]
	 */
	public static function get_floor_options() {
		$raw  = (string) fw_get_db_settings_option( 'townhouse_floor_options', '' );
		$list = [];

		foreach ( preg_split( '/[\s,;]+/', $raw, -1, PREG_SPLIT_NO_EMPTY ) as $part ) {
			if ( ctype_digit( $part ) && self::is_valid_floor( (int) $part ) ) {
				$list[] = (int) $part;
			}
		}

		$list = array_values( array_unique( $list ) );
		sort( $list );

		return empty( $list ) ? self::DEFAULT_FLOORS : $list;
	}

	/** Số tầng hợp lệ để lưu/lọc/hiển thị: nguyên 1 đến 99 (không phụ thuộc danh sách đang cấu hình). */
	public static function is_valid_floor( $floors ) {
		return is_int( $floors ) && $floors >= 1 && $floors <= 99;
	}

	/** 1200000 => "1.200.000 đ" */
	public static function format_price( $price ) {
		return number_format( (int) $price, 0, ',', '.' ) . ' đ';
	}

	/** 5.5 => "5.5 m"; 5.0 => "5 m" (dấu chấm thập phân, dùng chung cho card, trang chi tiết, admin, email) */
	public static function format_width( $width ) {
		$text = number_format( (float) $width, 1, '.', '' );
		$text = rtrim( rtrim( $text, '0' ), '.' );
		return $text . ' m';
	}

	/**
	 * ID ảnh của bài theo thứ tự: danh sách ảnh (option images); chưa có ảnh nào thì dùng ảnh đại diện.
	 *
	 * @param int  $post_id
	 * @param bool $validate true: loại ID không còn file ảnh (trang chi tiết). false: không kiểm tra (thẻ trong danh sách).
	 * @return int[]
	 */
	public static function get_gallery_ids( $post_id, $validate = true ) {
		$items = fw_get_db_post_option( $post_id, 'images', [] );
		$ids   = [];

		if ( is_array( $items ) ) {
			foreach ( $items as $item ) {
				$id = is_array( $item ) ? (int) ( $item['attachment_id'] ?? 0 ) : (int) $item;
				// $validate = false: bỏ bước kiểm tra file ảnh còn tồn tại (danh sách chỉ cần ID đầu tiên và tổng số ảnh, đỡ query)
				if ( $id > 0 && ( ! $validate || wp_get_attachment_image_src( $id, 'full' ) ) ) {
					$ids[] = $id;
				}
			}
		}

		if ( empty( $ids ) ) {
			$thumb_id = (int) get_post_thumbnail_id( $post_id );
			if ( $thumb_id > 0 ) {
				$ids[] = $thumb_id;
			}
		}

		return array_values( array_unique( $ids ) );
	}

	/* ------------------------------------------------------------------
	 * Cột trong danh sách admin
	 * ----------------------------------------------------------------*/

	// Cột Ảnh đã có sẵn từ theme (inc/admin/class-admin.php, cột 'thumbnail') nên không thêm lại ở đây.
	public function admin_columns( $columns ) {
		$new = [];
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['th_price']  = 'Thiết kế trọn gói';
				$new['th_width']  = 'Mặt tiền';
				$new['th_floors'] = 'Số tầng';
			}
		}
		return $new;
	}

	public function admin_column_content( $column, $post_id ) {
		switch ( $column ) {
			case 'th_price':
				$specs = self::get_specs( $post_id );
				echo $specs['price'] ? esc_html( self::format_price( $specs['price'] ) ) : '&mdash;';
				break;
			case 'th_width':
				$specs = self::get_specs( $post_id );
				echo $specs['width'] ? esc_html( self::format_width( $specs['width'] ) ) : '&mdash;';
				break;
			case 'th_floors':
				$specs = self::get_specs( $post_id );
				echo $specs['floors'] ? esc_html( $specs['floors'] . ' tầng' ) : '&mdash;';
				break;
		}
	}

	public function admin_sortable_columns( $columns ) {
		$columns['th_price']  = 'th_price';
		$columns['th_width']  = 'th_width';
		$columns['th_floors'] = 'th_floors';
		return $columns;
	}

	/**
	 * Sắp xếp theo giá / ngang / tầng. Dùng meta_query "có HOẶC chưa có meta" để bài chưa nhập vẫn hiện
	 * (orderby meta_key đơn thuần sẽ làm các bài chưa có meta biến mất khỏi danh sách).
	 */
	public function admin_sort( \WP_Query $query ) {
		if ( ! is_admin() || ! $query->is_main_query() || self::POST_TYPE !== $query->get( 'post_type' ) ) {
			return;
		}

		$map     = [ 'th_price' => '_th_price', 'th_width' => '_th_width', 'th_floors' => '_th_floors' ];
		$orderby = (string) $query->get( 'orderby' );
		if ( ! isset( $map[ $orderby ] ) ) {
			return;
		}

		$query->set( 'meta_query', [
			'relation' => 'OR',
			'th_sort'  => [ 'key' => $map[ $orderby ], 'type' => 'NUMERIC', 'compare' => 'EXISTS' ],
			[ 'key' => $map[ $orderby ], 'compare' => 'NOT EXISTS' ],
		] );
		$query->set( 'orderby', 'th_sort' );
	}

	/* ------------------------------------------------------------------
	 * Assets (chỉ trang chi tiết Nhà phố)
	 * ----------------------------------------------------------------*/

	public function enqueue_assets() {
		if ( ! is_singular( self::POST_TYPE ) ) {
			return;
		}

		$css = THEME_DIR . '/assets/css/townhouse.css';
		$js  = THEME_DIR . '/assets/js/townhouse.js';

		wp_enqueue_style( 'hv-townhouse', THEME_URI . '/assets/css/townhouse.css', [ 'TranSon' ], file_exists( $css ) ? filemtime( $css ) : null );
		wp_enqueue_script( 'hv-townhouse', THEME_URI . '/assets/js/townhouse.js', [ 'jquery', 'owlcarousel' ], file_exists( $js ) ? filemtime( $js ) : null, true );

		$recaptcha_keys = Common::get_recaptcha_keys();

		wp_localize_script( 'hv-townhouse', 'HVTownhouse', [
			'endpoint'    => esc_url_raw( rest_url( 'theme-api/v1/townhouse/consult' ) ),
			'sitekey'     => $recaptcha_keys['sitekey'],
			'action'      => self::RECAPTCHA_ACTION,
			'successText' => (string) fw_get_db_settings_option( 'townhouse_form_success_text', 'Đã gửi' ),
			'errorText'   => 'Gửi chưa thành công, vui lòng thử lại.',
			'phoneText'   => 'Số điện thoại không hợp lệ.',
		] );
	}

	/* ------------------------------------------------------------------
	 * REST: form đăng ký tư vấn
	 * ----------------------------------------------------------------*/

	public function register_routes() {
		register_rest_route( 'theme-api/v1', '/townhouse/consult', [
			'methods'             => \WP_REST_Server::CREATABLE, // POST
			'callback'            => [ $this, 'handle_consult' ],
			// Form công khai cho khách chưa đăng nhập; bảo vệ bằng reCAPTCHA + honeypot + rate limit.
			// Cố ý KHÔNG dùng nonce wp_rest: trang được cache thì nonce cũ làm khách bị từ chối oan.
			'permission_callback' => '__return_true',
		] );
	}

	private static function error( $message, $status ) {
		return new \WP_REST_Response( [ 'code' => 0, 'msg' => $message ], $status );
	}

	public function handle_consult( \WP_REST_Request $request ) {

		// 1. Honeypot: bot điền ô ẩn => giả vờ thành công, không làm gì.
		if ( '' !== trim( (string) $request->get_param( 'website' ) ) ) {
			return new \WP_REST_Response( [ 'code' => 1, 'msg' => '' ], 200 );
		}

		// 2. reCAPTCHA v3
		if ( ! Common::recaptcha_verify( (string) $request->get_param( 'token' ), 0.5, self::RECAPTCHA_ACTION ) ) {
			return self::error( 'Chưa xác minh được bạn không phải robot.', 403 );
		}

		// 3. Giới hạn số lần gửi theo IP
		$rate_key = 'hv_th_lead_' . md5( get_user_ip_address() );
		if ( (int) get_transient( $rate_key ) >= self::RATE_LIMIT_MAX ) {
			return self::error( 'Gửi quá nhiều lần, vui lòng thử lại sau.', 429 );
		}

		// 4. Validate: bài phải là Nhà phố đã đăng, không đặt mật khẩu. Mọi thông tin về bài lấy từ DB, không tin client.
		$post_id = absint( $request->get_param( 'post_id' ) );
		$post    = $post_id ? get_post( $post_id ) : null;

		if ( ! $post || self::POST_TYPE !== $post->post_type || 'publish' !== $post->post_status || '' !== $post->post_password ) {
			return self::error( 'Không tìm thấy nội dung cần tư vấn.', 400 );
		}

		$phone = sanitize_phone_number( sanitize_text_field( wp_unslash( (string) $request->get_param( 'phone' ) ) ) );
		if ( '' === $phone ) {
			return self::error( 'Số điện thoại không hợp lệ.', 400 );
		}

		$success = new \WP_REST_Response( [
			'code' => 1,
			'msg'  => (string) fw_get_db_settings_option( 'townhouse_form_success_text', '' ),
		], 200 );

		// Bấm gửi 2 lần liên tiếp (cùng SĐT, cùng bài): coi như đã gửi, không tạo thêm lead / mail.
		$dup_key = 'hv_th_dup_' . md5( $phone . '|' . $post_id );
		if ( get_transient( $dup_key ) ) {
			return $success;
		}

		$url      = mb_substr( esc_url_raw( (string) $request->get_param( 'url' ) ), 0, 1000 );
		$referrer = self::get_referrer( $url );

		$ad = '';
		if ( preg_match( '/utm_content=([^,&]+)/', $referrer, $matches ) ) {
			$ad = sanitize_text_field( str_replace( '+', ' ', $matches[1] ) );
		}

		$lead = [
			'post_id'    => $post_id,
			'post_title' => html_entity_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES, 'UTF-8' ),
			'phone'      => $phone,
			'source'     => self::detect_source( $referrer ),
			'ad'         => $ad,
			'url'        => $url,
			'referrer'   => $referrer,
		];

		// 5. Lưu DB TRƯỚC khi gửi mail: mail lỗi thì lead vẫn còn.
		$row_id = Townhouse_Lead_Store::insert( $lead );
		if ( ! $row_id ) {
			return self::error( 'Không lưu được yêu cầu, vui lòng thử lại.', 500 );
		}

		// 6. Gửi mail: To = admin, Cc = admin2 (cùng kiểu các form khác của theme)
		$sent = wp_mail(
			get_bloginfo( 'admin_email' ),
			self::mail_subject( $lead ),
			self::build_mail_body( $post, $lead ),
			self::mail_headers()
		);

		Townhouse_Lead_Store::set_mail_status( $row_id, $sent ? Townhouse_Lead_Store::MAIL_SENT : Townhouse_Lead_Store::MAIL_FAILED );
		if ( ! $sent ) {
			error_log( 'HomeViet townhouse: lead #' . $row_id . ' đã lưu nhưng gửi email lỗi.' );
		}

		set_transient( $rate_key, (int) get_transient( $rate_key ) + 1, self::RATE_LIMIT_WINDOW );
		set_transient( $dup_key, 1, self::DUPLICATE_WINDOW );

		/**
		 * Hook: khách gửi form đăng ký tư vấn Nhà phố và lead đã được lưu vào DB.
		 *
		 * Chỉ chạy với lead hợp lệ: KHÔNG chạy với bot dính honeypot, reCAPTCHA trượt, vượt giới hạn gửi,
		 * dữ liệu không hợp lệ hay lượt bấm trùng. Chạy trong REST request của khách nên đọc được cookie
		 * trình duyệt (_fbc, _fbp, ttclid...). Chưa có handler nào móc vào (tracking làm ở đợt sau), ví dụ:
		 *   add_action( 'homeviet_townhouse_lead_submitted', function( $row_id, $lead ) { ... }, 10, 2 );
		 *
		 * @param int   $row_id ID dòng trong bảng hv_townhouse_lead.
		 * @param array $lead {
		 *     @type int    $post_id    ID bài Nhà phố.
		 *     @type string $post_title Tên bài.
		 *     @type string $phone      SĐT đã chuẩn hoá (0xxxxxxxxx).
		 *     @type string $source     Facebook / Google / Youtube / Zalo / Tiktok / (Không xác định).
		 *     @type string $ad         utm_content của quảng cáo (nếu có).
		 *     @type string $url        Trang khách đang xem khi gửi.
		 *     @type string $referrer   Chuỗi nguồn (cookie _ref đã giải mã + url).
		 *     @type bool   $mail_sent  wp_mail() có trả true không.
		 * }
		 */
		do_action( 'homeviet_townhouse_lead_submitted', $row_id, $lead + [ 'mail_sent' => (bool) $sent ] );

		return $success;
	}

	/** Cookie _ref do JS của theme ghi (base64), nối thêm url trang gửi: cùng cách các form khác đang làm. */
	private static function get_referrer( $url ) {
		$ref = isset( $_COOKIE['_ref'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['_ref'] ) ) : '';
		return mb_substr( sanitize_text_field( urldecode( base64_decode( $ref ) . ',' . $url ) ), 0, 2000 );
	}

	/** Nguồn truy cập, theo cách các form khác của theme đang làm. */
	private static function detect_source( $referrer ) {
		if ( false !== strpos( $referrer, 'facebook' ) || false !== strpos( $referrer, 'fbclid' ) ) {
			return 'Facebook';
		}
		if ( false !== strpos( $referrer, 'google' ) || false !== strpos( $referrer, 'gclid' ) ) {
			return 'Google';
		}
		if ( false !== strpos( $referrer, 'youtube' ) ) {
			return 'Youtube';
		}
		if ( false !== strpos( $referrer, 'zalo' ) ) {
			return 'Zalo';
		}
		if ( false !== strpos( $referrer, 'tiktok' ) ) {
			return 'Tiktok';
		}
		return '(Không xác định)';
	}

	private static function mail_headers() {
		$headers = [ 'Content-Type: text/html; charset=UTF-8' ];
		foreach ( Common::get_admin2_email() as $cc ) {
			if ( is_email( $cc ) ) {
				$headers[] = 'Cc: ' . $cc;
			}
		}
		return $headers;
	}

	private static function mail_subject( array $lead ) {
		// Subject không được chứa xuống dòng
		$title = trim( preg_replace( '/\s+/', ' ', $lead['post_title'] ) );
		return '[ ' . $lead['phone'] . ' ] Đăng ký tư vấn Nhà phố: ' . $title;
	}

	private static function build_mail_body( \WP_Post $post, array $lead ) {
		$specs = self::get_specs( $post->ID );

		// Ảnh đại diện; chưa có thì lấy ảnh đầu danh sách. Cỡ large (không dùng full) để mail nhẹ.
		$thumb_id = (int) get_post_thumbnail_id( $post );
		if ( ! $thumb_id ) {
			$ids      = self::get_gallery_ids( $post->ID );
			$thumb_id = $ids ? (int) $ids[0] : 0;
		}
		$thumb = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'large' ) : '';

		$user_agent = get_user_agent();

		ob_start();
		?>
		<p style="font-weight:bold;">Đăng ký tư vấn Nhà phố</p>
		<p>Khách hàng gửi yêu cầu tư vấn (chỉ để lại số điện thoại).</p>
		<p>Số điện thoại: <a href="<?php echo esc_attr( 'tel:' . $lead['phone'] ); ?>"><strong><?php echo esc_html( $lead['phone'] ); ?></strong></a></p>
		<p>Mẫu nhà phố: <a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( $lead['post_title'] ); ?></a></p>
		<?php if ( $specs['price'] ) : ?>
			<p>Thiết kế trọn gói: <?php echo esc_html( self::format_price( $specs['price'] ) ); ?></p>
		<?php endif; ?>
		<?php if ( $specs['width'] ) : ?>
			<p>Mặt tiền: <?php echo esc_html( self::format_width( $specs['width'] ) ); ?></p>
		<?php endif; ?>
		<?php if ( $specs['floors'] ) : ?>
			<p>Số tầng: <?php echo esc_html( $specs['floors'] ); ?></p>
		<?php endif; ?>
		<?php if ( '' !== $specs['style'] ) : ?>
			<p>Phong cách: <?php echo esc_html( $specs['style'] ); ?></p>
		<?php endif; ?>
		<?php if ( $thumb ) : ?>
			<p>Ảnh mẫu:</p>
			<p><img src="<?php echo esc_url( $thumb ); ?>" alt="" width="600" style="width:100%;max-width:600px;height:auto;"></p>
		<?php endif; ?>
		<p>-------------</p>
		<p>Email gửi từ website: <?php echo esc_url( home_url() ); ?></p>
		<p>Trang gửi: <?php echo esc_html( $lead['url'] ); ?></p>
		<p>Nguồn: <?php echo esc_html( $lead['source'] ); ?></p>
		<p>Quảng cáo: <?php echo esc_html( $lead['ad'] ); ?></p>
		<p>Thiết bị: <?php echo esc_html( $user_agent ); ?></p>
		<?php
		return ob_get_clean();
	}

	public static function instance() {
		if ( empty( self::$instance ) ) {
			self::$instance = new self;
		}

		return self::$instance;
	}
}

Townhouse::instance();
