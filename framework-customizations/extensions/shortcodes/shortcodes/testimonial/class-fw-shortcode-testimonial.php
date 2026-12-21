<?php if (!defined('FW')) die('Forbidden');

class FW_Shortcode_Testimonial extends FW_Shortcode
{
	/**
	 * @internal
	 */
	public function _init()
	{
		add_action('wp_footer', [$this, 'modals'], 20);
	}

	public function modals() {
		
		?>
		<div class="modal fade" id="testimonial-modal" tabindex="-1" aria-labelledby="testimonial-modal-label" aria-hidden="true">
			<div class="modal-dialog modal-lg modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h1 class="modal-title fs-5" id="testimonial-modal-label"></h1>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
							<!-- <span class="dashicons dashicons-no-alt"></span> -->
						</button>
					</div>
					<div class="modal-body" id="testimonial-modal-body">
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}