<?php
namespace HomeViet;

class Header {

	private static $instance = null;

	private function __construct() {
		add_action( 'template_redirect', [$this, 'display_header_html'] );
		
	}

	/**
	 * Menu của các trang Nhà phố (chi tiết, danh sách /nha-pho/, Phong cách). Theme Settings > Nhà phố là mặc định;
	 * tuỳ chọn riêng của bài được ưu tiên: display_menu = yes/no ghi đè cài đặt chung (default = theo cài đặt chung),
	 * apply_menu có chọn menu thì dùng menu đó, để trống thì dùng menu chung.
	 * Cả hai đều trống thì KHÔNG hiện menu (khác các loại khác, không rơi về menu chính của theme).
	 *
	 * @return array [ $display_menu ('yes'|'no'), $menu (mảng ID menu hoặc rỗng) ]
	 */
	private static function townhouse_menu($post_id = 0) {
		$display_menu = fw_get_db_settings_option('townhouse_display_menu', 'yes');
		$menu = fw_get_db_settings_option('townhouse_apply_menu');

		if(!$post_id) { // trang danh sách / Phong cách: chỉ dùng cài đặt chung
			return [$display_menu, $menu];
		}

		$post_display_menu = fw_get_db_post_option($post_id, 'display_menu', 'default');
		if(in_array($post_display_menu, ['yes', 'no'], true)) {
			$display_menu = $post_display_menu;
		}

		$post_menu = fw_get_db_post_option($post_id, 'apply_menu');
		if(!empty($post_menu)) {
			$menu = $post_menu;
		}

		return [$display_menu, $menu];
	}

	/** Trang chi tiết, danh sách /nha-pho/ hay Phong cách của Nhà phố. */
	private static function is_townhouse_page() {
		return is_singular( 'townhouse' ) || is_post_type_archive( 'townhouse' ) || is_tax( 'townhouse_style' );
	}

