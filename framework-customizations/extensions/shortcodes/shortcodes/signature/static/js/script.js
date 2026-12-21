window.addEventListener('DOMContentLoaded', function(){
	jQuery(function($){

		const captionSwiper = new Swiper('.signature-captions', {
			slidesPerView: "auto",
			loop: true,
			spaceBetween: 16,
			breakpoints: {
				// 0: {
				// 	spaceBetween: 16,
				// },
				768: {
					spaceBetween: 24,
				},
				1200: {
					spaceBetween: 32,
					autoplay: {
						delay: 3000,
					},
				}
			},
		});

		const pslideSlider = new Swiper('.signature-images', {
			slidesPerView: "auto",
			loop: true,
			//autoplay: false,
			autoplay: {
				delay: 2500,
				disableOnInteraction: false
			},
			thumbs: {
				swiper: captionSwiper,
			},
			// breakpoints: {
			// 	0: {
			// 		autoplay: {
			// 			delay: 2500,
			// 			disableOnInteraction: false
			// 		},
			// 	},
			// 	768: {
			// 		autoplay: {
			// 			delay: 2500,
			// 			disableOnInteraction: false
			// 		},
			// 	}
			// },
			on: {
				touchStart() {
					this.autoplay.stop();
				},
				touchEnd() {
					this.autoplay.start();
				},
				sliderFirstMove() {
					this.autoplay.stop();
				},
				touchReleaseOnEdges() {
					this.autoplay.start();
				},
			}
		});

		pslideSlider.on('slideChange', function () {
			const realIndex = pslideSlider.realIndex;
			captionSwiper.slideToLoop(realIndex, 600, false);
		});

	});
});