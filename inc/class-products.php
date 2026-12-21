<?php
namespace HomeViet;

/**
 * Registry các loại "sản phẩm nội thất" dùng chung MỘT bộ code:
 * Sofa (furniture), Giường ngủ (giuong), Bàn ăn (banan).
 *
 * Trước đây mỗi loại là một bản chép y hệt (ajax, tracking, modal, REST, JS, admin, options...),
 * chỉ khác tên post type. Giờ mọi nơi đọc danh sách loại từ đây và chạy theo tham số $type.
 *
 * QUY ƯỚC TÊN (giữ nguyên như code cũ để không mất dữ liệu đã lưu, không phải sửa CSS/GTM):
 * - Post type: {type}            Taxonomy: {type}_cat
 * - Option Unyson / wp_options:  {type}_allow_order, {type}_price, single_{type}_footer, ...
 * - Hook:   wp_ajax_order_{type}, filter order_{type}_submit, shortcode [order_{type}]
 * - REST:   theme-api/v1/{type}s/masonry_loadmore, theme-api/v1/{type}s/push_to_top
 * - HTML:   #order-{type}, #frm-order-{type}, .{type}s-masonry, .{type}-push-to-top, .{type}-price ...
 * - JS:     danh sách loại truyền qua biến theme.product_types (inc/class-head.php)
 *
 * NƠI ĐỌC REGISTRY:
 *   inc/class-custom-types.php        đăng ký post type + taxonomy
 *   inc/class-ajax.php                wp_ajax_order_{type}
 *   inc/class-ads.php                 Meta CAPI (fb_event) + TikTok khi gửi form đặt mua
 *   inc/class-api.php                 REST masonry_loadmore, push_to_top
 *   inc/class-footer.php              modal #order-{type}
 *   inc/class-shortcode.php           [order_{type}]
 *   inc/class-template-tags.php       product_type_list(), product_type_cost()
 *   inc/class-header.php              menu theo loại
 *   inc/admin/class-admin-products.php  cột, sửa nhanh, metabox ở admin
 *   template-parts/product/*.php      loop, single, shortcode list
 *   framework-customizations/...      options bài viết, options shortcode
 *
 * THÊM MỘT LOẠI MỚI (vd 'tuao'):
 * 1. Khai báo ở self::TYPES.
 * 2. Tạo các file mỏng (copy từ loại giuong, đổi tên) - Unyson/WordPress tìm file theo tên nên bắt buộc có,
 *    nhưng mỗi file chỉ 1-3 dòng:
 *    single-tuao.php, tuao-loop.php,
 *    framework-customizations/theme/options/tuao-settings.php (+ thêm vào options/settings.php),
 *    framework-customizations/theme/options/posts/tuao.php,
 *    framework-customizations/extensions/shortcodes/shortcodes/tuaos/ (config.php, options.php, views/view.php, static/img).
 * 3. Thêm selector CSS (.tuao-masonry, .tuao-price ...) ở assets/css/main.css, selector .tuaos-masonry ở
 *    framework-customizations/extensions/shortcodes/shortcodes/category-posts-tabs/static/js/scripts.js
 *    (+ includes/sources.php nếu muốn có tab), rồi vào Cài đặt > Đường dẫn tĩnh bấm Lưu.
 *    assets/js/main.js đọc danh sách loại qua theme.product_types nên không phải sửa.
 */
final class Products {

	const TYPES = [
		'furniture' => [
			'label'      => 'SOFA',        // tên post type trong admin
			'tax_label'  => 'Sofa',        // "Phân loại Sofa"
			'slug'       => 'sofa',        // rewrite slug post type
			'cat_slug'   => 'loai-sofa',   // rewrite slug taxonomy
			'fb_event'   => 'MuaSofa',     // Meta CAPI custom event khi gửi form đặt mua
		],
		'giuong' => [
			'label'      => 'Giường ngủ',
			'tax_label'  => 'Giường',
			'slug'       => 'giuong',
			'cat_slug'   => 'loai-giuong',
			'fb_event'   => 'MuaGiuong',
		],
		'banan' => [
			'label'      => 'Bàn ăn',
			'tax_label'  => 'Bàn ăn',
			'slug'       => 'banan',
			'cat_slug'   => 'loai-ban-an',
			'fb_event'   => 'MuaBanan',
		],
	];

	/** Danh sách post type: ['furniture', 'giuong', 'banan'] */
	public static function names() {
		return array_keys( self::TYPES );
	}

	public static function exists( $type ) {
		return is_string( $type ) && isset( self::TYPES[ $type ] );
	}

	/** Lấy cấu hình của 1 loại; $key rỗng => trả cả mảng. */
	public static function get( $type, $key = '' ) {
		if ( ! self::exists( $type ) ) {
			return null;
		}
		if ( '' === $key ) {
			return self::TYPES[ $type ];
		}
		return self::TYPES[ $type ][ $key ] ?? null;
	}

	/**
	 * Nạp file định nghĩa option Unyson dùng chung (inc/products/options-{name}.php)
	 * và trả về mảng $options. File dùng chung đọc biến $type, $cfg.
	 *
	 * Dùng trong các file mỏng của Unyson, vd framework-customizations/theme/options/posts/giuong.php:
	 *   $options = \HomeViet\Products::options( 'post', 'giuong' );
	 *
	 * (Theme Settings dùng hàm hv_product_type_settings_options() ở
	 *  framework-customizations/theme/options/includes/product-type-settings.php)
	 *
	 * @param string $name  post | shortcode
	 * @param string $type  furniture | giuong | banan
	 */
	public static function options( $name, $type ) {
		if ( ! self::exists( $type ) ) {
			return [];
		}
		$file = THEME_DIR . '/inc/products/options-' . sanitize_key( $name ) . '.php';
		if ( ! file_exists( $file ) ) {
			return [];
		}
		$cfg = self::get( $type );
		return (array) include $file;
	}
}
