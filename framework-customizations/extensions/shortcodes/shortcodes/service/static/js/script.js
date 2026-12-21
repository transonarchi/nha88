window.addEventListener('DOMContentLoaded', function(){
	jQuery(function($){
		new Swiper(".service-imgs.swiper", {
			navigation: {
				nextEl: ".swiper-button-next",
				prevEl: ".swiper-button-prev",
			},
			autoplay: {
				delay: 5000,
			},
			effect: 'fade',
			loop: true
		});

		new Swiper('.service-slideshow .swiper', {
			slidesPerView: 1,
			spaceBetween: 20,
			loop: true,
			autoplay: {
				delay: 5000,
			},
			breakpoints: {
				576: {
					slidesPerView: 2
				},
				993: {
					slidesPerView: 3
				}
			},
			navigation: {
				nextEl: ".service-slideshow-nav>.button-next",
				prevEl: ".service-slideshow-nav>.button-prev",
			},
		});

		/*
		$('#service-video-modal').on('show.bs.modal', function(event){
			let $button = $(event.relatedTarget),
				$modal = $(this);
			$modal.find('#service-video-modal-label').html($button.data('title'));
			$modal.find('.modal-body').html($button.data('video'));

		}).on('hidden.bs.modal', function(event){
			let $modal = $(this);
			$modal.find('#service-video-modal-label').html('');
			$modal.find('.modal-body').html('');

		});
		*/

		$('.service-desc-more').on('click', function(e){
			$(this).closest('.desc-more').removeClass('clamped');
		});

	});
});