window.addEventListener('DOMContentLoaded', function(){
	jQuery(function($){
		$('.fw-shortcode-post-image-slide .owl-carousel').each(function(index, el){
			let $owl = $(this), options = $owl.data('options');
			$owl.owlCarousel({
				items:1,
				lazyLoad:true,
				loop:true,
				autoHeight:true,
				margin:0,
				nav: options['navs'],
				dots: options['dots'],
				navText: ['<span class="dashicons dashicons-arrow-left-alt2"></span>','<span class="dashicons dashicons-arrow-right-alt2"></span>'],
				autoplayHoverPause: true,
				autoplay: options['autoplay'],
				autoplayTimeout: options['autoplayTimeout']
			});
		});
	});
});
