<?php
namespace HomeViet;

class Admin_Product_Order {

	private static $instance = null;


	private function __construct() {
		
		if(is_admin()) {
			
			add_action( 'admin_enqueue_scripts', [$this, 'enqueue_scripts'] );

			add_action( 'manage_product_order_posts_custom_column', [ $this, 'custom_columns_value' ], 2, 2 );
			add_filter( 'manage_product_order_posts_columns', [ $this, 'add_custom_columns_header' ] );

			add_action( 'add_meta_boxes', [$this, 'meta_boxes'] );

			//add_action( 'save_post_product_order', [$this, 'save_product_order'], 15, 3 );

			add_action('wp_ajax_send_purchase', [$this, 'ajax_send_purchase']);
			add_action('wp_ajax_cancel_purchase', [$this, 'ajax_cancel_purchase']);

			add_action('wp_ajax_send_contact', [$this, 'ajax_send_contact']);
			add_action('wp_ajax_cancel_contact', [$this, 'ajax_cancel_contact']);

			add_filter( 'quick_edit_enabled_for_post_type', [$this, 'quick_edit_enabled_for_post_type'], 10, 2 );

			add_action( 'admin_menu', [$this, 'admin_menu'], 99 );
		}
		
	}

	public function admin_menu() {
		remove_submenu_page( 'edit.php?post_type=product_order', 'post-new.php?post_type=product_order' );
	}

	public function quick_edit_enabled_for_post_type($quick_edit, $post_type) {

		if($post_type=='product_order') {
			$quick_edit = false;
		}

		return $quick_edit;
	}

	public function ajax_cancel_contact() {
		$response = [
			'code' => 0,
			'data' => ''
		];

		$id = isset($_REQUEST['id']) ? absint($_REQUEST['id']) : 0;

		if(current_user_can('publish_orders') && check_ajax_referer( 'quick_edit_'.$id, 'nonce', false )) {
			$order = get_post($id);

			// Kiểm tra $order trước khi đọc ->ID (trước đây đọc trước => warning khi id sai).
			// Khoá meta đúng là '_purchase' (Ads::track_purchase/track_contact ghi khoá này), trước đây đọc nhầm 'purchase'.
			$purchase = ($order && 'product_order' === $order->post_type) ? absint(get_post_meta($order->ID, '_purchase', true)) : -1;

			if($purchase===0 && $order->post_status=='pending') {
				$datetime = get_the_date( 'Y-m-d H:i:s', $order );
				wp_update_post([
					'ID' => $order->ID,
					'post_status' => 'publish',
					'edit_date' => $datetime
				]);
				update_post_meta( $order->ID, '_purchase', 0 ); // trước đây dùng $data chưa khai báo nên không ghi được
				$response['code'] = 1;
			}
		}
	
		wp_send_json($response);
		exit;
	}

	public function ajax_cancel_purchase() {
		$response = [
			'code' => 0,
			'data' => ''
		];

		$id = isset($_REQUEST['id']) ? absint($_REQUEST['id']) : 0;

		if(current_user_can('publish_orders') && check_ajax_referer( 'quick_edit_'.$id, 'nonce', false )) {
			$order = get_post($id);

			// Kiểm tra $order trước khi đọc ->ID (trước đây đọc trước => warning khi id sai).
			// Khoá meta đúng là '_purchase' (Ads::track_purchase/track_contact ghi khoá này), trước đây đọc nhầm 'purchase'.
			$purchase = ($order && 'product_order' === $order->post_type) ? absint(get_post_meta($order->ID, '_purchase', true)) : -1;

			if($purchase===0 && $order->post_status=='pending') {
				$datetime = get_the_date( 'Y-m-d H:i:s', $order );
				wp_update_post([
					'ID' => $order->ID,
					'post_status' => 'publish',
					'edit_date' => $datetime
				]);
				update_post_meta( $order->ID, '_purchase', 0 ); // trước đây dùng $data chưa khai báo nên không ghi được
				$response['code'] = 1;
			}
		}
	
		wp_send_json($response);
		exit;
	}

