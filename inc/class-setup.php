<?php
namespace HomeViet;

class Setup {

	private static $instance = null;

	private function __construct() {
		add_action( 'after_setup_theme', [$this, 'after_setup_theme'] );
		add_filter( 'use_widgets_block_editor', '__return_false' );
		add_filter( 'use_block_editor_for_post_type', '__return_false', 10 );
		add_filter( 'big_image_size_threshold', '__return_false' );

		add_filter( 'image_size_names_choose', [$this, 'image_sizes_choose'] );

		add_filter( 'edit_post_link', [$this, 'edit_post_link_target'] );

		add_filter( 'posts_search', [$this, 'seo_post_search_by_title'], 10, 2 );

		add_filter( 'mime_types', [$this, 'fix_rar_mime_type'] );

		remove_filter( 'template_redirect', 'redirect_canonical' );

		remove_action( 'wp_head', '_custom_logo_header_styles' );
		remove_action( 'wp_head', 'wp_generator' );

		remove_action( 'wp_head', 'feed_links', 2 );
		remove_action( 'wp_head', 'feed_links_extra', 3 );
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head', 10, 0 );
		remove_action( 'template_redirect', 'wp_shortlink_header', 11, 0 );
		remove_action( 'init', '_register_core_block_patterns_and_categories' );

		// Embeds.
		remove_action( 'rest_api_init', 'wp_oembed_register_route' );
		remove_filter( 'rest_pre_serve_request', '_oembed_rest_pre_serve_request', 10, 4 );

		remove_action( 'wp_head', 'wp_oembed_add_discovery_links', 4 );
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'wp_oembed_add_host_js' );
		remove_filter( 'embed_oembed_html', 'wp_maybe_enqueue_oembed_host_js' );

		remove_action( 'wp_head', 'wp_print_font_faces', 50 );

		// Xóa script kiểm tra emoji trong head
	    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	    // Xóa style liên quan đến emoji trong head
	    remove_action( 'wp_print_styles', 'print_emoji_styles' );
	    
	    // Xóa trong phần admin (nếu muốn)
	    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	    remove_action( 'admin_print_styles', 'print_emoji_styles' );
	    
	    // Xóa khỏi RSS Feed và Email
	    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	    
	    // Xóa khỏi TinyMCE (trình soạn thảo cũ)
	    add_filter( 'tiny_mce_plugins', function( $plugins ) {
	        if ( is_array( $plugins ) ) {
	            return array_diff( $plugins, array( 'wpemoji' ) );
	        }
	        return array();
	    });

	    // Cuối cùng: Chặn dns-prefetch tới s.w.org (nơi chứa ảnh emoji)
	    add_filter( 'wp_resource_hints', function( $urls, $relation_type ) {
	        if ( 'dns-prefetch' === $relation_type ) {
	            $emoji_svg_url = apply_filters( 'emoji_svg_url', 'https://s.w.org/images/core/emoji/15.0.3/svg/' );
	            $urls = array_diff( $urls, array( $emoji_svg_url ) );
	        }
	        return $urls;
	    }, 10, 2 );

		// Gỡ bỏ khỏi HTTP Header
		remove_action( 'template_redirect', 'rest_output_link_header', 11 );

		// (Tùy chọn) Gỡ bỏ khỏi HTML Head luôn cho sạch
		remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );

		// add_filter('max_srcset_image_width', function() {
		// 	return 1600;
		// });
		
		add_filter( 'wp_get_attachment_image_attributes', [$this, 'wp_get_attachment_image_attributes'], 10, 3 );

		add_filter( 'kses_allowed_protocols', [$this, 'custom_allow_zalo_protocol'] );
	}

	public function custom_allow_zalo_protocol( $protocols ) {
		$protocols[] = 'zalo';
		return $protocols;
	}

	public function wp_get_attachment_image_attributes($attr, $attachment, $size) {

		//if(isset($attr['sizes'])) unset($attr['sizes']);
		if(isset($attr['sizes'])) {
			if($attr['sizes']=='(max-width: 800px) 100vw, 800px') {
				$attr['sizes'] = '(max-width: 768px) 90vw, 800px';
			} elseif($attr['sizes']=='(max-width: 320px) 100vw, 320px') {
				$attr['sizes'] = '(max-width: 576px) 90vw, 320px';
			}
		}

		return $attr;
	}

	public function fix_rar_mime_type($mime_types) {
		if(isset($mime_types['rar'])) {
			$mime_types['rar'] = 'application/x-rar';
		}

		return $mime_types;
	}

	public function seo_post_search_by_title($search, $wp_query) {
	
		if ( ! empty( $search ) && ! empty( $wp_query->query_vars['s'] ) && isset( $wp_query->query_vars['custom_search'] ) ) {
			global $wpdb;

			$q = $wp_query->query_vars;
			$n = ! empty( $q['exact'] ) ? '' : '%';

			$search = array();

			foreach ( ( array ) $q['s'] as $term )
				$search[] = $wpdb->prepare( "$wpdb->posts.post_title LIKE %s", $n . $wpdb->esc_like( $term ) . $n );

			if ( ! is_user_logged_in() )
				$search[] = "$wpdb->posts.post_password = ''";

			$search = ' AND ' . implode( ' AND ', $search );

		}

		return $search;
	}


	public function edit_post_link_target($link) {

		$link = str_replace('<a', '<a target="_blank"', $link);

		return $link;
	}

	public function image_sizes_choose( $size_names ) {

		$full = $size_names['full'];
		unset($size_names['full']);
		
		$new_sizes = array(
			'medium_large' => 'Medium large',
			'extra_large' => 'Extra large',
			'full' => $full,
		);

		return array_merge( $size_names, $new_sizes );
	}
	
	public function after_setup_theme() {
		global $popup;
		$popup = isset($_REQUEST['popup']) ? absint($_REQUEST['popup']) : 0;

		if($popup):
			show_admin_bar( false );
		endif;

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * This theme does not use a hard-coded <title> tag in the document head,
		 * WordPress will provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		remove_image_size( '1536x1536' );
		remove_image_size( '2048x2048' );

		add_image_size( 'extra_large', get_option('extra_large_size_w', 1600), get_option('extra_large_size_h', 0) );

		//add_theme_support( 'menus' );

		
		register_nav_menus(
			array(
				'primary' => 'Vị trí chính',
				'secondary' => 'Vị trí phụ',
			)
		);

		//add_theme_support('custom-background');

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
				'navigation-widgets',
			)
		);

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		// Add support for Block Styles.
		//add_theme_support( 'wp-block-styles' );

		// Add support for full and wide align images.
		add_theme_support( 'align-wide' );

		// Add support for responsive embedded content.
		add_theme_support( 'responsive-embeds' );

		add_filter('get_the_archive_title_prefix', '__return_empty_string');

		add_action( 'pre_get_posts', [$this, 'query_post_type_for_search'] );

	}

	public function query_post_type_for_search( $query ) {
		if(!is_admin() && $query->is_main_query()) {

			if(isset($_GET['s'])) {
				$query->set('post_type', 'post');
			}

		}
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}
Setup::instance();