	public function site_header() {
		$object = get_queried_object();
		global $display_menu;
		$display_menu = 'yes';
		$menu = false;
		$nav_menu = '';
		global $fixed_menu;
		$fixed_menu = '';
		$sidebar_menu = '';
		
		if(is_singular( Products::names() )) {
			// Sofa, Giường ngủ, Bàn ăn: menu theo Theme Settings của từng loại
			// (trước đây chỉ có furniture → Giường/Bàn ăn rơi vào nhánh is_single() bên dưới, dùng menu Kiến trúc)
			$product_type = get_post_type();
			$display_menu = fw_get_db_settings_option($product_type.'_display_menu', 'yes');
			$menu = fw_get_db_settings_option($product_type.'_apply_menu');
		} elseif(is_singular( 'townhouse' )) {
			[$display_menu, $menu] = self::townhouse_menu($object->ID);
		} elseif(is_singular( 'interior' )) {
			$display_menu = fw_get_db_settings_option('interior_display_menu', 'yes');
			$menu = fw_get_db_settings_option('interior_apply_menu');
		} elseif(is_singular( 'construction' )) {
			$display_menu = fw_get_db_settings_option('construction_display_menu', 'yes');
			$menu = fw_get_db_settings_option('construction_apply_menu');
		} elseif(is_single()) {
			$display_menu = fw_get_db_settings_option('exterior_display_menu', 'yes');
			$menu = fw_get_db_settings_option('exterior_apply_menu');
		} elseif(is_page() || is_singular( 'seo_post' )) {
			$display_menu = fw_get_db_post_option($object->ID, 'display_menu', 'yes');
			$menu = fw_get_db_post_option($object->ID, 'apply_menu');
		} elseif(is_post_type_archive( 'townhouse' ) || is_tax( 'townhouse_style' )) {
			[$display_menu, $menu] = self::townhouse_menu();
		} else if(is_category() || is_tax()) {
			$display_menu = fw_get_db_term_option($object->term_id, $object->taxonomy, 'display_menu', 'yes');
			$menu = fw_get_db_term_option($object->term_id, $object->taxonomy, 'apply_menu');
		}
		?>
		<header id="site-header" class="position-sticky">
		<?php
		if($display_menu=='yes') {
			$obj_menu = ($menu) ? wp_get_nav_menu_object( $menu[0] ): false;
			if($obj_menu) {
				$nav_menu = wp_nav_menu([
					'menu' => $obj_menu,
					'container' => false,
					'echo' => false,
					'fallback_cb' => '',
					'depth' => 2,
					'walker' => new \HomeViet\Walker_Primary_Menu(),
					'items_wrap' => '<ul class="%2$s d-flex flex-wrap justify-content-center">%3$s</ul>',
				]);

				$sidebar_menu = wp_nav_menu([
					//'theme_location'  => 'primary',
					'menu'            => $obj_menu,
					'container'       => 'nav',
					'container_class' => 'sidebar-nav h-100 d-flex align-items-center',
					'container_id'    => '',
					'menu_class'      => 'menu list-unstyled',
					'menu_id'         => 'menu-sidebar',
					'echo'            => false,
					'depth'           => 2,
					'walker' => new \HomeViet\Walker_Sidebar_Menu(),
				]);

				$fixed_menu = wp_nav_menu([
					//'theme_location'  => 'primary',
					'menu'            => $obj_menu,
					'container'       => 'nav',
					'container_class' => 'fixed-nav justify-content-end z-1',
					'container_id'    => '',
					'menu_class'      => 'menu list-unstyled',
					'menu_id'         => 'menu-fixed',
					'echo'            => false,
					'depth'           => 1,
					'walker' => new \HomeViet\Walker_Sidebar_Menu(),
				]);

			} else if(has_nav_menu('primary') && !self::is_townhouse_page()) { // Nhà phố: không chọn menu nào (bài lẫn cài đặt chung) thì không hiện menu
				$nav_menu = wp_nav_menu([
					'theme_location' => 'primary',
					'container' => false,
					'echo' => false,
					'fallback_cb' => '',
					'depth' => 2,
					'walker' => new \HomeViet\Walker_Primary_Menu(),
					'items_wrap' => '<ul class="%2$s d-flex flex-wrap justify-content-center">%3$s</ul>',
				]);

				$sidebar_menu = wp_nav_menu([
					'theme_location'  => 'primary',
					'menu'            => '',
					'container'       => 'nav',
					'container_class' => 'sidebar-nav h-100 d-flex align-items-center',
					'container_id'    => '',
					'menu_class'      => 'menu list-unstyled',
					'menu_id'         => 'menu-sidebar',
					'echo'            => false,
					'depth'           => 2,
					'walker' => new \HomeViet\Walker_Sidebar_Menu(),
				]);

				$fixed_menu = wp_nav_menu([
					'theme_location'  => 'primary',
					'menu'            => '',
					'container'       => 'nav',
					'container_class' => 'fixed-nav justify-content-end z-1',
					'container_id'    => '',
					'menu_class'      => 'menu list-unstyled',
					'menu_id'         => 'menu-fixed',
					'echo'            => false,
					'depth'           => 1,
					'walker' => new \HomeViet\Walker_Sidebar_Menu(),
				]);
			}
			
			if($nav_menu!='') {
				// $nav_menu = str_get_html($nav_menu);
				// if($nav_menu) {
				// 	foreach($nav_menu->find('a') as $element) {
				// 		$element->setAttribute('class', trim($element->class . ' popup'));
				// 	}
				// }
				?>
				<nav id="main-nav" class="container-fluid d-flex justify-content-between align-items-center">
					<a class="logo d-block" href="<?=esc_url(home_url())?>">
						<?php echo (fw_get_db_settings_option('site_logo')) ? fw_get_attachment_image( fw_get_db_settings_option('site_logo'), 'medium', false, ['class'=>'no-lazy','fetchpriority'=>'high'] ) : ''; ?>
					</a>
					<div class="main-nav-inner"><?php echo $nav_menu; ?></div>
					<!-- <div class="nav-toggle ali">
						<a href="javascript:;">
							<img src="<?=THEME_URI?>/assets/imgs/icon-menu.svg" title="Thực đơn" class="menu-open">
							<img src="<?=THEME_URI?>/assets/imgs/icon-close.svg" title="Đóng" class="menu-close">
						</a>
					</div> -->
					<div></div>
				</nav>
				<?php
			}
		}
		?>
		</header>
		<aside id="sidebar" class="dark">
			<div class="sidebar-bg"></div>
			<?php
			if($display_menu=='yes') {
				// $sidebar_menu = str_get_html($sidebar_menu);
				// if($sidebar_menu) {
				// 	foreach($sidebar_menu->find('a') as $element) {
				// 		$element->setAttribute('class', trim($element->class . ' popup'));
				// 	}
				// }
				echo $sidebar_menu;
			}
			?>
		</aside>
		<?php
		
	}

	public static function secondary_menu() {
		

		if($display_menu=='yes') {
			$obj_menu = ($menu) ? wp_get_nav_menu_object( $menu[0] ): false;
			if($obj_menu) {
				$nav_menu = wp_nav_menu([
					'menu' => $obj_menu,
					'container' => false,
					'echo' => false,
					'fallback_cb' => '',
					'depth' => 1,
					'walker' => new \HomeViet\Walker_Secondary_Menu(),
					'items_wrap' => '<ul class="menu list-unstyled p-0 m-0 d-flex">%3$s</ul>',
				]);

			} else if(has_nav_menu('secondary')) {
				$nav_menu = wp_nav_menu([
					'theme_location' => 'secondary',
					'container' => false,
					'echo' => false,
					'fallback_cb' => '',
					'depth' => 1,
					'walker' => new \HomeViet\Walker_Secondary_Menu(),
					'items_wrap' => '<ul class="menu list-unstyled p-0 m-0 d-flex">%3$s</ul>',
				]);
			}

			
			if($nav_menu!='') {
				?>
				<nav id="secondary-nav" class="">
					<div class="container p-0">
						<div class="d-flex flex-wrap justify-content-center overflow-hidden">
						<?php echo $nav_menu; ?>
						</div>
					</div>
				</nav>
				<?php
			}
			
		}
	}