	public function ajax_send_contact() {
		$response = [
			'code' => 0,
			'data' => ''
		];

		$id = isset($_REQUEST['id']) ? absint($_REQUEST['id']) : 0;

		if(current_user_can('publish_orders') && check_ajax_referer( 'quick_edit_'.$id, 'nonce', false )) {
			$order = get_post($id);

			// Kiểm tra $order trước khi đọc ->ID (trước đây đọc trước => warning khi id sai).
			// Khoá meta đúng là '_purchase' (Ads::track_purchase/track_contact ghi khoá này), trước đây đọc nhầm 'purchase'.
			$purchase = ($order && 'product_order' === $order->post_type) ? absint(get_post_meta($order->ID, '_purchase', true)) : -1;

			if($purchase===0 && $order->post_status=='pending') {
				do_action('send_contact', ['id'=>$order->ID]);
				$response['code'] = 1;
			}
		}
	
		wp_send_json($response);
		exit;
	}

	public function ajax_send_purchase() {
		$response = [
			'code' => 0,
			'data' => ''
		];

		$id = isset($_REQUEST['id']) ? absint($_REQUEST['id']) : 0;

		if(current_user_can('publish_orders') && check_ajax_referer( 'quick_edit_'.$id, 'nonce', false )) {
			$order = get_post($id);

			// Kiểm tra $order trước khi đọc ->ID (trước đây đọc trước => warning khi id sai).
			// Khoá meta đúng là '_purchase' (Ads::track_purchase/track_contact ghi khoá này), trước đây đọc nhầm 'purchase'.
			$purchase = ($order && 'product_order' === $order->post_type) ? absint(get_post_meta($order->ID, '_purchase', true)) : -1;

			if($purchase===0 && $order->post_status=='pending') {
				do_action('purchase', ['id'=>$order->ID]);
				$response['code'] = 1;
			}
		}
	
		wp_send_json($response);
		exit;
	}

	public function save_product_order($post_id, $post, $update) {
		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
		
		if ( wp_is_post_revision( $post_id ) ) return;

		if ( ! current_user_can( 'publish_orders', $post_id ) ) {
			return;
		}
    	
		// if($post->post_status=='publish') {
		// 	$event_data = get_post_meta($post->ID, '_event_data', true);
		// 	$order_data = get_post_meta($post->ID, '_data', true);
		// 	do_action('purchase', ['event_data'=>$event_data,'order_data'=>$order_data]);
		// }
	}

	public function meta_boxes() {

		remove_meta_box(
			'submitdiv',
			'product_order',
			'side'
		);

		add_meta_box(
            'order_data'     // Reusing just 'postexcerpt' doesn't work.
        ,   'Thông tin'    // Title
        ,   array ( $this, 'order_data' ) // Display function
        ,   'product_order'              // Screen, we use all screens with meta boxes.
        ,   'normal'          // Context
        ,   'core'            // Priority
        );

	}

	public function order_data($post) {
		$events = get_post_meta($post->ID, '_events', true);
		//debug($events);
		?>
		<table class="product-order-info">
			<tr>
				<th>Số điện thoại</th>
				<td><?=esc_html($events['order_data']['phone'])?></td>
			</tr>
			<tr>
				<th>IP</th>
				<td><?=esc_html($events['order_data']['ip_address'])?></td>
			</tr>
			<tr>
				<th>Agent</th>
				<td><?=esc_html($events['order_data']['user_agent'])?></td>
			</tr>
			<tr>
				<th>URL</th>
				<td><?=esc_html($events['order_data']['url'])?></td>
			</tr>
			<tr>
				<th>URLs</th>
				<td>
				<?php
				//debug($order_data);
				if($events['order_data']['referrer']) {
					$referrer = explode(',', $events['order_data']['referrer']);
					foreach ($referrer as $key => $value) {
						echo '<p>'.esc_html(urldecode($value)).'</p>';
					}
				}
				?>
				</td>
			</tr>
		</table>
		<?php
	}

	public function enqueue_scripts($hook) {
		//debug_log($hook);
		global $post_type;

		if($post_type=='product_order' && ($hook=='edit.php' || $hook=='post.php')) {
			//add_thickbox();
			wp_enqueue_script('edit-product-order', THEME_URI.'/assets/js/admin-edit-product-order.js', array('jquery'), '', false);
			wp_enqueue_style('edit-product-order', THEME_URI.'/assets/css/admin-edit-product-order.css', array(), '');
		}

	}

