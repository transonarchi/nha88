<?php
namespace HomeViet;

class Custom_Types {

	private static $instance = null;

	private function __construct() {

		if ( is_admin() ) {
			add_action( 'admin_menu', [$this, '_admin_action_rename_menu'], 9999 );
		}
		add_action( 'admin_head', [$this, 'admin_menu_highlight'] );

		add_action( 'init', [$this, '_theme_action_register_taxonomy'], 10 );

		// đặt thứ tự hook là 10 để các plugin có thể nhận được các type tùy biến
		add_action( 'init', [$this, '_theme_action_register_custom_type_10'], 10 );

		// đặt thứ tự hook là 9999 để có thể đảm bảo lần chỉnh cuối nhất
		add_action( 'init', [$this, '_theme_action_change_object_content_labels'], 9999 );
	
	}

	/**
	 * Changes the labels value od the posts type: post from Post to Blog Post
	 * @internal
	 */
	public function _theme_action_change_object_content_labels() {
		global $wp_post_types, $wp_taxonomies;
		
		if( isset($wp_post_types['post']) && is_object( $wp_post_types['post']) && !empty($wp_post_types['post']->labels)) {
			$wp_post_types['post']->labels->name               = 'Kiến trúc';
			$wp_post_types['post']->labels->singular_name      = 'Kiến trúc';
			$wp_post_types['post']->labels->add_new            = 'Thêm Kiến trúc';
			$wp_post_types['post']->labels->add_new_item       = 'Thêm Kiến trúc mới';
			$wp_post_types['post']->labels->all_items          = 'Tất cả các Kiến trúc';
			$wp_post_types['post']->labels->edit_item          = 'Sửa Kiến trúc';
			$wp_post_types['post']->labels->name_admin_bar     = 'Kiến trúc';
			$wp_post_types['post']->labels->menu_name          = 'Kiến trúc';
			$wp_post_types['post']->labels->new_item           = 'Kiến trúc mới';
			$wp_post_types['post']->labels->not_found          = 'Không có Kiến trúc nào';
			$wp_post_types['post']->labels->not_found_in_trash = 'Không có Kiến trúc nào trong thùng rác';
			$wp_post_types['post']->labels->search_items       = 'Tìm Kiến trúc';
			$wp_post_types['post']->labels->view_item          = 'Xem Kiến trúc';
		}

		if( isset($wp_taxonomies['category']) && is_object( $wp_taxonomies['category']) && !empty($wp_taxonomies['category']->labels) ) {
			$wp_taxonomies['category']->label = 'Phân loại Kiến trúc';
			$wp_taxonomies['category']->labels->name = 'Phân loại Kiến trúc';
			$wp_taxonomies['category']->labels->singular_name = 'Phân loại Kiến trúc';
			$wp_taxonomies['category']->labels->add_new = 'Thêm Phân loại Kiến trúc';
			$wp_taxonomies['category']->labels->add_new_item = 'Thêm Phân loại Kiến trúc';
			$wp_taxonomies['category']->labels->edit_item = 'Sửa Phân loại Kiến trúc';
			$wp_taxonomies['category']->labels->new_item = 'Phân loại Kiến trúc';
			$wp_taxonomies['category']->labels->view_item = 'Xem Phân loại Kiến trúc';
			$wp_taxonomies['category']->labels->search_items = 'Tìm Phân loại Kiến trúc';
			$wp_taxonomies['category']->labels->not_found = 'Không có Phân loại Kiến trúc nào được tìm thấy';
			$wp_taxonomies['category']->labels->not_found_in_trash = 'Không có Phân loại Kiến trúc nào trong thùng rác';
			$wp_taxonomies['category']->labels->all_items = 'Tất cả Phân loại Kiến trúc';
			$wp_taxonomies['category']->labels->menu_name = 'Phân loại';
			$wp_taxonomies['category']->labels->name_admin_bar = 'Phân loại Kiến trúc';
		}

		if( isset($wp_taxonomies['post_tag']) && is_object( $wp_taxonomies['post_tag']) && !empty($wp_taxonomies['post_tag']->labels) ) {
			$wp_taxonomies['post_tag']->label = 'Đặc điểm';
			$wp_taxonomies['post_tag']->labels->name = 'Đặc điểm';
			$wp_taxonomies['post_tag']->labels->singular_name = 'Đặc điểm';
			$wp_taxonomies['post_tag']->labels->add_new = 'Thêm đặc điểm';
			$wp_taxonomies['post_tag']->labels->add_new_item = 'Thêm đặc điểm';
			$wp_taxonomies['post_tag']->labels->edit_item = 'Sửa đặc điểm';
			$wp_taxonomies['post_tag']->labels->new_item = 'Loại nhà';
			$wp_taxonomies['post_tag']->labels->view_item = 'Xem đặc điểm';
			$wp_taxonomies['post_tag']->labels->search_items = 'Tìm đặc điểm';
			$wp_taxonomies['post_tag']->labels->not_found = 'Không có đặc điểm nào được tìm thấy';
			$wp_taxonomies['post_tag']->labels->not_found_in_trash = 'Không có đặc điểm nào trong thùng rác';
			$wp_taxonomies['post_tag']->labels->all_items = 'Tất cả đặc điểm';
			$wp_taxonomies['post_tag']->labels->menu_name = 'Đặc điểm';
			$wp_taxonomies['post_tag']->labels->name_admin_bar = 'Đặc điểm';
		}	
		
	}

