<?php
namespace HomeViet;

class Shortcode {

	private static $instance = null;

	private function __construct() {
		
		add_shortcode( 'order_product', [$this, 'order_product_shortcode'] );

		/**
		 * Sofa / Giường / Bàn ăn (danh sách loại ở inc/class-products.php):
		 * [order_{type} attachment="" code="" class="" type="" id=""]nội dung[/order_{type}]
		 * mở modal #order-{type} (inc/class-footer.php). Thiếu shortcode thì wp_do_shortcode() trả false
		 * và nút Chọn mẫu / Thăm quan / Nhận báo giá ở loop không hiện.
		 */
		foreach ( Products::names() as $product_type ) {
			add_shortcode( 'order_'.$product_type, function( $atts, $content = '' ) use ( $product_type ) {
				return $this->render_order_link( $atts, $content, '#order-'.$product_type );
			} );
		}

	}

	/**
	 * [order_product attachment="" code="" class="" type="" id=""]nội dung[/order_product]
	 */
	public function order_product_shortcode( $atts, $content = '' ) {
		return $this->render_order_link( $atts, $content, '#order-product' );
	}

	/**
	 * Dùng chung cho các shortcode đặt hàng (trước đây mỗi hàm một bản chép y hệt).
	 * Dùng shortcode_atts() thay cho extract(): khi shortcode không có thuộc tính nào,
	 * WordPress truyền $atts = '' (chuỗi) và extract('') gây TypeError trên PHP 8; ngoài ra
	 * các biến chưa khai báo ($attachment, $class, $type, $id) sẽ sinh notice.
	 */
	private function render_order_link( $atts, $content, $target ) {
		$atts = shortcode_atts( [
			'attachment' => 0,
			'code'       => '',
			'class'      => '',
			'type'       => '',
			'id'         => 0,
		], $atts );

		$attachment = absint( $atts['attachment'] );

		$image_src = wp_get_attachment_image_src( $attachment, 'large' );
		$src = ($image_src) ? $image_src[0] : '';

		$image_src_full = wp_get_attachment_image_src( $attachment, 'full' );
		$src_full = ($image_src_full) ? $image_src_full[0] : '';

		ob_start();
		?>
		<a class="<?php echo esc_attr($atts['class']); ?>" style="cursor: pointer;" href="<?=esc_attr($target)?>" data-attachment="<?=$attachment?>" data-code="<?=esc_attr($atts['code'])?>" data-src="<?=esc_url($src_full)?>" data-src-medium="<?=esc_url($src)?>" data-type="<?=esc_attr($atts['type'])?>" data-id="<?=absint($atts['id'])?>" data-bs-toggle="modal"><?=$content?></a>
		<?php
		return ob_get_clean();
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}

}
Shortcode::instance();