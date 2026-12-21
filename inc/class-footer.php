<?php
namespace HomeViet;

class Footer {
	private static $instance = null;

	private function __construct() {
		add_action( 'template_redirect', [$this, 'display_footer_html'] );
		add_action( 'wp_footer', [$this, 'custom_scripts'], 100 );
		add_action( 'wp_footer', [$this, 'youtube_api'], 100 );

		// remove_action( 'wp_footer', 'snow_fall_print_web_component', 100 );
		// add_action( 'wp_footer', [$this, 'snow_fall_print_web_component'], 100 );
	}

	public function youtube_api() {
		?>
		<script type="text/javascript" id="youtube-video-api-scripts" data-no-optimize="1">
			/*
			 * Nạp YouTube IFrame API CÓ ĐIỀU KIỆN (trước đây nạp ở mọi trang: iframe_api + www-widgetapi.js ~100KB+).
			 *  - Trang có player dựng sẵn (.yt-video-iframe của shortcode YouTube, #single-product-video ở trang chi tiết)
			 *    => nạp ngay như cũ, onYouTubeIframeAPIReady bên dưới vẫn chạy.
			 *  - Trang chỉ có nút mở popup video => chưa nạp; main.js gọi hvWhenYouTubeReady() lúc mở popup.
			 *  - Trang không có video YouTube => không nạp.
			 * Không chiếm onYouTubeIframeAPIReady (đã dùng bên dưới) nên dò YT.Player để biết API sẵn sàng.
			 */
			(function () {
				var state = 0, queue = []; // state: 0 chưa nạp, 1 đang nạp, 2 sẵn sàng

				function apiReady() {
					return !!(window.YT && typeof window.YT.Player === 'function' && window.YT.loaded !== 0);
				}

				function flush() {
					var q = queue; queue = [];
					q.forEach(function (cb) {
						try { cb(); } catch (e) { if (window.console) { console.error(e); } }
					});
				}

				window.hvLoadYouTubeAPI = function () {
					if (state) { return; }
					state = 1;
					if (!document.querySelector('script[src*="youtube.com/iframe_api"]')) {
						var tag = document.createElement('script');
						tag.src = 'https://www.youtube.com/iframe_api';
						tag.async = true;
						document.head.appendChild(tag);
					}
					var tries = 0, timer = setInterval(function () {
						if (apiReady()) {
							clearInterval(timer);
							state = 2;
							flush();
						} else if (++tries > 150) { // 15 giây: bỏ cuộc, popup vẫn tự phát (iframe autoplay) chỉ thiếu nút play/pause riêng
							clearInterval(timer);
							queue = [];
							state = 0;
						}
					}, 100);
				};

				// Chạy cb khi API sẵn sàng (nạp API nếu chưa nạp)
				window.hvWhenYouTubeReady = function (cb) {
					if (apiReady()) { cb(); return; }
					queue.push(cb);
					window.hvLoadYouTubeAPI();
				};

				if (document.querySelector('.yt-video-iframe, #single-product-video')) {
					window.hvLoadYouTubeAPI();
				}
			})();
			
			function onShortcodeYTPlayerReady(event) {
				let settings = JSON.parse(event.target.g.dataset.settings);
				if(settings.autoplay) {
					event.target.mute();
					event.target.playVideo();
				}
			}

			function onShortcodeYTPlayerStateChange(event) {
				let settings = JSON.parse(event.target.g.dataset.settings);
				if(settings.loop && event.data == YT.PlayerState.ENDED) {
					event.target.playVideo();
				}
				if(event.data == YT.PlayerState.PAUSED || event.data == YT.PlayerState.UNSTARTED || event.data == YT.PlayerState.CUED) {
					event.target.g.closest('.shortcode-youtube-video').classList.add('paused');
					event.target.g.closest('.shortcode-youtube-video').classList.remove('playing');
					event.target.g.closest('.shortcode-youtube-video').classList.remove('buffering');
					event.target.g.closest('.shortcode-youtube-video').classList.remove('ended');
				} else if(event.data == YT.PlayerState.PLAYING) {
					event.target.g.closest('.shortcode-youtube-video').classList.remove('paused');
					event.target.g.closest('.shortcode-youtube-video').classList.add('playing');
					event.target.g.closest('.shortcode-youtube-video').classList.remove('buffering');
					event.target.g.closest('.shortcode-youtube-video').classList.remove('ended');
				} else if(event.data == YT.PlayerState.BUFFERING) {
					event.target.g.closest('.shortcode-youtube-video').classList.remove('paused');
					event.target.g.closest('.shortcode-youtube-video').classList.remove('playing');
					event.target.g.closest('.shortcode-youtube-video').classList.add('buffering');
					event.target.g.closest('.shortcode-youtube-video').classList.remove('ended');
				} else if(event.data == YT.PlayerState.ENDED) {
					event.target.g.closest('.shortcode-youtube-video').classList.remove('paused');
					event.target.g.closest('.shortcode-youtube-video').classList.remove('playing');
					event.target.g.closest('.shortcode-youtube-video').classList.remove('buffering');
					event.target.g.closest('.shortcode-youtube-video').classList.add('ended');
				}
			}

			function onYouTubeIframeAPIReady() {

				let yt_players = [],
					yt_frames = document.querySelectorAll('.yt-video-iframe');

				if(yt_frames.length>0) {
					yt_frames.forEach(function(el){
						let player = new YT.Player(el.id, {
							height: '1080',
							width: '1920',
							videoId: el.dataset.id,
							playerVars: JSON.parse(el.dataset.settings),
							events: {
								'onReady': onShortcodeYTPlayerReady,
								'onStateChange': onShortcodeYTPlayerStateChange
							}
						});
						yt_players.push(player);
					});
				}

				let shortcodePlays = document.querySelectorAll('.shortcode-youtube-video .play');
				let shortcodePauses = document.querySelectorAll('.shortcode-youtube-video .pause');
				shortcodePlays.forEach(function(play) {
					play.addEventListener("click", function() {
						yt_players[play.dataset.index].playVideo();
					});
				});
				shortcodePauses.forEach(function(pause) {
					pause.addEventListener("click", function() {
						yt_players[pause.dataset.index].pauseVideo();
					});
				});

				if (document.body.classList.contains("single")) {
					let singleProductPlayer;
					singleProductPlayer = new YT.Player('single-product-video', {
						events: {
							onReady: () => {
								let plays = document.querySelectorAll('#single-product-video-wrap .play');
								let pauses = document.querySelectorAll('#single-product-video-wrap .pause');
								plays.forEach(function(play) {
									play.addEventListener("click", function() {
										singleProductPlayer.playVideo();
									});
								});
								pauses.forEach(function(pause) {
									pause.addEventListener("click", function() {
										singleProductPlayer.pauseVideo();
									});
								});
							},
							onStateChange: (event) => {
								if(event.data == YT.PlayerState.ENDED) {
									event.target.playVideo();
								}
								if(event.data == YT.PlayerState.PAUSED || event.data == YT.PlayerState.UNSTARTED || event.data == YT.PlayerState.CUED) {
									event.target.g.closest('#single-product-video-wrap').classList.add('paused');
									event.target.g.closest('#single-product-video-wrap').classList.remove('playing');
									event.target.g.closest('#single-product-video-wrap').classList.remove('buffering');
									event.target.g.closest('#single-product-video-wrap').classList.remove('ended');
								} else if(event.data == YT.PlayerState.PLAYING) {
									event.target.g.closest('#single-product-video-wrap').classList.remove('paused');
									event.target.g.closest('#single-product-video-wrap').classList.add('playing');
									event.target.g.closest('#single-product-video-wrap').classList.remove('buffering');
									event.target.g.closest('#single-product-video-wrap').classList.remove('ended');
								} else if(event.data == YT.PlayerState.BUFFERING) {
									event.target.g.closest('#single-product-video-wrap').classList.remove('paused');
									event.target.g.closest('#single-product-video-wrap').classList.remove('playing');
									event.target.g.closest('#single-product-video-wrap').classList.add('buffering');
									event.target.g.closest('#single-product-video-wrap').classList.remove('ended');
								} else if(event.data == YT.PlayerState.ENDED) {
									event.target.g.closest('#single-product-video-wrap').classList.remove('paused');
									event.target.g.closest('#single-product-video-wrap').classList.remove('playing');
									event.target.g.closest('#single-product-video-wrap').classList.remove('buffering');
									event.target.g.closest('#single-product-video-wrap').classList.add('ended');
								}
							}
						}
					});
				}
			}
		</script>
		<?php
	}

