<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

?>
<div class="fw-shortcode-introduction px-1">
	<div class="row g-5 justify-content-between w-100">
		<div class="<?php echo ($atts['image'])?'col-lg-4':'col';?>">
			<div class="introduction-body d-flex flex-column h-100">
				<div class="introduction-heading parallax-content" data-parallax="parallax">
					<h2 class="section-title"><?=esc_html($atts['heading'])?></h2>
				</div>
				<?php
				if($atts['content']) {
				?>
				<div class="introduction-desc parallax-content" data-parallax="parallax">
					<?=nl2br(esc_html($atts['content']))?>
				</div>
				<?php
				}
				
				if($atts['button_url']) {
				?>
				<div class="introduction-button parallax-content" data-parallax="parallax">
				<?php
				
					?>
					<a href="<?=esc_url($atts['button_url'])?>" class="popup button button-capsule button-outline"><?=esc_html($atts['button_title'])?></a>
					<?php
				
				?>
				</div>
				<?php
				}
				?>
			</div>
		</div>
		<?php if($atts['image']) { ?>
		<div class="col-lg-6">
			<div class="cover-wrap parallax-content" data-parallax="parallax">
			<?php
				//echo wp_get_attachment_image( $atts['image']['attachment_id'], 'large', false, ['alt'=>esc_attr($atts['heading'])] );
				echo fw_get_attachment_image( $atts['image'], 'large', false, ['alt'=>esc_attr($atts['heading'])] );
			?>
			</div>
		</div>
		<?php } ?>
	</div>
</div>
<?php
