<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

class FW_Shortcode_Interior_parts extends FW_Shortcode
{

	public function _init() {
		add_action('wp_footer', [$this, 'interior_part_link_html']);
	}

	public static function interior_part_link_html() {
		?>
		<a id="interior_part_link" class="btn btn-sm btn-danger position-fixed bottom-0 start-50 translate-middle-x mb-2 d-none" href="">Xem thêm</a>
		<?php
	}

}