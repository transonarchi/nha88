window.addEventListener('DOMContentLoaded', function(){
	const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
	const popoverList = [...popoverTriggerList].map(popoverTriggerEl => {
		const popover = new bootstrap.Popover(popoverTriggerEl, {
	        html: true, 
	        sanitize: false
	    });

	    return popover;
	});
	// console.log(document.referrer);
	// console.log(window.atob(getCookie('_ref')).split(','));

	function setCookieExpireAtLocalMidnight(name, value) {
		const now = new Date();

		// Tạo mốc 00:00 ngày mai (GIỜ LOCAL)
		const midnight = new Date(
			now.getFullYear(),
			now.getMonth(),
			now.getDate() + 1,
			0, 0, 0, 0
		);

		const maxAge = Math.floor((midnight - now) / 1000);

		document.cookie = encodeURIComponent(name)+'='+encodeURIComponent(value)+'; max-age='+maxAge+'; path=/; SameSite=Lax';
	}

	jQuery(function($){
		// Sofa / Giường / Bàn ăn: danh sách loại truyền từ PHP (theme.product_types ở inc/class-head.php,
		// lấy từ inc/class-products.php). Mọi khối JS theo loại bên dưới chạy theo danh sách này.
		const hv_product_types = (typeof theme !== 'undefined' && Array.isArray(theme.product_types)) ? theme.product_types : ['furniture', 'giuong', 'banan'];


		$('body').addClass('page-loaded');

		// Hàm bổ trợ để chạy video an toàn (tránh lỗi Promise của trình duyệt)
		function playVideo(video) {
			video.play().catch(error => {
				console.log("Autoplay bị chặn hoặc video chưa sẵn sàng:", error);
			});
		}

		// Hàm bổ trợ để dừng video an toàn
		function pauseVideo(video) {
			if (!video.paused) {
				//console.log('paused:', video);
				video.pause();
			}
		}

		if ('IntersectionObserver' in window) {
			function handleIntersectionParallaxObserver(entries) {
				entries.map((entry) => {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-show');
						parallaxObserver.unobserve(entry.target);
					}
				});
			}
			const parallaxs = document.querySelectorAll('.animate-title,.parallax-content,.parallax-text');
			//console.log(parallaxs);
			const parallaxObserver = new IntersectionObserver(
				handleIntersectionParallaxObserver,
				{ rootMargin: "100px" }
			);
			parallaxs.forEach(parallax => parallaxObserver.observe(parallax));
		}

		// Video thumbnail (video.lazyvideo): lazy-load + tự phát/dừng theo khung nhìn.
		// Dùng Set + observeLazyVideos(root) để áp được cho cả video chèn sau bằng AJAX ("Xem thêm"),
		// trước đây chỉ quét 1 lần lúc tải trang nên video trong bài tải thêm không bao giờ chạy.
		const lazyVideos = new Set();
		let lazyObserver = null,
			playObserver = null;

		if ('IntersectionObserver' in window) {

			lazyObserver = new IntersectionObserver((entries, observer) => {
				entries.forEach((entry) => {
					const video = entry.target;
					if (entry.isIntersecting) {
						//console.log('lazy:', video);
						// lazyload
						if(video.dataset.poster) {
							video.poster = video.dataset.poster;
						}
						video.src = video.dataset.src;
						video.load();
						video.removeAttribute("data-src");
						observer.unobserve(video);
					}
				});
			}, { root: null, rootMargin: "200px", threshold: 0 });

			playObserver = new IntersectionObserver(entries => {
				entries.forEach((entry) => {
					const video = entry.target;
					if (entry.isIntersecting) {
						
						// Đánh dấu video này ĐANG nằm trong khung nhìn
						video.dataset.inViewport = "true";

						// Chỉ phát nếu trang web cũng đang được focus (visible)
						if (document.visibilityState === "visible") {
							//console.log('play:', video);
							playVideo(video);
						}
					} else {
						// Đánh dấu video này ĐÃ thoát khỏi khung nhìn
						video.dataset.inViewport = "false";
						pauseVideo(video);
					}
				});
			}, { root: null, rootMargin: "0px", threshold: 0.6 });
		}

		/**
		 * Gắn lazy-load/autoplay cho mọi video.lazyvideo trong root (bỏ qua video đã gắn).
		 * @param {Document|Element|jQuery} root
		 */
		function observeLazyVideos(root) {
			const list = (root instanceof jQuery)
				? root.find('video.lazyvideo').add(root.filter('video.lazyvideo')).get()
				: Array.from((root || document).querySelectorAll('video.lazyvideo'));

			list.forEach(video => {
				if (lazyVideos.has(video)) return;
				lazyVideos.add(video);

				if (lazyObserver) {
					video.dataset.inViewport = "false"; // Khởi tạo trạng thái ban đầu
					lazyObserver.observe(video);
					playObserver.observe(video);
				} else {
					if(video.dataset.poster) {
						video.poster = video.dataset.poster;
					}
					video.src = video.dataset.src;
				}
			});
		}

		observeLazyVideos(document);

		// --- XỬ LÝ SỰ KIỆN MẤT/CÓ FOCUS (CHUYỂN TAB) ---
		document.addEventListener("visibilitychange", () => {
			lazyVideos.forEach(video => {
				// Video đã bị gỡ khỏi trang (vd. "Đẩy lên đầu" thay lại danh sách) → bỏ khỏi Set
				if (!video.isConnected) {
					lazyVideos.delete(video);
					return;
				}
				if (document.visibilityState === "visible") {
					// Khi user QUAY LẠI tab -> Chỉ phát những video đang nằm trong khung nhìn
					if (video.dataset.inViewport === "true") {
						playVideo(video);
					}
				} else {
					// Khi user CHUYỂN TAB hoặc ẨN trình duyệt -> Tạm dừng TẤT CẢ video ngay lập tức
					pauseVideo(video);
				}
			});
		});

		if ('IntersectionObserver' in window) {
			function handleIntersectionLazyAudios(entries) {
				entries.map((entry) => {
					//console.log(entry);
					if (entry.isIntersecting) {
						entry.target.src = entry.target.dataset.src;
						observer.unobserve(entry.target);
					}
				});
			}
			const lazyAudios = document.querySelectorAll('audio.lazyaudio');
			const observer = new IntersectionObserver(
				handleIntersectionLazyAudios,
				{ rootMargin: "100px" }
			);
			lazyAudios.forEach(lazyAudio => observer.observe(lazyAudio));
		} else {
			const lazyAudios = document.querySelectorAll('audio.lazyaudio');
			lazyAudios.forEach(lazyAudio => {
				lazyAudio.src = lazyAudio.dataset.src;
			});
		}

		$(document).resize();
		//Navigation
	    $(document).on("click", "body:not(.nav-opened) .nav-toggle a", function (e) {
	        e.preventDefault();
	        $("body").addClass("nav-opened")
	    });
	    $(document).on("click", "body.nav-opened .nav-toggle a", function (e) {
	        e.preventDefault();
	        $("body").removeClass("nav-opened")
	    });

	    $(document).on("click", "body:not(.nav-fixed-opened) .nav-toggle-fixed a", function (e) {
	        e.preventDefault();
	        $("body").addClass("nav-fixed-opened")
	    });
	    $(document).on("click", "body.nav-fixed-opened .nav-toggle-fixed a", function (e) {
	        e.preventDefault();
	        $("body").removeClass("nav-fixed-opened")
	    });
	    
		$(document).on('click', '.open-pc-path', function(e){
			let $btn = $(this),
				path = $btn.data('path');

			fetch('http://localhost:3210/?path='+path+'&key=@121');
		});

		$(document).on('click', 'a.pswp-item-0', function(e){
			let $this = $(this),
				url = $this.data('url');
			if(url!='') {
				$('#interior_part_link').attr('href', url).removeClass('d-none');
			}
		});

		$('.location-posts-slider').owlCarousel({
			items:3,
			loop:false,
			margin:16,
			// autoplay:true,
			// autoplayHoverPause:true,
			// autoplayTimeout: 5000,
			mouseDrag: false,
			touchDrag: false,
			pullDrag: false,
			freeDrag: false,
			dots: false,
			nav: true,
			responsive : {
				0 : {
					items: 1,
					touchDrag: true
				},
				768 : {
					items: 2,
					touchDrag: true
				},
				1200 : {
					items: 3,
					touchDrag: false
				}
			}
		});

		function init_loop_images2(el) {
			const $owl = $(el);

			if ($owl.hasClass('owl-loaded')) return;

			$owl.owlCarousel({
				items:3,
				lazyLoad:true,
				loop:false,
				touchDrag:false,
				mouseDrag:false,
				margin:5,
				nav: true,
				dots: false
			});
		}

		document.querySelectorAll('.images2.owl-carousel').forEach(carousel => {
			init_loop_images2(carousel);
		});

		document.querySelectorAll('.posts-masonry').forEach(container => {
			// Theo dõi DOM nếu có carousel mới (ajax, click, ...)
			const mutationObserver = new MutationObserver(mutations => {
				for (const m of mutations) {
					m.addedNodes.forEach(node => {
						if (!(node instanceof HTMLElement)) return;

						// node chính là owl
						if (node.classList.contains('owl-carousel')) {
							init_loop_images2(node);
						}

						// owl nằm bên trong node
						node.querySelectorAll?.('.owl-carousel').forEach(el => {
							init_loop_images2(el);
						});
					});
				}
			});
			mutationObserver.observe(container, { childList: true, subtree: true });
		});

		function init_loop_gallery(el) {
			const $owl = $(el);

			if ($owl.hasClass('owl-loaded')) return;

			$owl.owlCarousel({
				items:3,
				lazyLoad:true,
				loop:false,
				touchDrag:false,
				mouseDrag:false,
				margin:5,
				nav: true,
				dots: false
			});
		}

		document.querySelectorAll('.loop-gallery-slider').forEach(carousel => {
			init_loop_gallery(carousel);
		});

		hv_product_types.forEach(type => {
			document.querySelectorAll(`.${type}s-masonry`).forEach(container => {
				// Theo dõi DOM nếu có carousel mới (ajax, click, ...)
				const mutationObserver = new MutationObserver(mutations => {
					for (const m of mutations) {
						m.addedNodes.forEach(node => {
							if (!(node instanceof HTMLElement)) return;

							// node chính là owl
							if (node.classList.contains('owl-carousel')) {
								init_loop_gallery(node);
							}

							// owl nằm bên trong node
							node.querySelectorAll?.('.owl-carousel').forEach(el => {
								init_loop_gallery(el);
							});
						});
					}
				});
				mutationObserver.observe(container, { childList: true, subtree: true });
			});
		});

		function load_views(viewsIds) {
			if (viewsIds.length > 0) {
				fetch(API.root+"/v1/posts/views", {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
					},
					body: JSON.stringify({
						ids: viewsIds
					})
				})
				.then(response => {
					if (!response.ok) {
						throw new Error("Network response was not ok " + response.statusText);
					}
					return response.json(); // chuyển kết quả thành JSON
				})
				.then(data => {
					viewsIds.forEach(function(id){
						$('.views-wrap[data-id='+id+'] .views').text(data['views']['hits'+id]);
					});
				});
			}
		}

		let viewsEls = document.querySelectorAll(".views-wrap");
		let viewsIds = Array.from(viewsEls).map(el => el.dataset.id);
		load_views(viewsIds);

		function fb_publish_date($btn_save) {
			let $wrap = $btn_save.closest('.hentry'),
				$fb_publish_date = $wrap.find('.fb_publish_date'),
				$fb_publish_date_input = $wrap.find('.fb_publish_date-input'),
				postId = $btn_save.data('postid'),
				data = $fb_publish_date_input.find('input').val();

			$btn_save.prop('disabled', true);

			fetch(API.root+"/v1/posts/change_fb_publish_date", {
				method: "POST",
				headers: {
					"Content-Type": "application/json",
					"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
				},
				body: JSON.stringify({
					post_id: postId,
					fb_publish_date: data
				})
			})
			.then(response => {
				if (!response.ok) {
					alert("Network response was not ok " + response.statusText);
				}
				return response.json(); // chuyển kết quả thành JSON
			})
			.then(data => {
				if(data.status=='ok'){
                	if(data.fb_publish_date!='') {
                		$fb_publish_date.addClass('px-2');
                	} else {
                		$fb_publish_date.removeClass('px-2');
                	}
                    $fb_publish_date.text(data.fb_publish_date);
                    $fb_publish_date.removeClass('d-none');
					$fb_publish_date_input.addClass('d-none');
                } else {
                    alert('Lỗi: ' + data.status);
                }
			})
			.catch(error => {
				alert('Lỗi: ' + error);
			})
			.finally(() => {
				$btn_save.prop('disabled', false);
			});
		}

		$(document).on('click', '.fb_publish_date-save', function(e){
			fb_publish_date($(this));
		});

		$(document).on('keypress', '.fb_publish_date-input input', function(e){
			if(e.which == 13) {
				fb_publish_date($(this).closest('.hentry').find('.fb_publish_date-save'));
			}
		});

		$(document).on('click', '.fb_publish_date-toggle-edit', function(e){
			e.stopPropagation();

			let $this = $(this);
				$wrap = $this.closest('.hentry'),
				$fb_publish_date = $wrap.find('.fb_publish_date'),
				$fb_publish_date_input = $wrap.find('.fb_publish_date-input'),
				$input = $fb_publish_date_input.find('input');

			$fb_publish_date.toggleClass('d-none');
			$fb_publish_date_input.toggleClass('d-none');

			// Get the length of the input's value
			var valueLength = $input.val().length;

			// Focus the input field and set the cursor position to the end
			$input.focus();
			$input[0].setSelectionRange(valueLength, valueLength);

			$input.focus();
		});

		$(document).on('click', '.fb_publish_date-input', function(e){
			e.stopPropagation();
		});

		$(document).on('click', 'body', function(){
			let $body = $(this);
			$body.find('.fb_publish_date').removeClass('d-none');
			$body.find('.fb_publish_date-input').addClass('d-none');
		});

		$(document).on('click', 'a.popup[href^="http"]', function(e){
			e.preventDefault();

			let $a = $(this),
				i=getParam('popup'),
				$modal = $('#modal-popup-content'),
				src = add_query_url('popup', (i==null)?1:parseInt(i)+1, $a.attr('href'));
			
			$modal.find('.modal-body').html('<iframe src="'+src+'" style="border:0;">');

			$modal.modal('show');

			$('#modal-video-player').modal('hide');

			return false;
		});

		function check_input_phone_number(p) {
			const patt = /^(\+?\d{1,3}[-.\s]?)?(\(?\d{3}\)?[-.\s]?)?\d{3}[-.\s]?\d{4}$/;
			return patt.test(p);
		}

		function check_validity($form) {
			let valid = true;
			
			$form.find('input.wpcf7-form-control').each(function(index, el){
				let $el = $(el);

				switch(el.type) {
					case 'text':
						
						if(($el.attr('aria-required')=='true' && $el.val()=='') || el.validity.tooLong) {
							valid = false;
						}
						break;
					case 'tel':
						if(($el.attr('aria-required')=='true' && $el.val()=='') || !check_input_phone_number(el.value)) {
							valid = false;
						}
						break;
				}

			});

			return valid;
		}
		
		let $actions_fixed = $('.actions-fixed');
		let $actions = $('#product-actions');
		
		if($actions.length>0 && $actions_fixed.length>0) {
			if ("IntersectionObserver" in window) {
				let actionsObserver = new IntersectionObserver(function(entries, observer) {
					entries.forEach(function(actions) {
						if(actions.isIntersecting===false && actions.boundingClientRect.top<0) {
							$actions_fixed.addClass('visible');
						} else {
							$actions_fixed.removeClass('visible');
						}
						
					});
				}, {rootMargin: "0px",threshold: 0});

				actionsObserver.observe($actions.get(0));

			}
		}

		if($('body').hasClass('single')) {

			var sync1 = $(".single-gallery .slider");
			var sync2 = $(".single-gallery .navigation-thumbs");

			var thumbnailItemClass = '.owl-item';
			var args = {
				// video:false,
				items:1,
				lazyLoad:true,
				loop:false,
				autoplay:true,
				autoHeight:true,
				autoplayTimeout:3000,
				autoplayHoverPause:true,
				nav: true,
				dots: false,
				onInitialized: () => {
					sync1.closest('.single-slider-wrap').removeAttr('class').removeAttr('style');
					sync1.closest('.single-slider').removeAttr('class').removeAttr('style');
				}
			};
			if(sync1.hasClass('has-video')) {
				args.autoplay = false;
			}
			var slides = sync1.owlCarousel(args).on('changed.owl.carousel', syncPosition).on('loaded.owl.lazy', function(e){
				let owl = $(this);
				owl.parent().find('.design-style, .costs-info').removeClass('hidden');
			});

			function syncPosition(el) {
				$owl_slider = $(this).data('owl.carousel');
				var loop = $owl_slider.options.loop;

				if(loop){
					var count = el.item.count-1;
					var current = Math.round(el.item.index - (el.item.count/2) - .5);
					if(current < 0) {
						current = count;
					}
					if(current > count) {
						current = 0;
					}
				}else{
					var current = el.item.index;
				}

				var owl_thumbnail = sync2.data('owl.carousel');
				var itemClass = "." + owl_thumbnail.options.itemClass;

				var thumbnailCurrentItem = sync2
				.find(itemClass)
				.removeClass("synced")
				.eq(current);

				thumbnailCurrentItem.addClass('synced');

				if (!thumbnailCurrentItem.hasClass('active')) {
					var duration = 300;
					sync2.trigger('to.owl.carousel',[current, duration, true]);
				}   
			}

			var thumbs = sync2.owlCarousel({
				items:4,
				lazyLoad:true,
				loop:false,
				margin:10,
				autoplay:false,
				nav: true,
				dots: false,
				// responsive : {
				// 	0 : {
				// 		items: 2
				// 	},
				// 	768 : {
				// 		items: 4
				// 	}
				// },
				onInitialized: function (e) {
					var thumbnailCurrentItem =  $(e.target).find(thumbnailItemClass).eq(this._current);
					thumbnailCurrentItem.addClass('synced');
				}
			})
			.on('click', thumbnailItemClass, function(e) {
				e.preventDefault();
				var duration = 300;
				var itemIndex =  $(e.target).parents(thumbnailItemClass).index();
				sync1.trigger('to.owl.carousel',[itemIndex, duration, true]);
			}).on("changed.owl.carousel", function (el) {
				var number = el.item.index;
				$owl_slider = sync1.data('owl.carousel');
				$owl_slider.to(number, 100, true);
			});
		}

		let popped_popup_content = getCookie('popped_popup_content');
		if($('#modal-popup').length>0 && theme.preview!='1' && !popped_popup_content && theme.popup_content_timeout>-1) {
			
			const popup_content = new bootstrap.Modal('#modal-popup');
			
			setTimeout(function(){
				popup_content.show();
				setCookie('popped_popup_content', 1, 1);
			}, 1000*parseInt(theme.popup_content_timeout));
			
		}
		
		$('a[href$="#"]').on('click', function(e){
			e.preventDefault();
			return false;
		});
		
		// xử lý sub menu
		$('#main-nav a.toggle-sub-menu').on('click', function(e){
			e.preventDefault();
			e.stopPropagation();
			let $this = $(this);
			
			$this.parent('li').siblings().find('ul.sub-menu').removeClass('open');

			let sub = $this.next('ul.sub-menu');

			sub.toggleClass('open');
		});

		$('body').on('click', function(e){
			$('#main-nav ul.sub-menu').removeClass('open');
		});

		let lightbox;

		function initLightbox() {
			if (lightbox) {
				lightbox.destroy();
			}

			lightbox = new PhotoSwipeLightbox({
				gallery: '.pswp-gallery',
				children: 'a.pswp-item',
				pswpModule: PhotoSwipe
			});

			lightbox.addFilter('domItemData', (itemData, el, link) => {
				itemData.src = link.href;
				itemData.w = +link.dataset.pswpWidth;
				itemData.h = +link.dataset.pswpHeight;
				itemData.title = link.querySelector('img')?.alt || '';
				return itemData;
			});

			lightbox.on('openingAnimationEnd', () => {
				
			});
			lightbox.on('closingAnimationStart', () => {
				$('#interior_part_link').attr('href', '').addClass('d-none');
			});
			

			lightbox.init();
		}
		initLightbox();

		const $pmsr = $(['.posts-masonry', '.interiors-masonry', '.interior_parts-masonry', '.constructions-masonry', '.portfolios-masonry', ...hv_product_types.map(type => `.${type}s-masonry`), '.projects-masonry', '.cprojects-masonry'].join(', '));
		$pmsr.each(function(){
			const $grid = $(this);
			$grid.isotope();
			$grid.imagesLoaded(() => {
				$grid.isotope('layout');
			});
		});

		/**
		 * Placeholder cho ảnh đại diện khi "Xem thêm" – dùng chung cho mọi loại masonry.
		 *
		 * Bám vào img.wp-post-image (class WP tự gắn cho the_post_thumbnail) nên đúng với mọi *-loop.php
		 * dù ảnh nằm trong a.popup hay trực tiếp trong .entry-thumbnail.
		 * Ảnh WP có width/height + CSS img{height:auto} → trình duyệt giữ đúng chỗ ngay khi chèn HTML,
		 * nên xếp masonry NGAY; nền của chính thẻ img hiện shimmer, ảnh tải xong thì fade-in.
		 *
		 * @param {jQuery}   $items     các item mới
		 * @param {Function} onSettled  gọi khi một ảnh tải xong/lỗi (relayout phòng ảnh thiếu width/height)
		 */
		function hv_thumb_placeholders($items, onSettled) {
			$items.find('img.wp-post-image').each(function(){
				const img = this;

				if (img.complete && img.naturalWidth > 0) return; // ảnh đã có trong cache

				img.classList.add('hv-thumb-loading');

				// Ảnh thiếu width/height thì chưa biết tỉ lệ → giữ chỗ tạm 4:3, tải xong trả về tỉ lệ thật
				const noSize = !img.getAttribute('width') || !img.getAttribute('height');
				if (noSize) {
					img.style.width = '100%';
					img.style.aspectRatio = '4 / 3';
				}

				const done = () => {
					img.classList.remove('hv-thumb-loading');
					if (noSize) {
						img.style.width = '';
						img.style.aspectRatio = '';
					}
					img.classList.add('hv-thumb-in');
					img.addEventListener('animationend', () => img.classList.remove('hv-thumb-in'), { once: true });
					onSettled();
				};
				img.addEventListener('load', done, { once: true });
				img.addEventListener('error', done, { once: true });
			});
		}

		/**
		 * "Xem thêm" dùng chung cho mọi loại masonry (trước đây là 10 khối code gần như giống hệt).
		 *
		 * Quy ước tên (khớp Template_Tags + REST trong inc/class-api.php):
		 *   nút     .{type}-masonry-loadmore-button   (data-args, data-sig, data-page, data-pages)
		 *   khung   .{type}-masonry-section > .{type}-masonry
		 *   REST    POST {API.root}/v1/{type}/masonry_loadmore  → { html }
		 *
		 * @param {string} type  vd. 'posts', 'cprojects', 'interior_parts'
		 */
		function hv_masonry_loadmore(type) {
			$('.'+type+'-masonry-loadmore-button').on('click', function(e){
				let $this = $(this),
					$container = $this.closest('.'+type+'-masonry-section'),
					$msr = $container.find('.'+type+'-masonry'),
					pages = parseInt($this.data('pages')),
					page = parseInt($this.data('page'))+1,
					args = $this.data('args'),
					btn_text = $this.data('btn-text') || $this.text();

				if ($this.prop('disabled') || page > pages) return;

				$this.data('btn-text', btn_text);
				$this.text('Đang tải...');
				$this.prop('disabled', true); // khoá trong lúc tải → bấm liên tục không tải trùng trang

				// Gộp nhiều yêu cầu relayout trong cùng 1 frame thành 1 lần
				let relayoutQueued = false;
				const queueRelayout = () => {
					if (relayoutQueued) return;
					relayoutQueued = true;
					requestAnimationFrame(() => {
						relayoutQueued = false;
						$msr.isotope('layout');
					});
				};

				fetch(API.root+"/v1/"+type+"/masonry_loadmore", {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
					},
					body: JSON.stringify({
						args:args,
						sig:$this.attr('data-sig'),
						page:page,
						pages:pages
					})
				})
				.then(response => {
					if (!response.ok) {
						throw new Error("Network response was not ok " + response.statusText);
					}
					return response.json(); // chuyển kết quả thành JSON
				})
				.then(data => {
					const $items = $(data.html).filter('.hentry');

					// Owl (.images2) khởi tạo sau khi chèn (MutationObserver) làm đổi chiều cao item → relayout
					$items.on('initialized.owl.carousel refreshed.owl.carousel', '.owl-carousel', queueRelayout);

					hv_thumb_placeholders($items, queueRelayout);

					$msr.append($items);

					observeLazyVideos($items); // video thumbnail của bài tải thêm

					const viewsIds = [];
					$items.find(".views-wrap").each(function(index, el){
						viewsIds.push(parseInt($(el).data('id')));
					});

					load_views(viewsIds);

					// Xếp ngay, không chờ ảnh. rAF để MutationObserver kịp khởi tạo Owl trước khi đo.
					requestAnimationFrame(() => {
						$msr.isotope('appended', $items);
					});

					initLightbox();

					$container.find('.loaded-page').text(page);
					$container.find('.loaded-bar').css('width',(100*page/pages)+'%');
					$this.data('page',page);
				})
				.catch(err => {
					console.error(type+' masonry_loadmore:', err);
					page = page - 1; // tải lỗi → giữ nguyên trang hiện tại để bấm lại
				})
				.finally(() => {
					$this.text(btn_text);
					$this.prop('disabled', page >= pages);
				});
			});
		}

		[
			'posts',
			'cprojects',
			'projects',
			'portfolios',
			'interior_parts',
			'interiors',
			'constructions',
			...hv_product_types.map(type => `${type}s`), // Sofa / Giường / Bàn ăn
		].forEach(hv_masonry_loadmore);

		// Sofa / Giường / Bàn ăn: nút "Đẩy lên đầu" (.{type}-push-to-top, REST /v1/{type}s/push_to_top).
		// Trước đây 3 khối chép y hệt, chỉ khác tên loại.
		function hv_product_push_to_top(type) {
			$(document).on('click', `.${type}-push-to-top`, function(e){
				let $this = $(this),
					$container = $this.closest(`.${type}s-masonry-section`),
					$msr = $container.find(`.${type}s-masonry`),
					id = $this.data('id'),
					args = $this.data('args');

				$this.prop('disabled', true);

				fetch(API.root+`/v1/${type}s/push_to_top`, {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
					},
					body: JSON.stringify({
						id:id,
						args:args
					})
				})
				.then(response => {
					if (!response.ok) {
						throw new Error("Network response was not ok " + response.statusText);
					}
					return response.json(); // chuyển kết quả thành JSON
				})
				.then(data => {
					const $items = $(data.html).filter('.hentry');
					$msr.isotope('destroy');
					$msr.html($items);

					const viewsIds = [];
					$items.find(".views-wrap").each(function(index, el){
						viewsIds.push(parseInt($(el).data('id')));
					});

					load_views(viewsIds);

					$msr.imagesLoaded($items).always(() => {
						requestAnimationFrame(() => {
							$msr.isotope();
							$msr.isotope('layout');
						});
					});

					initLightbox();

					const $load_more = $container.find(`.${type}s-masonry-loadmore-wrap`);

					if($load_more.length>0) {
						$load_more.find('.loaded-page').text(1);
						$load_more.find('.loaded-bar').css('width',(100/$load_more.find(`.${type}s-masonry-loadmore-button`).data('pages'))+'%');
						$load_more.find(`.${type}s-masonry-loadmore-button`).data('page',1);
					}
					
					let scrt = $container.offset().top;
					if($('#site-header').length>0) {
						scrt -= $('#site-header').outerHeight();
					}
					if($('#wpadminbar').length>0) {
						scrt -= $('#wpadminbar').outerHeight();
					}
					
					$('html,body').scrollTop(scrt);
					
				}).finally(()=>{
					$this.prop('disabled', false);
				});
			});
		}
		hv_product_types.forEach(hv_product_push_to_top);

		$(document).on('click', '.post-push-to-top', function(e){
			let $this = $(this),
				$container = $this.closest('.posts-masonry-section'),
				$msr = $container.find('.posts-masonry'),
				id = $this.data('id'),
				args = $this.data('args');

			$this.prop('disabled', true);

			fetch(API.root+"/v1/posts/push_to_top", {
				method: "POST",
				headers: {
					"Content-Type": "application/json",
					"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
				},
				body: JSON.stringify({
					id:id,
					args:args
				})
			})
			.then(response => {
				if (!response.ok) {
					throw new Error("Network response was not ok " + response.statusText);
				}
				return response.json(); // chuyển kết quả thành JSON
			})
			.then(data => {
				const $items = $(data.html).filter('.hentry');
				$msr.isotope('destroy');
				$msr.html($items);

				const viewsIds = [];
				$items.find(".views-wrap").each(function(index, el){
					viewsIds.push(parseInt($(el).data('id')));
				});

				load_views(viewsIds);

				$msr.imagesLoaded($items).always(() => {
					requestAnimationFrame(() => {
						$msr.isotope();
						$msr.isotope('layout');
					});
				});

				initLightbox();

				const $load_more = $container.find('.posts-masonry-loadmore-wrap');

				if($load_more.length>0) {
					$load_more.find('.loaded-page').text(1);
					$load_more.find('.loaded-bar').css('width',(100/$load_more.find('.posts-masonry-loadmore-button').data('pages'))+'%');
					$load_more.find('.posts-masonry-loadmore-button').data('page',1);
				}
				
				let scrt = $container.offset().top;
				if($('#site-header').length>0) {
					scrt -= $('#site-header').outerHeight();
				}
				if($('#wpadminbar').length>0) {
					scrt -= $('#wpadminbar').outerHeight();
				}
				
				$('html,body').scrollTop(scrt);

			}).finally(()=>{
				$this.prop('disabled', false);
			});
		});
	
		$(document).on('click', '.interior-push-to-top', function(e){
			let $this = $(this),
				$container = $this.closest('.interiors-masonry-section'),
				$msr = $container.find('.interiors-masonry'),
				id = $this.data('id'),
				args = $this.data('args');

			$this.prop('disabled', true);

			fetch(API.root+"/v1/interiors/push_to_top", {
				method: "POST",
				headers: {
					"Content-Type": "application/json",
					"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
				},
				body: JSON.stringify({
					id:id,
					args:args
				})
			})
			.then(response => {
				if (!response.ok) {
					throw new Error("Network response was not ok " + response.statusText);
				}
				return response.json(); // chuyển kết quả thành JSON
			})
			.then(data => {
				const $items = $(data.html).filter('.hentry');
				$msr.isotope('destroy');
				$msr.html($items);

				let viewsIds = [];
				$items.find(".views-wrap").each(function(index, el){
					viewsIds.push(parseInt($(el).data('id')));
				});

				load_views(viewsIds);

				$msr.imagesLoaded($items).always(() => {
					requestAnimationFrame(() => {
						$msr.isotope();
						$msr.isotope('layout');
					});
				});

				initLightbox();

				let $load_more = $container.find('.interiors-masonry-loadmore-wrap');

				if($load_more.length>0) {
					$load_more.find('.loaded-page').text(1);
					$load_more.find('.loaded-bar').css('width',(100/$load_more.find('.interiors-masonry-loadmore-button').data('pages'))+'%');
					$load_more.find('.interiors-masonry-loadmore-button').data('page',1);
				}
				
				let scrt = $container.offset().top;
				if($('#site-header').length>0) {
					scrt -= $('#site-header').outerHeight();
				}
				if($('#wpadminbar').length>0) {
					scrt -= $('#wpadminbar').outerHeight();
				}
				
				$('html,body').scrollTop(scrt);

			}).finally(()=>{
				$this.prop('disabled', false);
			});
		});

		$(document).on('click', '.construction-push-to-top', function(e){
			let $this = $(this),
				$container = $this.closest('.constructions-masonry-section'),
				$msr = $container.find('.constructions-masonry'),
				id = $this.data('id'),
				args = $this.data('args');

			$this.prop('disabled', true);

			fetch(API.root+"/v1/constructions/push_to_top", {
				method: "POST",
				headers: {
					"Content-Type": "application/json",
					"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
				},
				body: JSON.stringify({
					id:id,
					args:args
				})
			})
			.then(response => {
				if (!response.ok) {
					throw new Error("Network response was not ok " + response.statusText);
				}
				return response.json(); // chuyển kết quả thành JSON
			})
			.then(data => {
				const $items = $(data.html).filter('.hentry');
				$msr.isotope('destroy');
				$msr.html($items);

				let viewsIds = [];
				$items.find(".views-wrap").each(function(index, el){
					viewsIds.push(parseInt($(el).data('id')));
				});

				load_views(viewsIds);

				$msr.imagesLoaded($items).always(() => {
					requestAnimationFrame(() => {
						$msr.isotope();
						$msr.isotope('layout');
					});
				});

				initLightbox();

				let $load_more = $container.find('.constructions-masonry-loadmore-wrap');

				if($load_more.length>0) {
					$load_more.find('.loaded-page').text(1);
					$load_more.find('.loaded-bar').css('width',(100/$load_more.find('.constructions-masonry-loadmore-button').data('pages'))+'%');
					$load_more.find('.constructions-masonry-loadmore-button').data('page',1);
				}
				
				let scrt = $container.offset().top;
				if($('#site-header').length>0) {
					scrt -= $('#site-header').outerHeight();
				}
				if($('#wpadminbar').length>0) {
					scrt -= $('#wpadminbar').outerHeight();
				}
				
				$('html,body').scrollTop(scrt);

			}).finally(()=>{
				$this.prop('disabled', false);
			});
		});

		// chọn mẫu modal
		$('#order-product').on('show.bs.modal', function (event) {
			let modal = $(this),
				button = $(event.relatedTarget),
				$modal_label = $('#order-product-label'),
				attachment = button.data('attachment'),
				code = button.data('code'),
				ctype = button.data('type'),
				id = button.data('id'),
				msrc = button.data('src-medium');

			switch(ctype) {
				case 'premium': 
					$modal_label.find('.title-normal').addClass('hide');
					$modal_label.find('.title-premium').removeClass('hide');
					modal.find('.product-order-popup-desc').addClass('hide');
					modal.find('.product-order-premium-popup-desc').removeClass('hide');
					break;
				default:
					$modal_label.find('.title-normal').removeClass('hide');
					$modal_label.find('.title-premium').addClass('hide');
					modal.find('.product-order-popup-desc').removeClass('hide');
					modal.find('.product-order-premium-popup-desc').addClass('hide');
					break;
			}
			
			$('#product_attachment').val(attachment);
			$('#product_code').val(code);
			$('#product_id').val(id);
			$('#ctype').val(ctype);
			
			$('#order-product-preview').html('<img src="'+msrc+'">');
		}).on('hidden.bs.modal', function (e) {
			
			$('#product_customer_phone').removeClass('is-invalid');
			$('#product_customer_phone').next('.invalid-feedback').html('');

			$('#product_attachment').val(0);
			$('#product_code').val('');
			$('#ctype').val('');

			$('#order-product-message').html('');
			$('#order-product-preview').html('');
		});

		// chọn mẫu submit
		let ajax_order = null;
		function submit_order_product(event, token='') {
			
			let submit_button = $('#order-product-submit'),
				attachment = parseInt($('#product_attachment').val()),
				code = $('#product_code').val(),
				id = parseInt($('#product_id').val()),
				ctype = $('#ctype').val(),
				phone = $('#product_customer_phone').val(),
				phone_number = '',
				$message = $('#order-product-message'),

				// Form chỉ còn SĐT: feedback nằm ngay sau ô SĐT (trước đây tìm trong .input-group không tồn tại nên lỗi không hiện)
				feedback_phone = $('#product_customer_phone').next('.invalid-feedback'),
				validate_phone = false;

			$message.html('');

			if(attachment<=0) {
				$('#product_customer_phone').addClass('is-invalid');
				feedback_phone.html('Lựa chọn không xác định!');
			} else {
				if(check_input_phone_number(phone)) {
					validate_phone = true
					$('#product_customer_phone').removeClass('is-invalid');
					feedback_phone.html('');
				} else {
					$('#product_customer_phone').addClass('is-invalid');
					feedback_phone.html('Số điện thoại không đúng!');
				}

				if(validate_phone){

					if(phone.startsWith('0')) {
						phone_number = "+84" + phone.slice(1, phone.length);
					} else if(phone.startsWith('+84')) {
						phone_number = phone;
					} else if(phone.startsWith('84')) {
						phone_number = "+"+phone;
					} else {
						phone_number = "+84" + phone;  
					}

					let event_name = '';
					switch(ctype) {
						case 'premium': 
							event_name = 'orderProductPremium';
							break;
						default:
							event_name = 'orderProduct';
							break;
					}

					if(ajax_order!=null) ajax_order.abort();

					ajax_order = $.ajax({
						url: theme.ajax_url,
						type: 'post',
						data: {
							action: 'order_product',
							attachment:attachment,
							code:code,
							id:id,
							phone:phone_number,
							ctype:ctype,
							url: window.btoa(window.location.href),
							token:token
						},
						dataType: 'json',
						beforeSend: function(xhr) {
							$message.html('<div class="pb-3 px-3 text-center">Đang gửi...</div>');
							//submit_button.text('Đang gửi..');
						},
						success: function(response) {
							//console.log(response);

							// Sự kiện cho Pixel/GTM: không còn trường name
							const eventOrder = new CustomEvent(event_name, {
								bubbles: true,
								detail: { attachment: attachment, code: response.data.code, id: response.data.id, phone:response.data.phone, fb_pxl_code:response.fb_pxl_code }
							});

							if(response.code==1) {
								//console.log(eventOrder);
								event.target.dispatchEvent(eventOrder);
							
								$message.html('<div class="pb-3 px-3 text-center text-success">'+response.msg+'</div>');
								
								//submit_button.text('Đã gửi');
								submit_button.closest('form').trigger('reset');

							} else {
								//submit_button.text('Bấm gửi đi');
								$message.html('<p class="text-danger">'+response.msg+'</p>');
							}
							
						},
						error: function() {
							//submit_button.text('Bấm gửi đi');
							$message.html('<p class="text-danger">Có lỗi khi gửi! Vui lòng tải lại trang rồi thử lại. Hoặc liên hệ với ban quản trị về sự cố này.</p>');
						},
						complete: function() {
							submit_button.prop('disabled', false);
						}
					});

				} else {
					submit_button.prop('disabled', false);
				}
			}
		}

		$('#order-product-submit').on('click', function(e){
			e.preventDefault();
			$(this).prop('disabled', true);
			$('#frm-order-product').submit();
		});

		$('#frm-order-product').on('submit', function(e){
			e.preventDefault();
			
			if(typeof grecaptcha != 'undefined') {
				grecaptcha.ready(function() {
					grecaptcha.execute(theme.sitekey, {action: 'orderProduct'}).then(function(token) {
						submit_order_product(e, token);
					}); // recaptcha execute
				}); // recaptcha ready
			} else {
				submit_order_product(e);
			}

			return false;
		}); // submit order

		// Sofa / Giường / Bàn ăn: form đặt mua trong modal #order-{type} (inc/class-footer.php),
		// gửi ajax order_{type} (inc/class-ajax.php). Trước đây 3 khối chép y hệt, chỉ khác tên loại.
		function hv_product_order_form(type) {
			let ajax_order = null;
			function submit_order(event, token='') {
				
				let submit_button = $(`#order-${type}-submit`),
					attachment = parseInt($(`#${type}_attachment`).val()),
					code = $(`#${type}_code`).val(),
					id = parseInt($(`#${type}_id`).val()),
					// Sửa lỗi: trước đây đọc nhầm #ctype của modal order-product nên loại premium/quote luôn bị gửi sai
					ctype = $(`#${type}_ctype`).val(),
					phone = $(`#${type}_customer_phone`).val(),
					phone_number = '',
					$message = $(`#order-${type}-message`),
					// Form chỉ còn SĐT: feedback nằm ngay sau ô SĐT
					feedback_phone = $(`#${type}_customer_phone`).next('.invalid-feedback'),
					validate_phone = false;

				$message.html('');

				if(attachment<=0) {
					$(`#${type}_customer_phone`).addClass('is-invalid');
					feedback_phone.html('Lựa chọn không xác định!');
				} else {
					if(check_input_phone_number(phone)) {
						validate_phone = true
						$(`#${type}_customer_phone`).removeClass('is-invalid');
						feedback_phone.html('');
					} else {
						$(`#${type}_customer_phone`).addClass('is-invalid');
						feedback_phone.html('Số điện thoại không đúng!');
					}

					if(validate_phone){

						if(phone.startsWith('0')) {
							phone_number = "+84" + phone.slice(1, phone.length);
						} else if(phone.startsWith('+84')) {
							phone_number = phone;
						} else if(phone.startsWith('84')) {
							phone_number = "+"+phone;
						} else {
							phone_number = "+84" + phone;  
						}

						let event_name = '';
						switch(ctype) {
							case 'premium': 
								event_name = 'orderFurniturePremium';
								break;
							case 'quote': 
								event_name = 'orderFurnitureQuote';
								break;
							default:
								event_name = 'orderFurniture';
								break;
						}

						if(ajax_order!=null) ajax_order.abort();

						ajax_order = $.ajax({
							url: theme.ajax_url,
							type: 'post',
							data: {
								action: `order_${type}`,
								attachment:attachment,
								code:code,
								id:id,
								phone:phone_number,
								ctype:ctype,
								url: window.btoa(window.location.href),
								token:token
							},
							dataType: 'json',
							beforeSend: function(xhr) {
								$message.html('<div class="pb-3 px-3 text-center">Đang gửi...</div>');
							},
							success: function(response) {

								// Sự kiện cho Pixel/GTM: không còn trường name
								const eventOrder = new CustomEvent(event_name, {
									bubbles: true,
									detail: { attachment: attachment, code: response.data.code, id: response.data.id, phone:response.data.phone, fb_pxl_code:response.fb_pxl_code }
								});

								// Không đổi chữ trên nút (trước đây đổi thành "Đã gửi"/"Đồng ý" làm mất nhãn "Gửi yêu cầu" và mất thẻ <span>)
								if(response.code==1) {
				
									event.target.dispatchEvent(eventOrder);
								
									$message.html('<div class="pb-3 px-3 text-center text-success">'+response.msg+'</div>');
									
									submit_button.closest('form').trigger('reset');

								} else {
									$message.html('<p class="text-danger">'+response.msg+'</p>');
								}
								
							},
							error: function() {
								$message.html('<p class="text-danger">Có lỗi khi gửi! Vui lòng tải lại trang rồi thử lại. Hoặc liên hệ với ban quản trị về sự cố này.</p>');
							},
							complete: function() {
								submit_button.prop('disabled', false);
							}
						});

					} else {
						submit_button.prop('disabled', false);
					}
				}
			}
			$(`#order-${type}-submit`).on('click', function(e){
				e.preventDefault();
				$(this).prop('disabled', true);
				$(`#frm-order-${type}`).submit();
			});

			$(`#frm-order-${type}`).on('submit', function(e){
				e.preventDefault();
				
				if(typeof grecaptcha != 'undefined') {
					grecaptcha.ready(function() {
						grecaptcha.execute(theme.sitekey, {action: 'orderFurniture'}).then(function(token) {
							submit_order(e, token);
						}); // recaptcha execute
					}); // recaptcha ready
				} else {
					submit_order(e);
				}

				return false;
			}); // submit order

			$(`#order-${type}`).on('show.bs.modal', function (event) {
				let modal = $(this),
					button = $(event.relatedTarget),
					$modal_label = $(`#order-${type}-label`),
					attachment = button.data('attachment'),
					code = button.data('code'),
					ctype = button.data('type'),
					id = button.data('id'),
					msrc = button.data('src-medium');

				switch(ctype) {
					case 'premium': 
						$modal_label.find('.title-normal').addClass('hide');
						$modal_label.find('.title-quote').addClass('hide');
						$modal_label.find('.title-premium').removeClass('hide');
						modal.find(`.${type}-order-popup-desc`).addClass('hide');
						modal.find(`.${type}-quote-popup-desc`).addClass('hide');
						modal.find(`.${type}-order-premium-popup-desc`).removeClass('hide');
						break;
					case 'quote': 
						$modal_label.find('.title-normal').addClass('hide');
						$modal_label.find('.title-premium').addClass('hide');
						$modal_label.find('.title-quote').removeClass('hide');
						modal.find(`.${type}-order-popup-desc`).addClass('hide');
						modal.find(`.${type}-order-premium-popup-desc`).addClass('hide');
						modal.find(`.${type}-quote-popup-desc`).removeClass('hide');
						break;
					default:
						$modal_label.find('.title-normal').removeClass('hide');
						$modal_label.find('.title-premium').addClass('hide');
						$modal_label.find('.title-quote').addClass('hide');
						modal.find(`.${type}-order-popup-desc`).removeClass('hide');
						modal.find(`.${type}-order-premium-popup-desc`).addClass('hide');
						modal.find(`.${type}-quote-popup-desc`).addClass('hide');
						break;
				}
				
				$(`#${type}_attachment`).val(attachment);
				$(`#${type}_code`).val(code);
				$(`#${type}_id`).val(id);
				$(`#${type}_ctype`).val(ctype);
				
				$(`#order-${type}-preview`).html('<img src="'+msrc+'">');
				
			}).on('hidden.bs.modal', function (e) {
				
				$(`#${type}_customer_phone`).removeClass('is-invalid');
				$(`#${type}_customer_phone`).next('.invalid-feedback').html('');

				$(`#${type}_attachment`).val(0);
				$(`#${type}_code`).val('');
				$(`#${type}_ctype`).val('');

				$(`#order-${type}-message`).html('');
				$(`#order-${type}-preview`).html('');
		
			});
		}
		hv_product_types.forEach(hv_product_order_form);

		$('#modal-video-player').on('show.bs.modal', function (event) {
			let $modal = $(this),
				$button = $(event.relatedTarget),
				video = $button.data('video'),
				url = $button.data('url');
			$('#video-player').html(video.content);
			if(url!='') {
				$('#video-link').html('<a href="'+url+'" class="btn btn-sm btn-danger popup">Xem chi tiết</a>');
			}
			if(video.type=='youtube') {
				let h,w;
				if($(window).width()>768) {
					h = $(window).innerHeight()-100;
					w = 16*h/9;
				} else {
					w = $(window).width() - 24;
					h = 9*w/16;
				}
				$('#video-player').addClass('ratio ratio-16x9').height(h).width(w);
			} else {
				$('#video-player').removeClass('ratio ratio-16x9').removeAttr('style');
			}
		}).on('shown.bs.modal', function (event) {
			$(this).css('display', 'flex');
			let $video = $(this).find('video');

			if($video.length>0) {
				$video.attr('src',$video.data('src'));
				$video.get(0).play();
			} else {
				// Tạo player để có nút play/pause riêng. API YouTube giờ nạp có điều kiện (Footer::youtube_api):
				// chưa có thì hvWhenYouTubeReady() nạp rồi mới tạo; modal đóng trước khi API sẵn sàng thì bỏ qua.
				const hvCreatePopupPlayer = () => {
					const hvFrame = document.getElementById('popup-product-video');
					if (!hvFrame || hvFrame.dataset.hvYt) { return; } // modal đã đóng, hoặc iframe này đã có player
					hvFrame.dataset.hvYt = '1';
					let player;
					player = new YT.Player('popup-product-video', {
						events: {
							onReady: () => {
								let plays = document.querySelectorAll('#popup-product-video-wrap .play');
								let pauses = document.querySelectorAll('#popup-product-video-wrap .pause');

								plays.forEach(function(play) {
									play.addEventListener("click", function() {
										player.playVideo();
									});
								});
								pauses.forEach(function(pause) {
									pause.addEventListener("click", function() {
										player.pauseVideo();
									});
								});

							},
							onStateChange: (event) => {
								//let settings = JSON.parse(event.target.g.dataset.settings);
								if(event.data == YT.PlayerState.ENDED) {
									//event.target.mute();
									event.target.playVideo();
								}
								if(event.data == YT.PlayerState.PAUSED || event.data == YT.PlayerState.UNSTARTED || event.data == YT.PlayerState.CUED) {
									event.target.g.closest('#popup-product-video-wrap').classList.add('paused');
									event.target.g.closest('#popup-product-video-wrap').classList.remove('playing');
									event.target.g.closest('#popup-product-video-wrap').classList.remove('buffering');
									event.target.g.closest('#popup-product-video-wrap').classList.remove('ended');
								} else if(event.data == YT.PlayerState.PLAYING) {
									event.target.g.closest('#popup-product-video-wrap').classList.remove('paused');
									event.target.g.closest('#popup-product-video-wrap').classList.add('playing');
									event.target.g.closest('#popup-product-video-wrap').classList.remove('buffering');
									event.target.g.closest('#popup-product-video-wrap').classList.remove('ended');
								} else if(event.data == YT.PlayerState.BUFFERING) {
									event.target.g.closest('#popup-product-video-wrap').classList.remove('paused');
									event.target.g.closest('#popup-product-video-wrap').classList.remove('playing');
									event.target.g.closest('#popup-product-video-wrap').classList.add('buffering');
									event.target.g.closest('#popup-product-video-wrap').classList.remove('ended');
								} else if(event.data == YT.PlayerState.ENDED) {
									event.target.g.closest('#popup-product-video-wrap').classList.remove('paused');
									event.target.g.closest('#popup-product-video-wrap').classList.remove('playing');
									event.target.g.closest('#popup-product-video-wrap').classList.remove('buffering');
									event.target.g.closest('#popup-product-video-wrap').classList.add('ended');
								}
							}
						}
					});
				};
				if (window.YT && YT.Player) {
					hvCreatePopupPlayer();
				} else if (typeof window.hvWhenYouTubeReady === 'function') {
					window.hvWhenYouTubeReady(hvCreatePopupPlayer);
				}
			}
		}).on('hidden.bs.modal', function (e) {
			$('#video-player').html('<div class="ratio ratio-16x9"></div>');
		});
	
		$('#menu-sidebar li > a.toggle-sub-menu').on('click', function(e){
			e.preventDefault();
			const $this = $(this);
			const $li = $this.closest('li');
			const $ulsub = $this.next('ul.sub-menu');
			const isOpen = $ulsub.hasClass('open');

			$li.siblings().find('ul.sub-menu').removeClass('open').height(0);
			
			if (!isOpen) {
				// --- NẾU ĐANG ĐÓNG THÌ MỞ RA ---
				$ulsub.addClass('open');

				// Cài đặt chiều cao từ 0 -> chiều cao thực tế
				$ulsub.height($ulsub.prop('scrollHeight'));
			} else {
				// --- NẾU ĐANG MỞ THÌ ĐÓNG LẠI ---
				$ulsub.removeClass('open');

				// Trả chiều cao về 0
				$ulsub.height(0);
			}
		});

	});// jQuery
}); // DOMContentLoaded