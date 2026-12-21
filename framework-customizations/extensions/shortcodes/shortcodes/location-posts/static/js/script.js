window.addEventListener('DOMContentLoaded', function(){
	jQuery(function($){
		$(document).on('click', '.fw-location-posts-carousel .nav-link', function(e) {
			let $nav_link = $(this),
				$nav_tabs_wrap = $nav_link.closest('.nav-tabs-wrap'),
				left = $nav_link.offset().left-$nav_tabs_wrap.offset().left+$nav_link.outerWidth()/2;

			$nav_tabs_wrap.find('.arrow').css('left', left+'px');
		});

		$('.fw-location-posts-carousel .nav-tabs-wrap').each(function(){
			let $nav_tabs_wrap = $(this),
				$nav_link = $nav_tabs_wrap.find('.nav-link.active'),
				left = $nav_link.offset().left-$nav_tabs_wrap.offset().left+$nav_link.outerWidth()/2;
				
			$nav_tabs_wrap.find('.arrow').css('left', left+'px').addClass('show');
		});

	});
});