	public function snow_fall_print_web_component() {
		?>
		<is-land on:media="(prefers-reduced-motion: no-preference)" on:idle>
			<snow-fall text="❄︎" style="--snow-fall-color: rebeccapurple"></snow-fall>
		</is-land>
		<?php
	}

	public function logout_post_password() {
		global $current_password;

		if(is_singular('contractor_page')) {
			?>
			<div class="contractor-actions-fixed position-fixed d-flex">
			<?php
			if($current_password) {
				?>
				<button class="logout-post-password btn btn-primary me-1" data-hash="<?=esc_attr(COOKIEHASH)?>" data-url="<?=esc_url(fw_current_url())?>" title="Nhập lại pass">
					<div class="d-flex align-items-center"><span class="dashicons dashicons-unlock"></span><span class="ms-1"><?php echo esc_html($current_password->description); ?></span></div>
				</button>
				<?php		
			}
			?>
			</div>
			<?php
			
		}
	}

	public function site_footer() {
	
		?>
		<footer id="site-footer" class="z-1">
			<?php \HomeViet\Footer::display_widgets(); ?>
			<div class="footer-bottom container-fluid text-center parallax-content" data-parallax="parallax">
				<?php echo esc_html( fw_get_db_settings_option('text_copyright') ); ?>
			</div>
		</footer>
		<?php
	}

