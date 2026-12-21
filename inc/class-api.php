<?php
namespace HomeViet;

class API {

	// Thời gian cache số lượt xem lấy từ WP Statistics (posts_views)
	const VIEWS_CACHE_TTL = 15 * MINUTE_IN_SECONDS;

	private static $instance = null;

	private function __construct() {
		add_action( 'rest_api_init', [__CLASS__, 'rest_api_init'] );
	}

	public static function rest_api_init() {

		register_rest_route('theme-api/v1', '/cprojects/masonry_loadmore', [
			'methods'  => 'POST',
			'callback' => [__CLASS__, 'cprojects_masonry_loadmore'],
			'permission_callback' => '__return_true',
		]);

		register_rest_route('theme-api/v1', '/projects/masonry_loadmore', [
			'methods'  => 'POST',
			'callback' => [__CLASS__, 'projects_masonry_loadmore'],
			'permission_callback' => '__return_true',
		]);

		register_rest_route('theme-api/v1', '/portfolios/masonry_loadmore', [
			'methods'  => 'POST',
			'callback' => [__CLASS__, 'portfolios_masonry_loadmore'],
			'permission_callback' => '__return_true',
		]);

		register_rest_route('theme-api/v1', '/interior_parts/masonry_loadmore', [
			'methods'  => 'POST',
			'callback' => [__CLASS__, 'interior_parts_masonry_loadmore'],
			'permission_callback' => '__return_true',
		]);

		// Sofa / Giường / Bàn ăn: /{type}s/masonry_loadmore và /{type}s/push_to_top
		// (danh sách loại ở inc/class-products.php). Trước đây push_to_top chỉ có cho furnitures
		// nên nút "Đẩy lên đầu" của Giường / Bàn ăn gọi vào route không tồn tại (404).
		foreach (Products::names() as $product_type) {
			register_rest_route('theme-api/v1', '/'.$product_type.'s/masonry_loadmore', [
				'methods'  => 'POST',
				'callback' => function( \WP_REST_Request $request ) use ( $product_type ) {
					return self::masonry_loadmore($request, $product_type);
				},
				'permission_callback' => '__return_true',
			]);

			register_rest_route('theme-api/v1', '/'.$product_type.'s/push_to_top', [
				'methods'  => 'POST',
				'callback' => function( \WP_REST_Request $request ) use ( $product_type ) {
					return self::push_to_top($request, $product_type);
				},
				'permission_callback' => [__CLASS__, 'push_to_top_permission'],
			]);
		}

		register_rest_route('theme-api/v1', '/posts/masonry_loadmore', [
			'methods'  => 'POST',
			'callback' => [__CLASS__, 'posts_masonry_loadmore'],
			'permission_callback' => '__return_true',
		]);

		register_rest_route('theme-api/v1', '/interiors/masonry_loadmore', [
			'methods'  => 'POST',
			'callback' => [__CLASS__, 'interiors_masonry_loadmore'],
			'permission_callback' => '__return_true',
		]);

		register_rest_route('theme-api/v1', '/constructions/masonry_loadmore', [
			'methods'  => 'POST',
			'callback' => [__CLASS__, 'constructions_masonry_loadmore'],
			'permission_callback' => '__return_true',
		]);

		register_rest_route('theme-api/v1', '/posts/views', [
			'methods'  => 'POST',
			'callback' => [__CLASS__, 'posts_views'],
			'permission_callback' => '__return_true',
		]);

		register_rest_route('theme-api/v1', '/posts/change_fb_publish_date', [
			'methods'  => 'POST',
			'callback' => [__CLASS__, 'change_fb_publish_date'],
			'permission_callback' => [__CLASS__, 'change_fb_publish_date_permission'],
		]);

		register_rest_route('theme-api/v1', '/posts/push_to_top', [
			'methods'  => 'POST',
			'callback' => [__CLASS__, 'posts_push_to_top'],
			'permission_callback' => [__CLASS__, 'push_to_top_permission'],
		]);

		register_rest_route('theme-api/v1', '/interiors/push_to_top', [
			'methods'  => 'POST',
			'callback' => [__CLASS__, 'interiors_push_to_top'],
			'permission_callback' => [__CLASS__, 'push_to_top_permission'],
		]);

		register_rest_route('theme-api/v1', '/constructions/push_to_top', [
			'methods'  => 'POST',
			'callback' => [__CLASS__, 'constructions_push_to_top'],
			'permission_callback' => [__CLASS__, 'push_to_top_permission'],
		]);
	}

