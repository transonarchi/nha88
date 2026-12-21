<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * @var array $atts
 */

?>
<div class="fw-shortcode-contact-connect px-1">
	<div class="row g-5">
		<div class="col-lg-6">
			<div class="contact-connect-heading parallax-content" data-parallax="parallax">
				<h2 class="section-title"><?=nl2br(esc_html($atts['heading']))?></h2>
			</div>
		</div>
		<div class="col-lg-6">
			<div class="contact-connect-body">
				<form class="contact-connect-form">
					<input type="hidden" name="current-url" value="<?php echo esc_attr(fw_current_url()); ?>">
					<div class="form-fieldset">
						<label class="form-group parallax-content" data-parallax="parallax">
							<div class="contact-name form-label">Tên khách hàng</div>
							<input type="text" class="form-control" name="contact-name" required>
						</label>
						<label class="form-group parallax-content" data-parallax="parallax">
							<div class="contact-phone form-label">Số điện thoại</div>
							<input type="tel" class="form-control" name="contact-phone" required>
						</label>
						<label class="form-group parallax-content" data-parallax="parallax">
							<div class="contact-phone connect-phone form-label">Người được kết nối</div>
							<input type="tel" class="form-control" name="connect-phone" required>
						</label>
					</div>
					<div class="contact-connect-form-response"></div>
					<div class="contact-connect-form-action d-flex justify-content-between align-items-center parallax-content">
						<div>
							<?php
							if($atts['contact_phone']) {
								?>
								<a class="zalo-chat-button d-flex position-relative" href="https://zalo.me/<?=esc_attr($atts['contact_phone'])?>" target="_blank">
									<span>
										<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" viewBox="0 0 614.501 613.667" xml:space="preserve" width="30" height="30">
											<!-- Phần râu chat đã được làm dày hơn -->
											<path fill="#FFFFFF" d="M120,540 L20,650 L280,620 Z" />

											<!-- Các thành phần chữ Zalo -->
											<path fill="#FFFFFF" d="M464.721,301.399c-13.984-0.014-23.707,11.478-23.944,28.312c-0.251,17.771,9.168,29.208,24.037,29.202 c14.287-0.007,23.799-11.095,24.01-27.995C489.028,313.536,479.127,301.399,464.721,301.399z" />
											<path fill="#FFFFFF" d="M291.83,301.392c-14.473-0.316-24.578,11.603-24.604,29.024c-0.02,16.959,9.294,28.259,23.496,28.502 c15.072,0.251,24.592-10.87,24.539-28.707C315.214,313.318,305.769,301.696,291.83,301.392z" />

											<!-- Phần vòng tròn và nền chữ -->
											<path fill="#FFFFFF" d="M310.518,3.158C143.102,3.158,7.375,138.884,7.375,306.3s135.727,303.142,303.143,303.142 c167.415,0,303.143-135.727,303.143-303.142S477.933,3.158,310.518,3.158z M217.858,391.083 c-33.364,0.818-66.828,1.353-100.133-0.343c-21.326-1.095-27.652-18.647-14.248-36.583c21.55-28.826,43.886-57.065,65.792-85.621 c2.546-3.305,6.214-5.996,7.15-12.705c-16.609,0-32.784,0.04-48.958-0.013c-19.195-0.066-28.278-5.805-28.14-17.652 c0.132-11.768,9.175-17.329,28.397-17.348c25.159-0.026,50.324-0.06,75.476,0.026c9.637,0.033,19.604,0.105,25.304,9.789 c6.22,10.561,0.284,19.512-5.646,27.454c-21.26,28.497-43.015,56.624-64.559,84.902c-2.599,3.41-5.119,6.88-9.453,12.725 c23.424,0,44.123-0.053,64.816,0.026c8.674,0.026,16.662,1.873,19.941,11.267C237.892,379.329,231.368,390.752,217.858,391.083z M350.854,330.211c0,13.417-0.093,26.841,0.039,40.265c0.073,7.599-2.599,13.647-9.512,17.084 c-7.296,3.642-14.71,3.028-20.304-2.968c-3.997-4.281-6.214-3.213-10.488-0.422c-17.955,11.728-39.908,9.96-56.597-3.866 c-29.928-24.789-30.026-74.803-0.211-99.776c16.194-13.562,39.592-15.462,56.709-4.143c3.951,2.619,6.201,4.815,10.396-0.053 c5.39-6.267,13.055-6.761,20.271-3.357c7.454,3.509,9.935,10.165,9.776,18.265C350.67,304.222,350.86,317.217,350.854,330.211z M395.617,369.579c-0.118,12.837-6.398,19.783-17.196,19.908c-10.779,0.132-17.593-6.966-17.646-19.512 c-0.179-43.352-0.185-86.696,0.007-130.041c0.059-12.256,7.302-19.921,17.896-19.222c11.425,0.752,16.992,7.448,16.992,18.833 c0,22.104,0,44.216,0,66.327C395.677,327.105,395.828,348.345,395.617,369.579z M463.981,391.868 c-34.399-0.336-59.037-26.444-58.786-62.289c0.251-35.66,25.304-60.713,60.383-60.396c34.631,0.304,59.374,26.306,58.998,61.986 C524.207,366.492,498.534,392.205,463.981,391.868z" />
										</svg>
									</span>
									<strong><?=esc_html($atts['contact_phone_title'])?></strong>
								</a>
								<?php
							}
							?>
						</div>
						<div>
							<?php
							if($atts['contact_phone']) {
								?>
								<a class="contact-connect-call-button d-flex position-relative" href="tel:<?=esc_attr($atts['contact_phone'])?>">
									<span>
										<svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
										  <defs>
										    <!-- Định nghĩa mặt nạ (mask) để đục lỗ ống nghe trong suốt -->
										    <mask id="mask_smaller_call" maskUnits="userSpaceOnUse" x="0" y="0" width="30" height="30">
										      <!-- Nền mặt nạ màu trắng giữ lại hình tròn -->
										      <rect width="30" height="30" fill="white"/>
										      <!-- Ống nghe đã được thu nhỏ (scale 0.8) và căn giữa lại (translate 5.4) -->
										      <path transform="translate(5.4, 5.4) scale(0.8)" d="M6.62 10.79C8.06 13.62 10.38 15.94 13.21 17.38L15.41 15.18C15.68 14.91 16.08 14.82 16.43 14.94C17.55 15.31 18.76 15.51 20 15.51C20.55 15.51 21 15.96 21 16.51V20C21 20.55 20.55 21 20 21C10.61 21 3 13.39 3 4C3 3.45 3.45 3 4 3H7.5C8.05 3 8.5 3.45 8.5 4C8.5 5.25 8.7 6.45 9.07 7.57C9.18 7.92 9.1 8.31 8.82 8.59L6.62 10.79Z" fill="black"/>
										    </mask>
										  </defs>
										  
										  <!-- Vẽ hình tròn nền trắng bao phủ 30x30 và áp dụng mặt nạ -->
										  <circle cx="15" cy="15" r="15" fill="white" mask="url(#mask_smaller_call)"/>
										</svg>
									</span>
									<strong><?=esc_html(!empty($atts['contact_call_title'])?$atts['contact_call_title']:'Liên hệ KTS. TRẦN SƠN')?></strong>
								</a>
								<?php
							}
							?>
						</div>
						<div>
							<button type="submit" class="button button-capsule button-outline d-block"><?=esc_html($atts['button_title'])?></button>
						</div>
					</div>
				</form>
			</div>
		</div>
		<?php if($atts['offices']) { ?>
		<div class="col-md-12">
			<div class="contact-connect-offices">
			<?php
			foreach ($atts['offices'] as $key => $value) {
				?>
				<div class="contact-connect-office">
					<div class="row g-5 flex-md-row-reverse">
						<div class="col-md-6">
							<div class="contact-connect-office-cover parallax-content" data-parallax="parallax">
							<?php
							switch ($value['style']['type']) {
								case 'image':
									if(!empty($value['style']['image']['image'])):
									?>
									<div class="office-img"><?php
									echo fw_get_attachment_image( $value['style']['image']['image'], 'large', '', ['alt'=>esc_attr($value['title'])] );
									//echo wp_get_attachment_image( $value['style']['image']['image']['attachment_id'], 'large', '', ['alt'=>esc_attr($value['title'])] );
									?></div>
									<?php
									endif;

									break;
								
								case 'slider':

									if(!empty($value['style']['slider']['images'])):
									?>
									<div class="swiper office-imgs">
										<div class="swiper-wrapper">
											<?php
											foreach ($value['style']['slider']['images'] as $image) {
												
											?>
											<div class="swiper-slide">
												<?php
												//echo wp_get_attachment_image( $image['attachment_id'], 'large', '', ['alt'=>esc_attr($value['title'])] );
												echo fw_get_attachment_image( $image, 'large', '', ['alt'=>esc_attr($value['title'])] );
												?>
											</div>
											<?php
											}
											?>
										</div>
										<div class="swiper-button-next"></div>
										<div class="swiper-button-prev"></div>
									</div>
									<?php
									endif;

									break;

								case 'video':
									if($value['style']['video']['video']):

										$video_html = '<video width="100%" preload="none" playsinline src="'.esc_url(wp_get_attachment_url( $value['style']['video']['video']['attachment_id'] ) ).'" type="video/mp4"';
										if($value['style']['video']['poster']) {
											$video_html .= ' poster="'.esc_url(wp_get_attachment_url($value['style']['video']['poster']['attachment_id'])).'"';
										}
										$video_html .= ' autoplay muted';
										$video_html .= ' loop';
										$video_html .= '>';
										$video_html .= '</video>';

										echo '<div class="ratio ratio-16x9">'.$video_html.'</div>';
										
									endif;

									break;
							}
							?>
							</div>
						</div>
						<div class="col-md-6">
							<div class="contact-connect-office-info parallax-content" data-parallax="parallax">
								<strong><?=esc_html($value['title'])?></strong>
								<div><?=nl2br(esc_html($value['description']))?></div>
							</div>
						</div>
					</div>
				</div>
				<?php
			}
			?>
			</div>
		</div>
		<?php } ?>
	</div>
</div>
<?php