	/**
	 * Modal đặt mua của 1 loại Sofa / Giường / Bàn ăn (trước đây 3 khối HTML chép y hệt trong modals()).
	 * Giữ nguyên id/class theo loại (#order-{type}, #frm-order-{type}, #{type}_customer_phone...) vì
	 * assets/js/main.js và GTM chọn theo các id này. Form gửi tới ajax order_{type} (inc/class-ajax.php).
	 *
	 * @param string $type  furniture | giuong | banan
	 */
	public static function product_type_modal($type) {
		if(!Products::exists($type)) {
			return;
		}
		?>
		<div class="modal fade" id="order-<?=$type?>" tabindex="-1" role="dialog" aria-labelledby="order-<?=$type?>-label">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="order-<?=$type?>-label">
							<span class="title-normal"><?=esc_html(get_option($type.'_order_popup_title', ''))?></span>
							<span class="title-premium hide"><?=esc_html(get_option($type.'_order_premium_popup_title', ''))?></span>
							<span class="title-quote hide"><?=esc_html(get_option($type.'_quote_popup_title', ''))?></span>
						</h5>
						<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<form id="frm-order-<?=$type?>" class="modal-body" method="POST" action="">
						<input type="hidden" id="<?=$type?>_attachment" name="<?=$type?>_attachment" value="0" required>
						<input type="hidden" id="<?=$type?>_code" name="<?=$type?>_code" value="" required>
						<input type="hidden" id="<?=$type?>_id" name="<?=$type?>_id" value="" required>
						<input type="hidden" id="<?=$type?>_ctype" name="ctype" value="normal" required>

						<?php
						$order_popup_desc = get_option($type.'_order_popup_desc', '');
						if($order_popup_desc!='') {
							?>
							<div class="mb-3 <?=$type?>-order-popup-desc"><?=wp_get_the_content($order_popup_desc)?></div>
							<?php
						}
						$order_premium_popup_desc = get_option($type.'_order_premium_popup_desc', '');
						if($order_premium_popup_desc!='') {
							?>
							<div class="mb-3 <?=$type?>-order-premium-popup-desc hide"><?=wp_get_the_content($order_premium_popup_desc)?></div>
							<?php
						}
						$quote_popup_desc = get_option($type.'_quote_popup_desc', '');
						if($quote_popup_desc!='') {
							?>
							<div class="mb-3 <?=$type?>-quote-popup-desc hide"><?=wp_get_the_content($quote_popup_desc)?></div>
							<?php
						}
						?>
						<?php // Form chỉ còn SĐT (bỏ trường họ tên {type}_customer_name) để giảm ma sát khi khách gửi yêu cầu. ?>
						<div class="mb-3">
							<input type="tel" id="<?=$type?>_customer_phone" name="<?=$type?>_customer_phone" placeholder="Số điện thoại" class="form-control" aria-label="Số điện thoại" autocomplete="tel" required>
							<div class="invalid-feedback"></div>
						</div>
						<div class="mb-3">
							<button type="submit" class="btn btn-lg luxury-button text-uppercase text-nowrap d-block w-100" id="order-<?=$type?>-submit"><span>Gửi yêu cầu</span></button>
						</div>
						<div id="order-<?=$type?>-message"></div>
						<div id="order-<?=$type?>-preview" class="position-relative"></div>
					</form>
				</div>
			</div>
		</div>
		<?php
	}

