window.addEventListener('DOMContentLoaded', function(){
	jQuery(function($){
		new Swiper('.awards-carousel', {
			slidesPerView: 1,
			spaceBetween: 20,
			loop: false,
			breakpoints: {
				576: {
					slidesPerView: 2
				},
				// 768: {
				// 	slidesPerView: 2
				// },
				993: {
					slidesPerView: 3
				},
				1200: {
					slidesPerView: 4
				},
				1400: {
					slidesPerView: 5
				}
			},
			navigation: {
				nextEl: ".awards-nav>.button-next",
				prevEl: ".awards-nav>.button-prev",
			},
		});
	});
});