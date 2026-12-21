<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

?>
<div class="fw-shortcode-teamboard px-1">
	<div class="row g-5 justify-content-between">
		<div class="col-lg-4">
			<div class="teamboard-body d-flex flex-column h-100">
				<div class="teamboard-heading parallax-content" data-parallax="parallax">
					<h2 class="section-title"><?=esc_html($atts['heading'])?></h2>
				</div>
				<div class="teamboard-desc parallax-content" data-parallax="parallax">
					<?=nl2br(esc_html($atts['content']))?>
				</div>
				<div class="teamboard-button parallax-content" data-parallax="parallax">
				<?php
				if($atts['button_url']) {
					?>
					<a href="<?=esc_url($atts['button_url'])?>" class="button button-capsule button-outline popup"><?=esc_html($atts['button_title'])?></a>
					<?php
				}
				?>
				</div>
			</div>
		</div>
		<div class="col-lg-6">
			<div class="teamboard-grid row g-3">
			<?php
			if($atts['teamboard_items']) {
				foreach ($atts['teamboard_items'] as $key => $value) {
				?>
				<div class="col-sm-6">
					<div class="teamboard-item position-relative parallax-content" data-parallax="parallax">
						<div class="teamboard-item-image">
						<?php
						if($value['image']) {
							//echo wp_get_attachment_image( $value['image']['attachment_id'], 'large', false, ['alt'=>esc_attr($value['title'])] );
							echo fw_get_attachment_image( $value['image'], 'large', false, ['alt'=>esc_attr($value['title'])] );
						}
						?>
						</div>
						<div class="teamboard-item-body position-absolute w-100 h-100 start-0 bottom-0 d-flex flex-column justify-content-end p-3">
							<h3 class="teamboard-item-title"><?=esc_html($value['title'])?></h3>
							<h4 class="teamboard-item-subtitle"><?=esc_html($value['subtitle'])?></h4>
						</div>
					</div>
				</div>
				<?php
				}
			}
			?>
			</div>
		</div>
	</div>
</div>
<?php
