window.addEventListener('DOMContentLoaded', function(){
	// Lấy tất cả các nút có class btn-open-modal
    const modalButtons = document.querySelectorAll('.btn-open-modal');
    
    // Khởi tạo Modal của Bootstrap
    const modalElement = document.getElementById('testimonial-modal');
    if (!modalElement) return; // Nếu không tìm thấy modal thì dừng
    
    const bsModal = new bootstrap.Modal(modalElement);

    modalButtons.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            
            // 1. (Tùy chọn) Lấy dữ liệu từ nút bấm để nạp vào Modal
            const title = this.getAttribute('data-title');
            const content = this.getAttribute('data-content');
            
            // Ví dụ: nạp title vào modal (bạn tự chỉnh ID cho phù hợp với HTML modal của bạn)
            document.getElementById('testimonial-modal-label').innerHTML = title;
            document.getElementById('testimonial-modal-body').innerHTML = content;

            // 2. Mở Modal
            bsModal.show();
        });
    });
    
	jQuery(function($){
		new Swiper('.testimonial-carousel', {
			//slidesPerView: 'auto',
			slidesPerView: 1,
			spaceBetween: 20,
			loop: true,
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
				nextEl: ".testimonial-nav>.button-next",
				prevEl: ".testimonial-nav>.button-prev",
			},
		});

		$('.testimonial-viewmore').on('click', function(e){
			let $this = $(this),
				$wrap = $this.closest('.testimonial-card');
			$wrap.find('.testimonial-card-body').toggleClass('open');
		});

		$('#testimonial-modal').on('show.bs.modal', function(event){
			let $button = $(event.relatedTarget),
				$modal = $(this);
			$modal.find('#testimonial-modal-label').html($button.data('title'));
			$modal.find('.modal-body').html($button.data('content'));

		}).on('hidden.bs.modal', function(event){
			let $modal = $(this);
			$modal.find('#testimonial-modal-label').html('');
			$modal.find('.modal-body').html('');

		});

		$('.testimonial-play-audio').click(function(){
			let $btn = $(this);
			let audio = $btn.siblings('audio')[0];
			let $pause = $btn.siblings('.testimonial-pause-audio');

			$('audio').not(audio).each(function(){
				this.pause();
				this.currentTime = 0;
				let $play = $(this).siblings('.testimonial-play-audio');
				let $pause = $(this).siblings('.testimonial-pause-audio');
				$pause.addClass('d-none');
				$play.removeClass('d-none');
			});

			audio.play();

			$btn.addClass('d-none');
			$pause.removeClass('d-none');
		});

		$('.testimonial-pause-audio').click(function(){
			let $btn = $(this);
			let audio = $btn.siblings('audio')[0];
			let $play = $btn.siblings('.testimonial-play-audio');

			$('audio').each(function(){
				this.pause();
				this.currentTime = 0;
			});

			audio.pause();

			$btn.addClass('d-none');
			$play.removeClass('d-none');
			
		});

		$('audio').on('ended', function(){
			$(this).siblings('.testimonial-play-audio').removeClass('d-none');
			$(this).siblings('.testimonial-pause-audio').addClass('d-none');
		});
	});
});