	public function modals() {
		global $popup;

		?>
		<?php
		// Modal đặt mua Sofa / Giường / Bàn ăn: #order-{type} (danh sách loại ở inc/class-products.php)
		foreach (Products::names() as $product_type) {
			self::product_type_modal($product_type);
		}
		?>
		
		<div class="modal fade" id="order-product" tabindex="-1" role="dialog" aria-labelledby="order-product-label">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="order-product-label">
							<span class="title-normal"><?=esc_html(get_option('product_order_popup_title', ''))?></span>
							<span class="title-premium hide"><?=esc_html(get_option('product_order_premium_popup_title', ''))?></span>
						</h5>
						<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<form id="frm-order-product" class="modal-body" method="POST" action="">
						<input type="hidden" id="product_attachment" name="product_attachment" value="0" required>
						<input type="hidden" id="product_code" name="product_code" value="" required>
						<input type="hidden" id="product_id" name="product_id" value="" required>
						<input type="hidden" id="ctype" name="ctype" value="normal" required>

						<?php
						$product_order_popup_desc = get_option('product_order_popup_desc', '');
						if($product_order_popup_desc!='') {
							?>
							<div class="mb-3 product-order-popup-desc"><?=wp_get_the_content($product_order_popup_desc)?></div>
							<?php
						}
						$product_order_premium_popup_desc = get_option('product_order_premium_popup_desc', '');
						if($product_order_premium_popup_desc!='') {
							?>
							<div class="mb-3 product-order-premium-popup-desc hide"><?=wp_get_the_content($product_order_premium_popup_desc)?></div>
							<?php
						}
						?>
						<?php // Form chỉ còn SĐT (bỏ trường họ tên product_customer_name) để giảm ma sát khi khách gửi yêu cầu. ?>
						<div class="mb-3">
							<input type="tel" id="product_customer_phone" name="product_customer_phone" placeholder="Số điện thoại" class="form-control" aria-label="Số điện thoại" autocomplete="tel" required>
							<div class="invalid-feedback"></div>
						</div>
						<div class="mb-3">
							<button type="submit" class="btn btn-lg luxury-button text-uppercase text-nowrap d-block w-100" id="order-product-submit"><span>Gửi yêu cầu</span></button>
						</div>
						<div id="order-product-message"></div>
						<div id="order-product-preview" class="position-relative"></div>
					</form>
				</div>
			</div>
		</div>

		<!-- modal-video-player -->
		<div class="modal" id="modal-video-player" tabindex="-1">
			<div class="modal-dialog">
				<div class="modal-content rounded-0">
					<div class="modal-body p-0">
						<button type="button" class="btn-close btn-close-white p-0 position-absolute text-red" data-bs-dismiss="modal" aria-label="Đóng lại"><span class="dashicons dashicons-no-alt"></span></button>
						<div id="video-player">
							<div class="ratio ratio-16x9"></div>
						</div>
						<div id="video-link" class="text-center p-2 position-absolute w-100 start-0 bg-black"></div>
					</div>
				</div>
			</div>
		</div>

		<!-- modal-popup-content -->
		<?php
		$close_button_left = $popup*30;
		?>
		<div class="modal" id="modal-popup-content" tabindex="-1">
			<div class="modal-dialog m-0">
				<div class="modal-content rounded-0 border-0">
					<button type="button" class="p-0 position-absolute close-button text-red z-3" data-bs-dismiss="modal" aria-label="Đóng lại" style="left:<?=$close_button_left?>px;"><span class="dashicons dashicons-no-alt"></span></button>
					<div class="modal-body p-0"></div>
				</div>
			</div>
		</div>
		<?php
	}

	public function custom_scripts() {
		$custom_script = fw_get_db_settings_option('footer_code', '');
		if(''!=$custom_script) {
			echo $custom_script;
		}
	}

