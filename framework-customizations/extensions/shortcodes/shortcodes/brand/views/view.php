<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

?>
<div class="fw-shortcode-brand px-1">
	<div class="brand-container">
		<?php if($atts['brand_heading']) { ?>
		<h2 class="brand-heading section-title parallax-content" data-parallax="parallax">
		<?php echo nl2br(sanitize_textarea_field($atts['brand_heading'])); ?>
		</h2>
		<?php
		}
		if($atts['brands']) {
		?>
		<div class="brand-grid row g-0">
		<?php
		foreach ($atts['brands'] as $key => $value) {
			?>
			<div class="col-lg-4">
				<div class="brand parallax-content" data-parallax="parallax">
					<div class="brand-image text-center">
						<?php
						if($value['image'])
							echo fw_get_attachment_image( $value['image'], 'large', false, ['alt'=>esc_attr($value['heading'])] );
						?>
					</div>
					<h3 class="brand-heading text-center"><?=esc_html($value['heading'])?></h3>
					<div class="brand-description d-flex justify-content-center align-items-center">
						<div><?=esc_html($value['description'])?></div>
						<?php
						if($value['url']) {
						?>
						<a href="<?=esc_url($value['url'])?>" class="view-detail btn btn-sm luxury-button ms-3 rounded-1 popup">
							<span>
								<span class="dashicons dashicons-arrow-right-alt2"></span>
								<span class="dashicons dashicons-arrow-right-alt2"></span>
								<span class="dashicons dashicons-arrow-right-alt2"></span>
							</span>
						</a>
						<?php
						}
						?>	
					</div>
				</div>
			</div>
			<?php
		}
		?>
		</div>

		<?php
		}
		?>
	</div>
</div>
<?php
