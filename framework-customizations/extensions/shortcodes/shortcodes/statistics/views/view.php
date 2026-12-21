<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

?>
<div class="fw-shortcode-statistics px-1 py-5">
	<div class="row g-5 justify-content-between">
		<div class="col-md-7 col-lg-8">
			<h2 class="statistics-heading section-title parallax-content" data-parallax="parallax">
			<?php
			if($atts['statistics_heading']) {
				echo nl2br(sanitize_textarea_field($atts['statistics_heading']));
			}
			?>
			</h2>
		</div>
		<div class="col-md-5 col-lg-4">
			<div class="statistics-content pt-2 parallax-content" data-parallax="parallax">
			<?php
			if($atts['statistics_content']) {
				echo nl2br(sanitize_textarea_field($atts['statistics_content']));
			}
			?>
			</div>
		</div>
	
		<?php
		if($atts['statistics_stat']) {
		?>
		<div class="col-12">
			<div class="stat-grid row g-3">
			<?php
			foreach ($atts['statistics_stat'] as $key => $value) {
				?>
				<div class="col-lg-4">
					<div class="stat parallax-content" data-parallax="parallax">
						<div class="stat-value">
							<strong><?=esc_html($value['number'])?></strong>
							<span>+</span>
						</div>
						<h3 class="stat-title"><?=esc_html($value['heading'])?></h3>
					</div>
				</div>
				<?php
			}
			?>
			</div>
		</div>
		<?php
		}
		?>
	</div>
</div>
<?php