	public function _theme_action_register_custom_type_10() {
		$args = array(
			'labels'              => array(
				'name'               => 'Dự án mới',
				'singular_name'      => 'Dự án mới',
				'add_new'            => 'Thêm mới Dự án mới',
				'add_new_item'       => 'Thêm mới Dự án mới',
				'edit_item'          => 'Sửa Dự án mới',
				'new_item'           => 'Dự án mới mới',
				'view_item'          => 'Xem Dự án mới',
				'search_items'       => 'Tìm Dự án mới',
				'not_found'          => 'Không có Dự án mới nào',
				'not_found_in_trash' => 'Không có Dự án mới nào trong Thùng rác',
				'parent_item_colon'  => 'Dự án mới cha:',
				'menu_name'          => 'Dự án mới',
			),
			'hierarchical'        => false,
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_admin_bar'   => true,
			'menu_position'       => 3,
			'menu_icon'           => 'dashicons-admin-post',
			'show_in_nav_menus'   => true,
			'publicly_queryable'  => false, // ẩn bài viết ở front-end
			'exclude_from_search' => true, // loại khỏi kết quả tìm kiếm
			'has_archive'         => false,
			'query_var'           => true,
			'can_export'          => true,
			'rewrite'             => false,
			//'rewrite'             => array('slug'=>'project'),
			'capability_type'     => 'post',
			'supports'            => array(
				'title',
				'thumbnail',
			),
		);
		register_post_type( 'project', $args );

		$args = array(
			'labels'              => array(
				'name'               => 'Dự án Kiến trúc',
				'singular_name'      => 'Dự án Kiến trúc',
				'add_new'            => 'Thêm mới Dự án Kiến trúc',
				'add_new_item'       => 'Thêm mới Dự án Kiến trúc',
				'edit_item'          => 'Sửa Dự án Kiến trúc',
				'new_item'           => 'Dự án Kiến trúc mới',
				'view_item'          => 'Xem Dự án Kiến trúc',
				'search_items'       => 'Tìm Dự án Kiến trúc',
				'not_found'          => 'Không có Dự án Kiến trúc nào',
				'not_found_in_trash' => 'Không có Dự án Kiến trúc nào trong Thùng rác',
				'parent_item_colon'  => 'Dự án Kiến trúc cha:',
				'menu_name'          => 'Dự án Kiến trúc',
			),
			'hierarchical'        => false,
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_admin_bar'   => true,
			'menu_position'       => 4,
			'menu_icon'           => 'dashicons-admin-post',
			'show_in_nav_menus'   => true,
			'publicly_queryable'  => false, // ẩn bài viết ở front-end
			'exclude_from_search' => true, // loại khỏi kết quả tìm kiếm
			'has_archive'         => false,
			'query_var'           => true,
			'can_export'          => true,
			'rewrite'             => false,
			//'rewrite'             => array('slug'=>'portfolio'),
			'capability_type'     => 'post',
			'supports'            => array(
				'title',
				'thumbnail',
			),
		);
		register_post_type( 'portfolio', $args );

		$args = array(
			'labels'              => array(
				'name'               => 'Nội thất',
				'singular_name'      => 'Nội thất',
				'add_new'            => 'Thêm mới Nội thất',
				'add_new_item'       => 'Thêm mới Nội thất',
				'edit_item'          => 'Sửa Nội thất',
				'new_item'           => 'Nội thất mới',
				'view_item'          => 'Xem Nội thất',
				'search_items'       => 'Tìm Nội thất',
				'not_found'          => 'Không có Nội thất nào',
				'not_found_in_trash' => 'Không có Nội thất nào trong Thùng rác',
				'parent_item_colon'  => 'Nội thất cha:',
				'menu_name'          => 'Nội thất',
			),
			'hierarchical'        => false,
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_admin_bar'   => true,
			'menu_position'       => 4,
			'menu_icon'           => 'dashicons-admin-post',
			'show_in_nav_menus'   => true,
			'publicly_queryable'  => true, // ẩn bài viết ở front-end
			'exclude_from_search' => false, // loại khỏi kết quả tìm kiếm
			'has_archive'         => true,
			'query_var'           => true,
			'can_export'          => true,
			'rewrite'             => array('slug'=>'noi-that'),
			'capability_type'     => 'post',
			'supports'            => array(
				'title',
				'editor',
				'author',
				'thumbnail',
				'excerpt',
				'revisions',
			),
		);
		register_post_type( 'interior', $args );

		$args = array(
			'labels'              => array(
				'name'               => 'Dự án Nội thất',
				'singular_name'      => 'Dự án Nội thất',
				'add_new'            => 'Thêm mới Dự án Nội thất',
				'add_new_item'       => 'Thêm mới Dự án Nội thất',
				'edit_item'          => 'Sửa Dự án Nội thất',
				'new_item'           => 'Dự án Nội thất mới',
				'view_item'          => 'Xem Dự án Nội thất',
				'search_items'       => 'Tìm Dự án Nội thất',
				'not_found'          => 'Không có Dự án Nội thất nào',
				'not_found_in_trash' => 'Không có Dự án Nội thất nào trong Thùng rác',
				'parent_item_colon'  => 'Dự án Nội thất cha:',
				'menu_name'          => 'Dự án Nội thất',
			),
			'hierarchical'        => false,
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_admin_bar'   => true,
			'menu_position'       => 4,
			'menu_icon'           => 'dashicons-admin-post',
			'show_in_nav_menus'   => true,
			'publicly_queryable'  => false, // ẩn bài viết ở front-end
			'exclude_from_search' => true, // loại khỏi kết quả tìm kiếm
			'has_archive'         => false,
			'query_var'           => true,
			'can_export'          => true,
			'rewrite'             => false,
			//'rewrite'             => array('slug'=>'noi-that-tung-phan'),
			'capability_type'     => 'post',
			'supports'            => array(
				'title',
				'thumbnail',
			),
		);
		register_post_type( 'interior_part', $args );

		// Sofa / Giường ngủ / Bàn ăn (danh sách loại ở inc/class-products.php)
		foreach ( Products::TYPES as $type => $cfg ) {
			$label = $cfg['label'];
			$args = array(
				'labels'              => array(
					'name'               => $label,
					'singular_name'      => $label,
					'add_new'            => 'Thêm mới',
					'add_new_item'       => 'Thêm mới',
					'edit_item'          => 'Sửa',
					'new_item'           => $label.' mới',
					'view_item'          => 'Xem',
					'search_items'       => 'Tìm',
					'not_found'          => 'Không có '.$label.' nào',
					'not_found_in_trash' => 'Không có '.$label.' nào trong Thùng rác',
					'parent_item_colon'  => $label.' cha:',
					'menu_name'          => $label,
				),
				'hierarchical'        => false,
				'public'              => true,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_admin_bar'   => true,
				'menu_position'       => 4,
				'menu_icon'           => 'dashicons-admin-post',
				'show_in_nav_menus'   => true,
				'publicly_queryable'  => true, // ẩn bài viết ở front-end
				'exclude_from_search' => false, // loại khỏi kết quả tìm kiếm
				'has_archive'         => true,
				'query_var'           => true,
				'can_export'          => true,
				'rewrite'             => array('slug'=>$cfg['slug']),
				'capability_type'     => 'post',
				'supports'            => array(
					'title',
					'editor',
					//'author',
					'thumbnail',
					'excerpt',
					//'revisions',
				),
			);
			register_post_type( $type, $args );
		}

		$args = array(
			'labels'              => array(
				'name'               => 'Thi công',
				'singular_name'      => 'Thi công',
				'add_new'            => 'Thêm mới Thi công',
				'add_new_item'       => 'Thêm mới Thi công',
				'edit_item'          => 'Sửa Thi công',
				'new_item'           => 'Thi công mới',
				'view_item'          => 'Xem Thi công',
				'search_items'       => 'Tìm Thi công',
				'not_found'          => 'Không có Thi công nào',
				'not_found_in_trash' => 'Không có Thi công nào trong Thùng rác',
				'parent_item_colon'  => 'Thi công cha:',
				'menu_name'          => 'Thi công',
			),
			'hierarchical'        => false,
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_admin_bar'   => true,
			'menu_position'       => 5,
			'menu_icon'           => 'dashicons-admin-post',
			'show_in_nav_menus'   => true,
			'publicly_queryable'  => true, // ẩn bài viết ở front-end
			'exclude_from_search' => false, // loại khỏi kết quả tìm kiếm
			'has_archive'         => true,
			'query_var'           => true,
			'can_export'          => true,
			'rewrite'             => array('slug'=>'thi-cong'),
			'capability_type'     => 'post',
			'supports'            => array(
				'title',
				'editor',
				'author',
				'thumbnail',
				'excerpt',
				'revisions',
			),
		);
		register_post_type( 'construction', $args );
		
		$args = array(
			'labels'              => array(
				'name'               => 'Dự án thi công',
				'singular_name'      => 'Dự án thi công',
				'add_new'            => 'Thêm mới Dự án thi công',
				'add_new_item'       => 'Thêm mới Dự án thi công',
				'edit_item'          => 'Sửa Dự án thi công',
				'new_item'           => 'Dự án thi công mới',
				'view_item'          => 'Xem Dự án thi công',
				'search_items'       => 'Tìm Dự án thi công',
				'not_found'          => 'Không có Dự án thi công nào',
				'not_found_in_trash' => 'Không có Dự án thi công nào trong Thùng rác',
				'parent_item_colon'  => 'Dự án thi công cha:',
				'menu_name'          => 'Dự án thi công',
			),
			'hierarchical'        => false,
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_admin_bar'   => true,
			'menu_position'       => 5,
			'menu_icon'           => 'dashicons-admin-post',
			'show_in_nav_menus'   => true,
			'publicly_queryable'  => false, // ẩn bài viết ở front-end
			'exclude_from_search' => true, // loại khỏi kết quả tìm kiếm
			'has_archive'         => false,
			'query_var'           => true,
			'can_export'          => true,
			'rewrite'             => false,
			//'rewrite'             => array('slug'=>'cproject'),
			'capability_type'     => 'post',
			'supports'            => array(
				'title',
				'thumbnail',
			),
		);
		register_post_type( 'cproject', $args );

		$args = array(
			'labels'              => array(
				'name'               => 'Nội dung',
				'singular_name'      => 'Nội dung',
				'add_new'            => 'Thêm mới Nội dung',
				'add_new_item'       => 'Thêm mới Nội dung',
				'edit_item'          => 'Sửa Nội dung',
				'new_item'           => 'Nội dung mới',
				'view_item'          => 'Xem Nội dung',
				'search_items'       => 'Tìm Nội dung',
				'not_found'          => 'Không có Nội dung nào',
				'not_found_in_trash' => 'Không có Nội dung nào trong Thùng rác',
				'parent_item_colon'  => 'Nội dung cha:',
				'menu_name'          => 'Nội dung',
			),
			'hierarchical'        => false,
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_admin_bar'   => false,
			'menu_position'       => 11,
			'menu_icon'           => 'dashicons-media-default',
			'show_in_nav_menus'   => false,
			'publicly_queryable'  => false, // ẩn bài viết ở front-end
			'exclude_from_search' => true, // loại khỏi kết quả tìm kiếm
			'has_archive'         => false,
			'query_var'           => false,
			'can_export'          => true,
			'rewrite'             => false,
			'capability_type'     => 'post',
			'supports'            => array(
				'title',
				'editor',
				'revisions',
			),
		);
		register_post_type( 'content_builder', $args );

		$args = array(
			'labels'              => array(
				'name'               => 'Trang SEO',
				'singular_name'      => 'Trang SEO',
				'add_new'            => 'Thêm mới Trang SEO',
				'add_new_item'       => 'Thêm mới Trang SEO',
				'edit_item'          => 'Sửa Trang SEO',
				'new_item'           => 'Trang SEO mới',
				'view_item'          => 'Xem Trang SEO',
				'search_items'       => 'Tìm Trang SEO',
				'not_found'          => 'Không có Trang SEO nào',
				'not_found_in_trash' => 'Không có Trang SEO nào trong Thùng rác',
				'parent_item_colon'  => 'Trang SEO cha:',
				'menu_name'          => 'Trang SEO',
			),
			'hierarchical'        => true,
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_admin_bar'   => true,
			'menu_position'       => 12,
			'menu_icon'           => 'dashicons-edit-page',
			'show_in_nav_menus'   => true,
			'publicly_queryable'  => true, // ẩn bài viết ở front-end
			'exclude_from_search' => true, // loại khỏi kết quả tìm kiếm
			'has_archive'         => false,
			'query_var'           => true,
			'can_export'          => true,
			'rewrite'             => ['slug'=>'dich-vu'],
			'capability_type'     => 'page',
			'supports'            => array(
				'title',
				'editor',
				'thumbnail',
				'excerpt',
				'revisions',
				'page-attributes',
			),
		);
		register_post_type( 'seo_post', $args );

		// product order
		$args = array(
			'labels'              => array(
				'name'               => 'Đơn hàng',
				'singular_name'      => 'Đơn hàng',
				'add_new'            => 'Thêm mới Đơn hàng',
				'add_new_item'       => 'Thêm mới Đơn hàng',
				'edit_item'          => 'Sửa Đơn hàng',
				'new_item'           => 'Đơn hàng mới',
				'view_item'          => 'Xem Đơn hàng',
				'search_items'       => 'Tìm Đơn hàng',
				'not_found'          => 'Không có Đơn hàng nào',
				'not_found_in_trash' => 'Không có Đơn hàng nào trong Thùng rác',
				'parent_item_colon'  => 'Đơn hàng cha:',
				'menu_name'          => 'Đơn hàng',
			),
			'hierarchical'        => false,
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_admin_bar'   => false,
			'menu_position'       => 22,
			'menu_icon'           => 'dashicons-cart',
			'show_in_nav_menus'   => false,
			'publicly_queryable'  => false, // ẩn bài viết ở front-end
			'exclude_from_search' => true, // loại khỏi kết quả tìm kiếm
			'has_archive'         => false,
			'query_var'           => false,
			'can_export'          => true,
			'rewrite'             => false,
			'capability_type'     => 'order',
			'map_meta_cap'     => true,
			'supports'            => array(
				'title',
			),
		);
		register_post_type( 'product_order', $args );
	}