	/**
	 * giá trị các cộng thông tin mởi rộng cho đối tượng(post)
	 */
	public function custom_columns_value( $column, $post_id ) {
		$quick_edit_nonce = wp_create_nonce('quick_edit_'.$post_id);
		$post = get_post($post_id);

    	$events = get_post_meta($post_id, '_events', true);

    	$referrer = isset($events['order_data']['url'])?$events['order_data']['url']:'';
    	$referrer .= (isset($events['order_data']['referrer']) && ''!=$events['order_data']['referrer'])?$events['order_data']['referrer']:'';
    	$referrer = ($referrer!='')?urldecode($referrer):'';
    	

		switch ($column) {
			case 'ID':
				echo esc_html($post_id);
				break;

			case 'image':
				//echo esc_html($post_id);
				break;

			case 'phone':
				if(isset($events['order_data']['phone'])) {
					?><div><?=esc_html(phone_8420($events['order_data']['phone']))?></div><?php
				}
				break;

			case 'source':

				if(strpos($referrer, 'facebook')!==false || strpos($referrer, 'fbclid')!==false) {
					echo 'Facebook';
				} elseif (strpos($referrer, 'google')!==false || strpos($referrer, 'gclid')!==false) {
					echo 'Google';
				} elseif (strpos($referrer, 'youtube')!==false) {
					echo 'Youtube';
				} elseif (strpos($referrer, 'zalo')!==false) {
					echo 'Zalo';
				} elseif (strpos($referrer, 'tiktok')!==false) {
					echo 'Tiktok';
				} else {
					echo '(Không xác định)';
				}
				break;

			case 'ads':
				if($referrer!='' && preg_match("/(?:.*)utm_content=([^,&]+)(?:.*)/", $referrer, $matches) ) {
					echo esc_html(str_replace('+', ' ', $matches[1]));
				}
				break;

			case 'product':
				if(isset($events['order_data']['id'])) {
					echo '<a href="'.esc_url(($events['order_data']['type']=='wpcf7')?admin_url( 'admin.php?page=wpcf7&post='.$events['order_data']['id'].'&action=edit' ):get_permalink( $events['order_data']['id'] )).'" target="_blank">'.esc_html(get_the_title($events['order_data']['id'])).'</a>';
				} else {
					echo 'Gửi số tư vấn';
				}
				break;

			case 'type':
				if(isset($events['order_data']['type'])) {
					switch ($events['order_data']['type']) {
						case 'contact':
							echo 'Gửi số điện thoại';
							break;
						case 'normal':
							echo esc_html(fw_get_db_settings_option('product_loop_order_button_text'));
							break;
						
						case 'premium':
							echo esc_html(fw_get_db_settings_option('product_loop_order_premium_button_text'));
							break;

						case 'wpcf7':
							echo isset($events['order_data']['id'])?esc_html(get_the_title($events['order_data']['id'])):'';
							break;
					}
				}

				break;

			case 'tasks':
				$purchase = absint(get_post_meta($post_id, '_purchase', true));

				?>
				<div class="product-order-tasks">
				<?php
				if($post->post_status=='pending' && $purchase==0) {
					if($events['order_data']['type']!='contact') {
						?>
						<button type="button" class="button button-primary send-purchase" data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>">Duyệt đơn</button>
						<button type="button" class="button button-secondary cancel-purchase" data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>">Hủy đơn</button>
						<?php
					} else {
						?>
						<button type="button" class="button button-primary send-contact" data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>">Duyệt đơn</button>
						<button type="button" class="button button-secondary cancel-contact" data-id="<?=$post_id?>" data-nonce="<?=esc_attr($quick_edit_nonce)?>">Hủy đơn</button>
						<?php
					}
				} else if($post->post_status=='publish' && $purchase==0) { ?>
					<span class="canceled">Đã hủy</span>
				<?php } else if($post->post_status=='publish' && $purchase==1) { ?>
					<span class="purchased">Đã duyệt</span>
				<?php } ?>
				</div>
				<?php

				break;
			
		}
		
	}

	/**
	 * Tiêu đề các cột thông tin mở rộng cho đối tượng(post)
	 */
	public function add_custom_columns_header( $columns ) {
		
		$cb = $columns['cb'];
		unset($columns['cb']);

		$title = $columns['title'];
		unset($columns['title']);

		if(isset($columns['thumbnail'])) {
			unset($columns['thumbnail']);
		}

		$new_columns = ['cb' => $cb, 'title' => $title];

		$new_columns['ID'] = 'ID';
		$new_columns['phone'] = 'Số điện thoại';
		$new_columns['source'] = 'Nguồn';
		$new_columns['ads'] = 'Quảng cáo';
		$new_columns['product'] = 'Sản phẩm';
		$new_columns['type'] = 'Loại';
		$new_columns['tasks'] = 'Tác vụ';

		$columns = array_merge($new_columns, $columns);
		return $columns;

	}


	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}

Admin_Product_Order::instance();