<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

if(!empty($atts['images'])) {
	$space = isset($atts['space']) ? absint($atts['space']) : 10;
	$loop = isset($atts['loop']) ? absint($atts['loop']) : 1;
	$autoplay = isset($atts['autoplay']) ? absint($atts['autoplay']) : 1;
	$interval = isset($atts['interval']) ? 1000*absint($atts['interval']) : 5000;
	$navs = isset($atts['navs']) ? absint($atts['navs']) : 1;
	$per_view = isset($atts['w0']) ? absint($atts['w0']) : 1;
	$w577 = isset($atts['w577']) ? absint($atts['w577']) : 2;
	$w769 = isset($atts['w769']) ? absint($atts['w769']) : 2;
	$w993 = isset($atts['w993']) ? absint($atts['w993']) : 3;
	$w1200 = isset($atts['w1200']) ? absint($atts['w1200']) : 4;
	$w1400 = isset($atts['w1400']) ? absint($atts['w1400']) : 5;

	$settings = [
		'slidesPerView' => $per_view,
		'spaceBetween' => $space,
		'loop' => $loop,
		'breakpoints' => [
			'577' => [
				'slidesPerView' => $w577
			],
			'769' => [
				'slidesPerView' => $w769
			],
			'993' => [
				'slidesPerView' => $w993
			],
			'1200' => [
				'slidesPerView' => $w1200
			],
			'1400' => [
				'slidesPerView' => $w1400
			],
		],
	];

	if($navs) {
		$settings['navigation'] = [
			'nextEl' => ".swiper-button-next",
			'prevEl' => ".swiper-button-prev",
		];
	}
	if($autoplay) {
		$settings['autoplay'] = [
			'delay' => $interval
		];
	}
?>
<div class="fw-shortcode-slideshow parallax-content" data-parallax="parallax">
	<div class="swiper" data-settings="<?=esc_attr(json_encode($settings))?>">
		<div class="swiper-wrapper">
		<?php
		foreach($atts['images'] as $image) {
			?>
			<div class="swiper-slide">
				<?php //echo wp_get_attachment_image( $image['attachment_id'], $atts['size'] ); ?>
				<?php echo fw_get_attachment_image( $image, $atts['size'] ); ?>
			</div>
			<?php
		}
		?>
		</div>
		<?php
		if($navs) {
		?>
		<div class="swiper-button-next"></div>
		<div class="swiper-button-prev"></div>
		<?php
		}
		?>
	</div>
</div>
<?php
}