	/**
	 * Changes the name in admin menu from Post to Blog Post
	 * @internal
	 */
	public function _admin_action_rename_menu() {
		global $menu, $submenu;

		remove_menu_page( 'edit-comments.php' ); // ẩn menu Comments
		remove_menu_page( 'fw-extensions' ); // ẩn menu Unyson
		remove_menu_page( 'separator1' ); // ẩn menu divider
		remove_menu_page( 'upload.php' );
		//remove_menu_page( 'tools.php' );
		remove_menu_page( 'filebird-settings' );
		remove_menu_page( 'wp-mail-smtp' );
		remove_menu_page( 'wp-taxonomy-order-settings-page' );

		if ( isset( $menu[5] ) ) {
			$menu[5][0] = 'Kiến trúc';
		}
		
		//debug_log($menu);
		
		if ( isset( $submenu['edit.php'] ) ) {
			$submenu['edit.php'][5][0] = 'Xem tất cả';
			$submenu['edit.php'][10][0] = 'Tạo Kiến trúc mới';
			if(isset($submenu['edit.php'][16]))
				unset($submenu['edit.php'][16]);
		}

		add_menu_page( 'Media', 'Media', 'upload_files', 'upload.php', null, 'dashicons-admin-media', 30 );

		add_menu_page( 'Manager', 'Manager', 'manage_options', 'manager', '__return_false', 'dashicons-sos', 100 );

		add_submenu_page(
			'manager',
			fw()->manifest->get_name(),
			fw()->manifest->get_name(),
			fw()->extensions->manager->can_activate(),
			fw()->extensions->manager->get_page_slug(),
			''
		);

		add_submenu_page(
			'manager',
			'Comments',
			'Comments',
			'edit_posts',
			'edit-comments.php',
			''
		);

		add_submenu_page(
			'manager',
			__('Taxonomy Order Setting', 'wp-term-order'),
			__('Taxonomy Order', 'wp-term-order'),
			'edit_pages',
			'wp-taxonomy-order-settings-page',
			''
		);

		if(class_exists('\FileBird\Admin\Settings')) {
			add_submenu_page( 'manager', __( 'FileBird', 'filebird' ), __( 'FileBird', 'filebird' ), 'manage_options', \FileBird\Admin\Settings::SETTING_PAGE_SLUG );
		}
		if(class_exists('\WPMailSMTP\Admin\Area')) {
			add_submenu_page( 'manager', esc_html__( 'WP Mail SMTP', 'wp-mail-smtp' ), esc_html__( 'WP Mail SMTP', 'wp-mail-smtp' ), wp_mail_smtp()->get_capability_manage_options(), \WPMailSMTP\Admin\Area::SLUG );
		}
		

	}

