window.addEventListener('DOMContentLoaded', function(){
	jQuery(function($){

		const patt_phone = /^0[1-9]\d{8}$/;

		function send_apply(e, token='') {
			let $form = $(e.currentTarget),
				$res = $form.find('.apply-form-response'),
				$btn_submit = $form.find('[type=submit]');

			$res.html('Đang gửi...');
			$btn_submit.prop('disabled', true);

			fetch(theme.home_url+'/wp-json/theme-api/v1/apply/send', {
				method: "POST",
				headers: { "Content-Type": "application/x-www-form-urlencoded" },
				body: $form.serialize()+'&token='+encodeURIComponent(token)+'&url='+encodeURIComponent(window.btoa(window.location.href)),
			})
			.then(response => {
				if (!response.ok) {
					throw new Error(response.statusText);
				}
				return response.json();
			})
			.then(data => {
				$res.html(data.msg);
				if(data.code==1) {
					$form[0].reset();
				}
			})
			.catch(error => {
				$res.html('Có lỗi khi gửi! Vui lòng tải lại trang rồi thử lại.');
			})
			.finally(() => {
				$btn_submit.prop('disabled', false);
			});
		}

		$('.apply-form').on('submit', function(e){
			e.preventDefault();

			let $form = $(this),
				name = $.trim($form.find('[name="apply-name"]').val()),
				phone = $.trim($form.find('[name="apply-phone"]').val()).replace(/[\s.\-]/g, '').replace(/^\+?84/, '0');

			if(name=='' || !patt_phone.test(phone)) {
				$form.find('.apply-form-response').html('Bạn cần điền đầy đủ họ tên và số điện thoại hợp lệ!');
				return false;
			}

			if(typeof grecaptcha != 'undefined') {
				grecaptcha.ready(function() {
					grecaptcha.execute(theme.sitekey, {action: 'applySend'}).then(function(token) {
						send_apply(e, token);
					});
				});
			} else {
				send_apply(e);
			}

			return false;
		});
	});
});
