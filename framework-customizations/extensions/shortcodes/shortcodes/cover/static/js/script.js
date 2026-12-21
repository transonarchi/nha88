window.addEventListener('DOMContentLoaded', function(){
	jQuery(function($){

		new Swiper('.cover-slideshow .swiper', {
			slidesPerView: 1,
			spaceBetween: 20,
			loop: true,
			breakpoints: {
				576: {
					slidesPerView: 2
				},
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
				nextEl: ".cover-slideshow-nav>.button-next",
				prevEl: ".cover-slideshow-nav>.button-prev",
			},
		});
		
	});
});