	public function admin_menu_highlight() {
		global $pagenow, $taxonomy, $parent_file, $submenu_file, $current_screen, $plugin_page, $menu, $submenu;

		if($current_screen->id=='edit-comments') {
			if(isset($submenu['edit-comments.php'])) {
				unset($submenu['edit-comments.php']);
			}
			$parent_file = 'manager'; // highlight menu cha
			$submenu_file = 'edit-comments.php'; // highlight submenu
			$plugin_page  = 'edit-comments.php';   // 🔥 giúp menu cha mở ra
		}

		if(class_exists('\WPMailSMTP\Admin\Area') && isset($_GET['page']) && $_GET['page'] === \WPMailSMTP\Admin\Area::SLUG) {
			if(isset($submenu['wp-mail-smtp'])) {
				unset($submenu['wp-mail-smtp']);
			}
			$parent_file = 'manager'; // highlight menu cha
        	$submenu_file = \WPMailSMTP\Admin\Area::SLUG; // highlight submenu
        	$plugin_page  = \WPMailSMTP\Admin\Area::SLUG;   // 🔥 giúp menu cha mở ra
		}

		if($plugin_page==fw()->extensions->manager->get_page_slug()) {
			if(isset($submenu[$plugin_page])) {
				unset($submenu[$plugin_page]);
			}
			$parent_file = 'manager';
			$submenu_file = $plugin_page; // highlight submenu
			$plugin_page = $plugin_page; // 🔥 giúp menu cha mở ra
		}

	}