	/**
	 * Gộp 4 hàm *_push_to_top (trước đây chép y hệt nhau, chỉ khác tên template).
	 * Chỉ administrator được gọi (xem push_to_top_permission).
	 */
	private static function push_to_top( \WP_REST_Request $request, $template ) {
		global $wpdb;

		$response = [
			'status' => '',
			'html' => ''
		];

		$id = absint($request->get_param('id'));
		$args = $request->get_param('args');
		$args = is_array($args) ? $args : [];

		if(!$id) {
			return $response;
		}

		$top_args = $args;
		$top_args['paged'] = 1;
		$top_args['posts_per_page'] = 1;
		$top_args['orderby'] = 'date';
		$top_args['order'] = 'DESC';

		$top_post = get_posts( $top_args );

		// Trước đây $top_post[0] được truy cập thẳng: danh sách rỗng sẽ gây lỗi PHP.
		if(empty($top_post)) {
			return $response;
		}

		$max_date = date('Y-m-d H:i:s', strtotime($top_post[0]->post_date.' +1 minute'));

		// Cố ý cập nhật trực tiếp bằng $wpdb (không dùng wp_update_post) để KHÔNG kích hoạt
		// hook save_post - các hook đó sẽ đổi lại post_name theo ngày đăng.
		// Cập nhật cả post_date_gmt để đồng bộ (RSS, sitemap, REST dùng giá trị GMT).
		$update = $wpdb->update(
			$wpdb->posts,
			[
				'post_date' => $max_date,
				'post_date_gmt' => get_gmt_from_date($max_date),
			],
			['ID' => $id],
			['%s', '%s'],
			['%d']
		);

		clean_post_cache($id);

		if($update) {

			$args['paged'] = 1;

			$query = new \WP_Query($args);

			ob_start();

			if($query->have_posts()) {
				set_query_var( 'args', $args );
				while($query->have_posts()) {
					$query->the_post();
					get_template_part($template, 'loop');
				}
				wp_reset_postdata();
			}

			$response['html'] = ob_get_clean();
		}

		return $response;
	}

	public static function constructions_push_to_top( \WP_REST_Request $request ) {
		return self::push_to_top($request, 'construction');
	}

	public static function interiors_push_to_top( \WP_REST_Request $request ) {
		return self::push_to_top($request, 'interior');
	}

	public static function posts_push_to_top( \WP_REST_Request $request ) {
		return self::push_to_top($request, 'post');
	}

	public static function push_to_top_permission() {
		return has_role('administrator');
	}

	public static function change_fb_publish_date( \WP_REST_Request $request ) {
		$post_id = ($request->has_param('post_id'))?absint($request->get_param('post_id')):0;
		$fb_publish_date = ($request->has_param('fb_publish_date'))?sanitize_text_field($request->get_param('fb_publish_date')):'';

		$response = [
			'status' => '',
			'fb_publish_date' => $fb_publish_date
		];

		if(!$post_id){
			$response['status'] = 'post null';
			return $response; // trước đây thiếu return nên vẫn ghi meta vào post 0
		}

		update_post_meta($post_id, '_fb_publish_date', $fb_publish_date);
		wp_cache_delete( $post_id, 'post' );

		$response['status'] = 'ok';

		return $response;
	}

	public static function change_fb_publish_date_permission() {
		return current_user_can('edit_posts');
	}

	public static function posts_views( \WP_REST_Request $request ) {
		$response = [
			'status' => '',
			'views' => []
		];

		$ids = $request->get_param('ids');

		// Endpoint công khai: ép về mảng, bỏ trùng/bỏ 0 và giới hạn số lượng để không bị
		// gọi với hàng nghìn ID (mỗi ID là 1 lần đếm lượt xem). array_map trên chuỗi cũng
		// từng gây lỗi nghiêm trọng (TypeError) khi ids không phải mảng.
		$ids = is_array($ids) ? array_slice(array_unique(array_filter(array_map('absint', $ids))), 0, 100) : [];

		if($ids) {
			$base = intval(fw_get_db_settings_option('product_views',0));
			$viewsModel = class_exists('\WP_Statistics\Models\ViewsModel') ? new \WP_Statistics\Models\ViewsModel() : null;

			foreach ($ids as $id) {
				$hits = $base + intval(fw_get_db_post_option($id, 'views'));

				if($viewsModel) {
					// countViews() là 1 câu SQL trên bảng thống kê (ngày càng lớn), chạy cho từng ID ở MỖI lượt xem
					// trang danh sách và không được page cache che => cache theo bài trong VIEWS_CACHE_TTL.
					// Con số hiển thị trễ tối đa ~15 phút, không ảnh hưởng việc WP Statistics ghi nhận lượt xem.
					$cache_key = 'hv_pv_' . $id;
					$stat_hits = get_transient($cache_key);
					if (false === $stat_hits) {
						$stat_hits = (int) $viewsModel->countViews([
							'resource_type' => 'post',
							'post_id'       => $id,
							'date'          => 'total',
							'post_type'     => '',
						]);
						set_transient($cache_key, $stat_hits, self::VIEWS_CACHE_TTL);
					}
					$hits += (int) $stat_hits;
				}

				$response['views']['hits'.$id] = format_k_number($hits);
			}
		}

		return $response;
	}

