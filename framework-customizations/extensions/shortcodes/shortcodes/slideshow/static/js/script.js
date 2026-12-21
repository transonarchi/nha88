window.addEventListener('DOMContentLoaded', function(){
	jQuery(function($){
		$('.fw-shortcode-slideshow .swiper').each(function(index, el){
			let settings = JSON.parse(el.dataset.settings);
			//console.log(settings);
			const swiper_carousel = new Swiper(el, settings);
		});
	});
});