	public function _theme_action_register_taxonomy() {
		//global $wp_taxonomies;

		$args = array(
			'hierarchical'      => true,
			'labels'            => array(
				'name'              => 'Phân khúc đầu tư',
				'singular_name'     => 'Phân khúc đầu tư',
				'search_items'      => 'Tìm Phân khúc đầu tư',
				'all_items'         => 'Tất cả Phân khúc đầu tư',
				'edit_item'         => 'Sửa Phân khúc đầu tư',
				'update_item'       => 'Cập nhật Phân khúc đầu tư',
				'add_new_item'      => 'Thêm Phân khúc đầu tư mới',
				'new_item_name'     => 'Phân khúc đầu tư mới',
				'menu_name'         => 'Phân khúc',
			),
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => false,
			'rewrite'           => false,
			'public' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => false,
			'show_tagcloud' => false,
		);
		register_taxonomy( 'segment', 'post', $args );

		// Add new taxonomy, make it hierarchical (like categories)
		$args = array(
			'hierarchical'      => true,
			'labels'            => array(
			'name'              => 'Phân loại Dự án mới',
				'singular_name'     => 'Phân loại Dự án mới',
				'search_items'      => 'Tìm Phân loại Dự án mới',
				'all_items'         => 'Tất cả Phân loại Dự án mới',
				'edit_item'         => 'Sửa Phân loại Dự án mới',
				'update_item'       => 'Cập nhật Phân loại Dự án mới',
				'add_new_item'      => 'Thêm Phân loại Dự án mới mới',
				'new_item_name'     => 'Phân loại Dự án mới mới',
				'menu_name'         => 'Phân loại',
			),
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'rewrite'           => false,
			'public' => false,
			'show_in_nav_menus' => false,
			'show_tagcloud' => false,
		);
		register_taxonomy( 'project_cat', ['project'], $args ); // our new 'format' taxonomy

		// Add new taxonomy, make it hierarchical (like categories)
		$args = array(
			'hierarchical'      => true,
			'labels'            => array(
			'name'              => 'Phân loại Dự án kiến trúc',
				'singular_name'     => 'Phân loại Dự án kiến trúc',
				'search_items'      => 'Tìm Phân loại Dự án kiến trúc',
				'all_items'         => 'Tất cả Phân loại Dự án kiến trúc',
				'edit_item'         => 'Sửa Phân loại Dự án kiến trúc',
				'update_item'       => 'Cập nhật Phân loại Dự án kiến trúc',
				'add_new_item'      => 'Thêm Phân loại Dự án kiến trúc mới',
				'new_item_name'     => 'Phân loại Dự án kiến trúc mới',
				'menu_name'         => 'Phân loại',
			),
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'rewrite'           => false,
			'public' => false,
			'show_in_nav_menus' => false,
			'show_tagcloud' => false,
		);
		register_taxonomy( 'portfolio_cat', ['portfolio'], $args ); // our new 'format' taxonomy


		// Add new taxonomy, make it hierarchical (like categories)
		$args = array(
			'hierarchical'      => true,
			'labels'            => array(
			'name'              => 'Phân loại Dự án nội thất',
				'singular_name'     => 'Phân loại Dự án nội thất',
				'search_items'      => 'Tìm Phân loại Dự án nội thất',
				'all_items'         => 'Tất cả Phân loại Dự án nội thất',
				'edit_item'         => 'Sửa Phân loại Dự án nội thất',
				'update_item'       => 'Cập nhật Phân loại Dự án nội thất',
				'add_new_item'      => 'Thêm Phân loại Dự án nội thất mới',
				'new_item_name'     => 'Phân loại Dự án nội thất mới',
				'menu_name'         => 'Phân loại',
			),
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'rewrite'           => false,
			'public' => false,
			'show_in_nav_menus' => false,
			'show_tagcloud' => false,
		);
		register_taxonomy( 'interior_part_cat', ['interior_part'], $args ); // our new 'format' taxonomy

		$args = array(
			'hierarchical'      => true,
			'labels'            => array(
				'name'              => 'Phong cách Kiến trúc',
				'singular_name'     => 'Phong cách Kiến trúc',
				'search_items'      => 'Tìm Phong cách Kiến trúc',
				'all_items'         => 'Tất cả Phong cách Kiến trúc',
				'edit_item'         => 'Sửa Phong cách Kiến trúc',
				'update_item'       => 'Cập nhật Phong cách Kiến trúc',
				'add_new_item'      => 'Thêm Phong cách Kiến trúc mới',
				'new_item_name'     => 'Phong cách Kiến trúc mới',
				'menu_name'         => 'Phong cách',
			),
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => false,
			'rewrite'           => false,
			'public' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => false,
			'show_tagcloud' => false,
		);
		register_taxonomy( 'exterior_style', 'post', $args );

		$args = array(
			'hierarchical'      => true,
			'labels'            => array(
				'name'              => 'Phân loại Nội thất',
				'singular_name'     => 'Phân loại Nội thất',
				'search_items'      => 'Tìm Phân loại Nội thất',
				'all_items'         => 'Tất cả Phân loại Nội thất',
				'edit_item'         => 'Sửa Phân loại Nội thất',
				'update_item'       => 'Cập nhật Phân loại Nội thất',
				'add_new_item'      => 'Thêm Phân loại Nội thất mới',
				'new_item_name'     => 'Phân loại Nội thất mới',
				'menu_name'         => 'Phân loại',
			),
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'rewrite'           => ['slug' => 'nhom-noi-that'],
			'public' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => true,
			'show_tagcloud' => false,
			
		);
		register_taxonomy( 'interior_cat', 'interior', $args );

		$args = array(
			'hierarchical'      => true,
			'labels'            => array(
				'name'              => 'Phong cách Nội thất',
				'singular_name'     => 'Phong cách Nội thất',
				'search_items'      => 'Tìm Phong cách Nội thất',
				'all_items'         => 'Tất cả Phong cách Nội thất',
				'edit_item'         => 'Sửa Phong cách Nội thất',
				'update_item'       => 'Cập nhật Phong cách Nội thất',
				'add_new_item'      => 'Thêm Phong cách Nội thất mới',
				'new_item_name'     => 'Phong cách Nội thất mới',
				'menu_name'         => 'Phong cách',
			),
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => false,
			'rewrite'           => false,
			'public' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => false,
			'show_tagcloud' => false,
		);
		register_taxonomy( 'interior_style', 'interior', $args );

		// Phân loại Sofa / Giường / Bàn ăn: {type}_cat (danh sách loại ở inc/class-products.php)
		foreach ( Products::TYPES as $type => $cfg ) {
			$tax = $cfg['tax_label'];
			$args = array(
				'hierarchical'      => true,
				'labels'            => array(
					'name'              => 'Phân loại '.$tax,
					'singular_name'     => 'Phân loại '.$tax,
					'search_items'      => 'Tìm Phân loại '.$tax,
					'all_items'         => 'Tất cả Phân loại '.$tax,
					'edit_item'         => 'Sửa Phân loại '.$tax,
					'update_item'       => 'Cập nhật Phân loại '.$tax,
					'add_new_item'      => 'Thêm Phân loại '.$tax.' mới',
					'new_item_name'     => 'Phân loại '.$tax.' mới',
					'menu_name'         => 'Phân loại',
				),
				'show_ui'           => true,
				'show_admin_column' => true,
				'query_var'         => true,
				'rewrite'           => ['slug' => $cfg['cat_slug']],
				'public' => true,
				'show_in_menu' => true,
				'show_in_nav_menus' => false,
				'show_tagcloud' => false,
				
			);
			register_taxonomy( $type.'_cat', $type, $args );
		}


		$args = array(
			'hierarchical'      => true,
			'labels'            => array(
				'name'              => 'Phân loại Thi công',
				'singular_name'     => 'Phân loại Thi công',
				'search_items'      => 'Tìm Phân loại Thi công',
				'all_items'         => 'Tất cả Phân loại Thi công',
				'edit_item'         => 'Sửa Phân loại Thi công',
				'update_item'       => 'Cập nhật Phân loại Thi công',
				'add_new_item'      => 'Thêm Phân loại Thi công mới',
				'new_item_name'     => 'Phân loại Thi công mới',
				'menu_name'         => 'Phân loại Thi công',
			),
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'rewrite'           => ['slug' => 'nhom-thi-cong'],
			'public' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => true,
			'show_tagcloud' => false,
			
		);
		register_taxonomy( 'construction_cat', 'construction', $args );

		// Add new taxonomy, make it hierarchical (like categories)
		$args = array(
			'hierarchical'      => true,
			'labels'            => array(
			'name'              => 'Phân loại Dự án thi công',
				'singular_name'     => 'Phân loại Dự án thi công',
				'search_items'      => 'Tìm Phân loại Dự án thi công',
				'all_items'         => 'Tất cả Phân loại Dự án thi công',
				'edit_item'         => 'Sửa Phân loại Dự án thi công',
				'update_item'       => 'Cập nhật Phân loại Dự án thi công',
				'add_new_item'      => 'Thêm Phân loại Dự án thi công mới',
				'new_item_name'     => 'Phân loại Dự án thi công mới',
				'menu_name'         => 'Phân loại',
			),
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'rewrite'           => false,
			'public' => false,
			'show_in_nav_menus' => false,
			'show_tagcloud' => false,
		);
		register_taxonomy( 'cproject_cat', ['cproject'], $args ); // our new 'format' taxonomy

		$args = array(
			'hierarchical'      => true,
			'labels'            => array(
				'name'              => 'Phong cách Thi công',
				'singular_name'     => 'Phong cách Thi công',
				'search_items'      => 'Tìm Phong cách Thi công',
				'all_items'         => 'Tất cả Phong cách Thi công',
				'edit_item'         => 'Sửa Phong cách Thi công',
				'update_item'       => 'Cập nhật Phong cách Thi công',
				'add_new_item'      => 'Thêm Phong cách Thi công mới',
				'new_item_name'     => 'Phong cách Thi công mới',
				'menu_name'         => 'Phong cách Thi công',
			),
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => false,
			'rewrite'           => false,
			'public' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => false,
			'show_tagcloud' => false,
		);
		register_taxonomy( 'construction_style', 'construction', $args );

		// Add new taxonomy, make it hierarchical (like categories)
		$args = array(
			'hierarchical'      => true,
			'labels'            => array(
				'name'              => 'Địa điểm',
				'singular_name'     => 'Địa điểm',
				'search_items'      => 'Tìm Địa điểm',
				'all_items'         => 'Tất cả Địa điểm',
				'edit_item'         => 'Sửa Địa điểm',
				'update_item'       => 'Cập nhật Địa điểm',
				'add_new_item'      => 'Thêm Địa điểm mới',
				'new_item_name'     => 'Địa điểm mới',
				'menu_name'         => 'Địa điểm',
			),
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_quick_edit'=> true,
			//'meta_box_cb'       => 'post_categories_meta_box',
			'query_var'         => true,
			'rewrite'           => ['slug'=>'dia-diem'],
			'public' => true,
			'show_in_nav_menus' => true,
			'show_tagcloud' => false,
		);
		register_taxonomy( 'location', ['post', 'interior', 'construction'], $args ); // our new 'format' taxonomy
	}
	
	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}

}
Custom_Types::instance();