	/**
	 * Trang hiện tại có bị tắt các nút cố định INBOX / CALL / ZALO không?
	 *
	 * Mặc định các nút hiển thị ở mọi trang; chỉ tắt ở những trang được chọn trong
	 * Giao diện > Theme Settings > Cài đặt chung > "Ẩn nút INBOX, CALL, ZALO ở trang"
	 * (option fixed_contact_hidden_pages, lưu mảng ID bài viết).
	 *
	 * Có filter 'homeviet_hide_fixed_contact_buttons' để code khác can thiệp nếu cần.
	 *
	 * @return bool
	 */
	private function is_fixed_contact_hidden() {
		$hidden = false;

		if ( is_singular() ) {
			$ids = fw_get_db_settings_option( 'fixed_contact_hidden_pages', array() );
			$ids = is_array( $ids ) ? array_filter( array_map( 'absint', $ids ) ) : array();

			$hidden = ! empty( $ids ) && in_array( (int) get_queried_object_id(), $ids, true );
		}

		return (bool) apply_filters( 'homeviet_hide_fixed_contact_buttons', $hidden );
	}

	public function footer_fixed() {
		// Trước đây ẩn toàn bộ thanh nút ở trang dùng template furniture.php; nay hiển thị mặc định ở mọi trang,
		// trang nào cần tắt nút INBOX / CALL / ZALO thì chọn trong Theme Settings > Cài đặt chung.
		$hide_contact = $this->is_fixed_contact_hidden();

		global $display_menu;
		global $fixed_menu;

		$popup_content = fw_get_db_settings_option('popup_content', '');
		$popup_content_button_text = fw_get_db_settings_option('popup_content_button_text', '');

		$popup_image = fw_get_db_settings_option('popup_image', '');
		$popup_target_url = fw_get_db_settings_option('popup_target_url', '');

		$zalo = fw_get_db_settings_option('zalo','');
		$zalo_label = fw_get_db_settings_option('zalo_label','');

		$hotline = fw_get_db_settings_option('hotline','');
		$hotline_label = fw_get_db_settings_option('hotline_label','');

		// Tham số thứ 2 là giá trị mặc định khi Theme Settings chưa lưu lại sau lần cập nhật này
		$tiktok_url = trim( (string) fw_get_db_settings_option('tiktok_url', 'https://www.tiktok.com/@kts.transon') );
		?>
		<div id="footer-buttons-fixed" class="position-fixed d-flex flex-column">
			<?php
			if($display_menu && $fixed_menu!='') {
				echo $fixed_menu;
			}
			?>
			<div class="d-flex w-100 justify-content-center z-2">
				<div class="d-flex flex-column justify-content-center">
				<?php
					/*
					$footer_links = fw_get_db_settings_option('footer_links');
					if($footer_links) {
						foreach ($footer_links as $key => $value) {
						?>
						<div class="my-2">
							<a class="<?php echo $is_customer_page ? 'customer-footer-go ':'footer-link '; ?>btn btn-danger d-block w-100 fw-bold popup" style="color:#ff0;" target="_blank" href="<?=esc_url($value['url'])?>"><?=esc_html($value['name'])?></a>
						</div>
						<?php
						}
					}
					*/

					if(is_page()) {
						$queried = get_queried_object();

						$summary_enabled = fw_get_db_settings_option('summary_enabled', '');
						$summary_content = '';
						$summary_button_text = fw_get_db_settings_option('summary_button_text', '');
						if($summary_enabled=='yes' && !empty($summary_button_text)) {
							$content = $queried->post_content;
					        if ( function_exists('fw_ext_page_builder_get_post_content') ) {
					            $content = fw_ext_page_builder_get_post_content($queried);
					        }

					        if(preg_match_all('/anchor\sname\=\"([^\"]+)\"/', $content, $matches)) {
					        	
					        	$summary_content = '<ul id="anchors-list" class="list-unstyled m-0 text-end fs-6">';
						        foreach ($matches[1] as $key => $anchor_name) {
						        	$name = html_entity_decode($anchor_name);
						        	$summary_content .= '<li class="my-2"><a class="text-white" href="#'.esc_attr(sanitize_title($name)).'">'.esc_html($name).'</a></li>';
						        }
						        $summary_content .= '</ul>';
								?>
								<div class="hotline w-100 mt-1 d-flex justify-content-end align-items-center">
									<button type="button" class="link-button d-block fixed-button" data-bs-html="true" data-bs-sanitize="false" data-bs-toggle="popover" data-bs-content="<?=esc_attr($summary_content)?>" data-bs-trigger="focus" tabindex="0"><span><?=esc_html($summary_button_text)?></span></button>
								</div>
								<?php
							}
						}

						$fixed_url = fw_get_db_post_option($queried->ID, 'fixed_url');
						$fixed_url_title = fw_get_db_post_option($queried->ID, 'fixed_url_title');
						$fixed_links = fw_get_db_post_option($queried->ID, 'fixed_links');
						if($fixed_url || $fixed_links) {
							?>
							<div class="hotline w-100 mt-1 d-flex justify-content-center align-items-center">
								<?php if($fixed_url) { ?>
								<a class="link-button fixed-link-button d-block fixed-button flex-grow-1" href="<?php echo esc_url($fixed_url); ?>"><span><?php echo esc_html($fixed_url_title); ?></span></a>
								<?php } ?>
								<?php
								if($fixed_links) {
									foreach ($fixed_links as $key => $value) {
									?>
									<a class="link-button fixed-link-button d-block fixed-button flex-grow-1" href="<?php echo esc_url($value['url']); ?>"><span><?php echo esc_html($value['name']); ?></span></a>
									<?php
									}
								}
								?>
							</div>
							<?php
						}

					}
					?>
					<div class="hotline d-flex align-items-center mt-1 justify-content-center">
						<?php
						// Nút TikTok: nút đầu tiên (bên trái) cùng hàng với các nút liên hệ. Xoá link trong Theme Settings để ẩn.
						if($tiktok_url!='') {
							?>
							<a id="tiktok-fixed-button" class="tiktok-fixed-button fixed-button d-flex align-items-center justify-content-center flex-shrink-0" href="<?php echo esc_url($tiktok_url); ?>" target="_blank" rel="noopener" aria-label="TikTok KTS. Trần Sơn" title="TikTok KTS. Trần Sơn">
								<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
							</a>
							<?php
						}

						// INBOX (nút mở popup), CALL, ZALO: bỏ qua ở các trang được chọn tắt
						if(!$hide_contact && $popup_content!='' && $popup_content_button_text != '') {
						?>
							<button type="button" class="link-button btn-popup-open btn-popup-content-open fixed-button d-block flex-grow-1 fw-bold" data-bs-toggle="modal" data-bs-target="#modal-popup"><span><?=esc_html($popup_content_button_text)?></span></button>
						<?php
						}

						if( !$hide_contact && $hotline!='' && $hotline_label!='') {
							?>
							<a class="call-button d-block fixed-button flex-grow-1" href="tel:<?php echo esc_attr($hotline); ?>"><span><?php echo wp_kses_post($hotline_label); ?></span></a>
							<?php
						}

						if( !$hide_contact && $zalo!='' && $zalo_label!='') {
							?>
							<a class="zalo-button d-block fixed-button flex-grow-1" href="https://zalo.me/<?=esc_attr($zalo)?>" target="_blank"><span><?php echo esc_html($zalo_label); ?></span></a>
							<?php
						}

						if($display_menu && $fixed_menu!='') {
							?>
							<div class="nav-toggle-fixed">
								<a href="javascript:;">
									<img src="<?=THEME_URI?>/assets/imgs/icon-menu.svg" title="Thực đơn" class="menu-open">
									<img src="<?=THEME_URI?>/assets/imgs/icon-close.svg" title="Đóng" class="menu-close">
								</a>
							</div>
							<?php
						}
						?>
					</div>
				</div>
			</div>
		</div>

		<!-- modals -->
		<?php
		/*
		if($summary_content!='') {
			?>
			<div class="modal fade" id="modal-popup" tabindex="-1">
				<div class="modal-dialog modal-lg modal-dialog-centered">
					<div class="modal-content rounded-0">
						<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
						<div class="modal-body">
						<?php
						echo wp_format_content($summary_content);
						?>
						</div>
					</div>
				</div>
			</div>
			<?php
		}
		*/
		if($popup_content!='') {
			?>
			<div class="modal fade" id="modal-popup" tabindex="-1">
				<div class="modal-dialog modal-lg modal-dialog-centered">
					<div class="modal-content rounded-0">
						<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
						<div class="modal-body">
						<?php
						$popup_content_video = fw_get_db_settings_option('popup_content_video', '');
						if($popup_content_video) {
							?>
							<video class="lazyvideo" width="100%" preload="none" muted playsinline data-src="<?=esc_url($popup_content_video['url'])?>" autoplay loop type="video/mp4"></video>
							<?php
						}
						echo wp_format_content($popup_content);
						?>
						</div>
					</div>
				</div>
			</div>
			<?php
		}

		if($popup_image && $popup_target_url && !(is_home()||is_front_page())) {
			?>
			<div class="modal fade" id="modal-popup-image" tabindex="-1">
				<div class="modal-dialog modal-xl modal-dialog-centered">
					<div class="modal-content rounded-0">
						<button type="button" class="btn-close btn-close-white p-0" data-bs-dismiss="modal" aria-label="Close"><span class="dashicons dashicons-dismiss"></span></button>
						<div class="modal-body p-0">
							<a href="<?php echo esc_url($popup_target_url); ?>" class="popup">
							<?php
								echo wp_get_attachment_image( $popup_image['attachment_id'], 'full', false );
							?>
							</a>
						</div>
					</div>
				</div>
			</div>
			<?php
		}

	}

