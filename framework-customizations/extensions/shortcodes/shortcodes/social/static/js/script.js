window.addEventListener('DOMContentLoaded', function(){
	jQuery(function($){
		const $msr = $('.social-masonry');
		$msr.each(function(){
			const $grid = $(this);
			$grid.isotope();
			$grid.imagesLoaded(() => {
				$grid.isotope('layout');
			});
		});
	});
});