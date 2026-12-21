<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */
$type = isset($atts['type']) ? $atts['type'] : 'collaboration';
?>
<div class="fw-shortcode-apply px-1">
	<div class="row g-5">
		<div class="col-lg-6">
			<div class="apply-heading parallax-content" data-parallax="parallax">
				<h2 class="section-title"><?=nl2br(esc_html($atts['heading']))?></h2>
			</div>
		</div>
		<div class="col-lg-6">
			<div class="apply-body">
				<form class="apply-form">
					<input type="hidden" name="apply-subject" value="<?=esc_attr(preg_replace('/\s*\n\s*/', ' ', trim($atts['heading'])))?>">
					<input type="hidden" name="apply-type" value="<?=esc_attr($type)?>">
					<div class="form-fieldset">
						<label class="form-group parallax-content" data-parallax="parallax">
							<div class="apply-name form-label">Họ tên</div>
							<input type="text" class="form-control" name="apply-name" required>
						</label>
						<label class="form-group parallax-content" data-parallax="parallax">
							<div class="apply-phone form-label">Số điện thoại</div>
							<input type="tel" class="form-control" name="apply-phone" inputmode="tel" required>
						</label>
						<?php if ( 'collaboration' === $type ) { ?>
						<label class="form-group parallax-content" data-parallax="parallax">
							<div class="apply-province form-label">Địa điểm</div>
							<input type="text" class="form-control" name="apply-province" placeholder="Tỉnh / thành phố">
						</label>
						<?php } ?>
					</div>
					<div class="apply-form-response text-center"></div>
					<div class="apply-form-action d-flex justify-content-end align-items-center parallax-content" data-parallax="parallax">
						<div></div>
						<div><button type="submit" class="button button-capsule button-outline d-block text-nowrap"><?=esc_html($atts['button_title'])?></button></div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
