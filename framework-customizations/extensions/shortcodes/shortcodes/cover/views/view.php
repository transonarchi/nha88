<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

$video = isset($atts['video'])?$atts['video']:false;
$video_url = isset($atts['video_url'])?$atts['video_url']:false;

$thumbnail = isset($atts['thumbnail'])?$atts['thumbnail']:false;
$autoplay = isset($atts['autoplay'])?$atts['autoplay']:false;
$controls = isset($atts['controls'])?$atts['controls']:false;
$loop = isset($atts['loop'])?$atts['loop']:false;

// Căn văn bản: chỉ nhận 'center', còn lại (kể cả shortcode cũ chưa có option) giữ căn trái như trước
$text_center = isset($atts['text_align']) && 'center' === $atts['text_align'];
$cover_text_class = 'col-lg-9 cover-text' . ($text_center ? ' cover-text--center text-center' : '');
$cover_eyebrow = isset($atts['cover_eyebrow']) ? trim((string) $atts['cover_eyebrow']) : '';

?>
<div class="fw-shortcode-cover">
	<?php
	if($video_url || $video || $thumbnail) {
	?>
	<div class="cover position-relative d-flex align-items-center">
		<?php
		if($video_url || $video) {
			$video_html = '<video width="100%" preload="metadata" playsinline src="'.esc_url( ($video_url)?$video_url:$video['url'] ).'" type="video/mp4"';
			if($thumbnail) {
				$video_html .= ' poster="'.esc_url($thumbnail['url']).'"';
			}
			if($autoplay) {
				$video_html .= ' autoplay muted';
			}

			if(!$autoplay || $controls){
				$video_html .= ' controls';
			}

			if($loop) {
				$video_html .= ' loop';
			}

			$video_html .= ' class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover z-1">';
			$video_html .= '</video>';

			echo $video_html;
		} else {
			echo fw_get_attachment_image( $thumbnail, 'full', false, ['class' => 'position-absolute top-0 start-0 w-100 h-100 object-fit-cover z-1'] );
			echo '<div class="cover-overlay position-absolute top-0 start-0 w-100 h-100 z-2"></div>';
		}
		
		if(!empty($atts['cover_headings'])) {
		?>
		<div class="cover-overlay position-absolute top-0 start-0 w-100 h-100 z-2"></div>
		<div class="position-relative w-100 z-3">
			<div class="container-fluid">
				<div class="row justify-content-center">
					<div class="<?php echo esc_attr($cover_text_class); ?>">
						<?php if('' !== $cover_eyebrow) { ?>
						<p class="cover-eyebrow parallax-content" data-parallax="parallax"><?php echo esc_html($cover_eyebrow); ?></p>
						<?php } ?>
						<h1 class="cover-heading">
						<?php
						foreach($atts['cover_headings'] as $key => $value) {
							if($key==0) {
							?>
							<span class="d-block animate-title heading-<?=absint($key)?>" data-parallax="parallax">
								<span class="elem-outer">
									<span class="elem-inner"><?=esc_html($value['heading'])?></span>
								</span>
							</span>
							<?php
							} else {
							?>
							<span class="d-block parallax-content heading-<?=absint($key)?>" data-parallax="parallax">
								<?=esc_html($value['heading'])?>
							</span>
							<?php
							}
						}
						?>
						</h1>
						<?php if(!empty($atts['cover_description'])) { ?>
						<h3 class="cover-description mb-3 parallax-content" data-parallax="parallax"><?=esc_html($atts['cover_description'])?></h3>
						<?php } ?>
						<?php if(!empty($atts['cover_content'])) {
							$content = wp_format_content($atts['cover_content']);

							$html = str_get_html($content);

							// Phân tích domain từ URL (loại bỏ schema, path)
							//$host = parse_url(home_url(), PHP_URL_HOST);

							// Regex: bắt domain và loại trừ /wp-admin
							//$regex = '/^https?:\/\/(?:www\.)?' . preg_quote($host, '/') . '(?!\/(wp-admin|wp-content)).*$/i';

							foreach($html->find('a[href^="https://"],a[href^="http://"]') as $element) {
								$element->setAttribute('class', trim($element->class . ' popup'));
							}

							$content = (string)$html;

						?>
						<div class="cover-content mb-3 parallax-content" data-parallax="parallax"><?=$content?></div>
						<?php
						}
						?>
					</div>
				</div>
			</div>
		</div>
		<?php
		}
		?>
	</div>
	<?php
	}

	if(isset($atts['images']) && !empty($atts['images'])) {
	?>
	<div class="container-fluid py-4 parallax-content" data-parallax="parallax">
		<div class="d-flex flex-wrap flex-column flex-sm-row align-items-sm-end justify-content-sm-between">
			<div></div>
			<div class="cover-slideshow-nav justify-content-center">
				<div class="button-prev">Preview</div>
				<div class="button-next">Next</div>
			</div>
		</div>
		<div class="cover-slideshow">
			<div class="swiper">
				<div class="swiper-wrapper">
					<?php
					foreach ($atts['images'] as $image) {
						//debug($image);
					?>
					<div class="swiper-slide">
						<?php echo fw_get_attachment_image( $image, 'medium_large' ); ?>
					</div>
					<?php
					}
					?>
				</div>
			</div>
		</div>
		</div>
	<?php
	}

	if(isset($atts['url']) && $atts['url']) {
	?>
	<div class="container-fluid">
		<div class="cover-action">
			<a class="cover-button popup" href="<?=esc_url($atts['url'])?>"></a>
		</div>
	</div>
	<?php
	}
	?>
</div>
