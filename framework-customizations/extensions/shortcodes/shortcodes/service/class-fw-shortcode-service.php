<?php if (!defined('FW')) die('Forbidden');

class FW_Shortcode_Service extends FW_Shortcode
{
	/**
	 * @internal
	 */
	public function _init()
	{
		//add_action('wp_footer', [$this, 'modals'], 20);
	}

	public function modals() {
		
		?>
		<div class="modal fade" id="service-video-modal" tabindex="-1" aria-labelledby="service-video-modal-label" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<h1 class="modal-title fs-5" id="service-video-modal-label"></h1>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body" id="service-video-modal-body">
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}