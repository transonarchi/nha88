<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

class FW_Shortcode_Cover extends FW_Shortcode
{

	public function _init() {
		//add_action( 'wp_footer', [$this, 'modal_html'] );
	}

	public function modal_html() {
		$popup_title = $this->get_option('popup_title');
		$popup_content = $this->get_option('popup_content');
		?>
		<div class="modal fade" id="modal-cover-popup" tabindex="-1">
			<div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
				<div class="modal-content rounded-0">
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					<div class="modal-body"><?php echo ($popup_content) ? wp_format_content($popup_content) : ''; ?></div>
				</div>
			</div>
		</div>
		<?php
	}
}