	/**
	 * Gộp logic "Xem thêm" của 8 loại bài viết vào một hàm.
	 * Trước đây mỗi loại một bản sao gần y hệt (chỉ khác tên template).
	 *
	 * BẢO MẬT: endpoint này công khai (permission_callback = __return_true) nên $args do
	 * client gửi lên KHÔNG được tin. $args phải kèm chữ ký HMAC (sig) do server cấp lúc in
	 * nút "Xem thêm"; sai chữ ký => từ chối. Nhờ vậy khách không thể tự đổi post_status,
	 * post_type, post__in, posts_per_page=-1... để đọc bài nháp/riêng tư hoặc làm nặng DB.
	 */
	private static function masonry_loadmore( \WP_REST_Request $request, $template, $is_fetch = false ) {
		$args = $request->get_param('args');
		$sig  = $request->get_param('sig');

		if ( ! self::verify_args($args, $sig) ) {
			return new \WP_Error('invalid_args', 'Tham số không hợp lệ.', ['status' => 403]);
		}

		$response = [
			'status' => '',
			'html' => ''
		];

		$args['paged'] = max(1, absint($request->get_param('page')));

		// Endpoint chỉ trả HTML, không dùng tổng số bài/trang => bỏ câu đếm SQL_CALC_FOUND_ROWS
		$args['no_found_rows'] = true;

		$query = new \WP_Query($args);

		ob_start();

		if($query->have_posts()) {
			set_query_var( 'args', $args );
			if($is_fetch) {
				set_query_var( 'is_fetch', 1 );
			}
			while($query->have_posts()) {
				$query->the_post();
				get_template_part($template, 'loop');
			}
			wp_reset_postdata();
			if($is_fetch) {
				set_query_var( 'is_fetch', 0 );
			}
		}

		$response['html'] = ob_get_clean();

		return $response;
	}

	public static function constructions_masonry_loadmore( \WP_REST_Request $request ) {
		return self::masonry_loadmore($request, 'construction');
	}

	public static function interiors_masonry_loadmore( \WP_REST_Request $request ) {
		return self::masonry_loadmore($request, 'interior', true);
	}

	public static function cprojects_masonry_loadmore( \WP_REST_Request $request ) {
		return self::masonry_loadmore($request, 'cproject');
	}

	public static function projects_masonry_loadmore( \WP_REST_Request $request ) {
		return self::masonry_loadmore($request, 'project');
	}

	public static function portfolios_masonry_loadmore( \WP_REST_Request $request ) {
		return self::masonry_loadmore($request, 'portfolio');
	}

	public static function interior_parts_masonry_loadmore( \WP_REST_Request $request ) {
		return self::masonry_loadmore($request, 'interior_part');
	}

	public static function posts_masonry_loadmore( \WP_REST_Request $request ) {
		return self::masonry_loadmore($request, 'post', true);
	}

	/**
	 * Chuẩn hoá args về đúng dạng sau khi đi qua JSON (encode -> decode -> encode) để chữ ký
	 * giống nhau ở cả lúc in nút (PHP) lẫn lúc xác thực (args đã đi qua JS và JSON.stringify).
	 */
	private static function canonical_args( $args ) {
		return wp_json_encode( json_decode( wp_json_encode($args), true ) );
	}

	/**
	 * Tạo chữ ký cho args của WP_Query. Dùng khi in nút "Xem thêm":
	 * data-sig="<?=esc_attr(\HomeViet\API::sign_args($query->query))?>"
	 */
	public static function sign_args( $args ) {
		return hash_hmac( 'sha256', self::canonical_args($args), wp_salt('auth') );
	}

	public static function verify_args( $args, $sig ) {
		return is_array($args)
			&& is_string($sig)
			&& '' !== $sig
			&& hash_equals( self::sign_args($args), $sig );
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}

}
API::instance();