	public function primary_menu_2() {
		$nav_menu = wp_nav_menu([
				'theme_location' => 'primary',
				'container' => false,
				'echo' => false,
				'fallback_cb' => '',
				'depth' => 2,
				'walker' => new \HomeViet\Walker_Primary_Menu(),
				'items_wrap' => '<ul class="%2$s">%3$s</ul>',
			]);
		if($nav_menu!='') {
			?>
			<nav id="main-nav">
				<div class="main-nav-inner"><?php echo $nav_menu; ?></div>
			</nav>
			<?php
		}
	}

	public static function post_tax_header() {

		the_archive_title( '<h1 class="post-tax-header pt-4 text-center">', '</h1>' );
		the_archive_description( '<div class="post-tax-description">', '</div>' );
		
	}

	public static function primary_menu() {
		$object = get_queried_object();
		$display_menu = 'yes';
		$menu = false;
		$nav_menu = '';
		$sidebar_menu = '';
		
		if(is_singular( Products::names() )) {
			// Sofa, Giường ngủ, Bàn ăn: menu theo Theme Settings của từng loại
			// (trước đây chỉ có furniture → Giường/Bàn ăn rơi vào nhánh is_single() bên dưới, dùng menu Kiến trúc)
			$product_type = get_post_type();
			$display_menu = fw_get_db_settings_option($product_type.'_display_menu', 'yes');
			$menu = fw_get_db_settings_option($product_type.'_apply_menu');
		} elseif(is_singular( 'townhouse' )) {
			[$display_menu, $menu] = self::townhouse_menu($object->ID);
		} elseif(is_singular( 'interior' )) {
			$display_menu = fw_get_db_settings_option('interior_display_menu', 'yes');
			$menu = fw_get_db_settings_option('interior_apply_menu');
		} elseif(is_singular( 'construction' )) {
			$display_menu = fw_get_db_settings_option('construction_display_menu', 'yes');
			$menu = fw_get_db_settings_option('construction_apply_menu');
		} elseif(is_single()) {
			$display_menu = fw_get_db_settings_option('exterior_display_menu', 'yes');
			$menu = fw_get_db_settings_option('exterior_apply_menu');
		} elseif(is_page() || is_singular( 'seo_post' )) {
			$display_menu = fw_get_db_post_option($object->ID, 'display_menu', 'yes');
			$menu = fw_get_db_post_option($object->ID, 'apply_menu');
		} elseif(is_post_type_archive( 'townhouse' ) || is_tax( 'townhouse_style' )) {
			[$display_menu, $menu] = self::townhouse_menu();
		} else if(is_category() || is_tax()) {
			$display_menu = fw_get_db_term_option($object->term_id, $object->taxonomy, 'display_menu', 'yes');
			$menu = fw_get_db_term_option($object->term_id, $object->taxonomy, 'apply_menu');
		}

		if($display_menu=='yes') {
			$obj_menu = ($menu) ? wp_get_nav_menu_object( $menu[0] ): false;
			if($obj_menu) {
				$nav_menu = wp_nav_menu([
					'menu' => $obj_menu,
					'container' => false,
					'echo' => false,
					'fallback_cb' => '',
					'depth' => 2,
					'walker' => new \HomeViet\Walker_Primary_Menu(),
					'items_wrap' => '<ul class="%2$s d-flex flex-wrap justify-content-center">%3$s</ul>',
				]);

			} else if(has_nav_menu('primary') && !self::is_townhouse_page()) { // Nhà phố: không chọn menu nào (bài lẫn cài đặt chung) thì không hiện menu
				$nav_menu = wp_nav_menu([
					'theme_location' => 'primary',
					'container' => false,
					'echo' => false,
					'fallback_cb' => '',
					'depth' => 2,
					'walker' => new \HomeViet\Walker_Primary_Menu(),
					'items_wrap' => '<ul class="%2$s d-flex flex-wrap justify-content-center">%3$s</ul>',
				]);
			}

			
			if($nav_menu!='') {
				?>
				<nav id="main-nav" class="container-fluid d-flex justify-content-between align-items-center">
					<?php
					if(fw_get_db_settings_option('site_logo')) {
						?>
						<a class="logo d-block" href="<?=esc_url(home_url())?>">
							<?php echo wp_get_attachment_image( fw_get_db_settings_option('site_logo')['attachment_id'], 'full' ); ?>
						</a>
						<?php
					}
					?>
					<div class="main-nav-inner"><?php echo $nav_menu; ?></div>
					<div class="nav-toggle">
						<a href="javascript:;">
							<img src="<?=THEME_URI?>/assets/imgs/icon-menu.svg" title="Thực đơn">
							<img src="<?=THEME_URI?>/assets/imgs/icon-close.svg" title="Đóng">
						</a>
					</div>
				</nav>
				<?php
			}
			
		}
	
	}

	public function display_header_html() {
		global $popup;

		if( !$popup ) {
			add_action('wp_body_open', [$this, 'site_header'], 10);
		}
	
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}
Header::instance();