	public static function display_widgets() {
		ob_start();

		$col_class = 'col-12';
		$cols = 0;
		if(is_active_sidebar( 'footer-1' )) {
			$cols += 1;
		}
		if(is_active_sidebar( 'footer-2' )) {
			$cols += 1;
		}
		if(is_active_sidebar( 'footer-3' )) {
			$cols += 1;
		}
		if(is_active_sidebar( 'footer-4' )) {
			$cols += 1;
		}
		switch ($cols) {
			case 2:
				$col_class = 'col-md-6';
				break;
			
			case 3:
				$col_class = 'col-lg-4';
				break;

			case 4:
				$col_class = 'col-lg-3';
				break;
		}
		?>
		<div class="site-footer-inner container-fluid footer-top">
			<div class="row" style="--bs-gutter-y: 20px;">
				<?php if(is_active_sidebar( 'footer-1' )) { ?>
				<div class="site-footer-col <?=$col_class?> parallax-content" data-parallax="parallax">
					<div class="fblock d-flex flex-column"><?php dynamic_sidebar('footer-1'); ?></div>
				</div>
				<?php } ?>
				<?php if(is_active_sidebar( 'footer-2' )) { ?>
				<div class="site-footer-col <?=$col_class?> parallax-content" data-parallax="parallax">
					<div class="fblock d-flex flex-column"><?php dynamic_sidebar('footer-2'); ?></div>
				</div>
				<?php } ?>
				<?php if(is_active_sidebar( 'footer-3' )) { ?>
				<div class="site-footer-col <?=$col_class?> parallax-content" data-parallax="parallax">
					<div class="fblock d-flex flex-column"><?php dynamic_sidebar('footer-3'); ?></div>
				</div>
				<?php } ?>
				<?php if(is_active_sidebar( 'footer-4' )) { ?>
				<div class="site-footer-col <?=$col_class?> parallax-content" data-parallax="parallax">
					<div class="fblock d-flex flex-column"><?php dynamic_sidebar('footer-4'); ?></div>
				</div>
				<?php } ?>
			</div>
		</div>
		<?php
		$footer_widgets = ob_get_clean();

		//$html = str_get_html($footer_widgets);

		// Phân tích domain từ URL (loại bỏ schema, path)
		//$host = parse_url(home_url(), PHP_URL_HOST);

		// Regex: bắt domain và loại trừ /wp-admin
		//$regex = '/^https?:\/\/(?:www\.)?' . preg_quote($host, '/') . '(?!\/(wp-admin|wp-content)).*$/i';

		// foreach($html->find('a[href^="https://"]') as $element) {
		// 	$element->setAttribute('class', trim($element->class . ' popup'));
		// }

		//echo (string)$html;
		echo $footer_widgets;
	}

	public function display_footer_html() {
		global $popup;

		// Phân tích domain từ URL (loại bỏ schema, path)
		// $current_host = parse_url(home_url(), PHP_URL_HOST);
		// $referer_host = parse_url($_SERVER['HTTP_REFERER'], PHP_URL_HOST);

		if( !$popup ) {
			add_action('wp_footer', [$this, 'site_footer'], 10);
			add_action('wp_footer', [$this, 'footer_fixed'], 20);
		}

		add_action('wp_footer', [$this, 'modals'], 20);
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}
Footer::instance();