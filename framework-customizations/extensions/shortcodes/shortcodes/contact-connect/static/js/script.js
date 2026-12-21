window.addEventListener('DOMContentLoaded', function(){
	jQuery(function($){
		new Swiper(".office-imgs", {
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

		function send_contact(e, token='') {
			let $form = $(e.currentTarget),
				$res = $form.find('.contact-connect-form-response'),
				$btn_submit = $form.find('[type=submit]');
			
			$res.html('');
			$btn_submit.prop('disable', true);

			fetch(theme.home_url+'/wp-json/theme-api/v1/contact-connect/send', {
				method: "POST",
				headers: { "Content-Type": "application/x-www-form-urlencoded" },
				body: $form.serialize()+'&token='+token
			})
			.then(response => {
				if (!response.ok) {
					alert("Network response was not ok " + response.statusText);
				}
				return response.json(); // chuyển kết quả thành JSON
			})
			.then(response => {
				if(response.sent) {
					$res.addClass('text-danger');
				} else {
					$res.addClass('text-warning');
				}
				$res.html(response.msg);
			})
			.catch(error => {
				
			})
			.finally(() =>{
				$btn_submit.prop('disable', false);
			});
		}

		$('.contact-connect-form').on('submit', function(e){
			e.preventDefault();
			if(typeof grecaptcha != 'undefined') {
				grecaptcha.ready(function() {
					grecaptcha.execute(theme.sitekey, {action: 'contactConnectSend'}).then(function(token) {
						send_contact(e, token);
					}); // recaptcha execute
				}); // recaptcha ready
			} else {
				send_contact(e);
			}

			return false;
		});
	});
});