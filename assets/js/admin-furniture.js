window.addEventListener('DOMContentLoaded', function(){
	jQuery(function($){

		$('<input id="find-furniture_catchecklist" type="text" placeholder="Tìm..." style="width:100%">').insertBefore($('#furniture_cat-tabs'));
		$(document).on('keyup', '#find-furniture_catchecklist', function(){
			let that = $(this),
				s = that.val().toLowerCase();
			$('#furniture_catchecklist li').filter(function() {
				$(this).toggle($(this).text().toLowerCase().indexOf(s) > -1);
			});
		});

		$('.quick-edit-field.fb_publish_date').on('change', function(e){
			let _this = $(this), id = _this.data('id'), nonce = _this.data('nonce'), fb_publish_date = _this.val();
			$.ajax({
				url: ajaxurl,
				type: 'post',
				dataType: 'json',
				data: {id: id, nonce: nonce, action:'admin_change_furniture_fb_publish_date', fb_publish_date: fb_publish_date},
				beforeSend: function() {
					_this.prop('disabled', true);
				},
				success: function(response) {
					_this.val(response);
				},
				error: function(){
					_this.val(_this.data('backup'));
				},
				complete: function() {
					_this.prop('disabled', false);
				}
			});
		});

		$(document).on('change', '.design_file_original_url', function(e){
			e.preventDefault();
			var $input = $(this);
			var postId = $input.data('postid');
			var design_file_original_url = $input.val();

			$input.prop('disabled', true);

			$.ajax({
				url: ajaxurl,
				type: 'POST',
				data: {
					action: 'change_furniture_design_file_original_url',
					nonce: $input.data('nonce'),
					post_id: postId,
					design_file_original_url: design_file_original_url
				},
				success: function(response){
					if(!response.success){
					alert('Lỗi: ' + response.data);
					}
				},
				error: function(){
					$input.val($input.data('backup'));
					alert('Lỗi khi gửi AJAX.');
				},
				complete: function() {
					$input.prop('disabled', false);
				}
			});
		});

		$(document).on('change', '.apply_menu', function(e){
			e.preventDefault();
			var $select = $(this);
			var postId = $select.data('postid');
			var menu = $select.val();

			$select.prop('disabled', true);

			$.ajax({
				url: ajaxurl,
				type: 'POST',
				data: {
					action: 'change_furniture_apply_menu',
					nonce: $select.data('nonce'),
					post_id: postId,
					menu: menu
				},
				success: function(response){
					if(!response.success){
						alert('Lỗi: ' + response.data);
					}
				},
				error: function(){
					$select.val($select.data('backup'));
					alert('Lỗi khi gửi AJAX.');
				},
				complete: function() {
					$select.prop('disabled', false);
				}
			});
		});

		$(document).on('change', '.apply_menu_2', function(e){
			e.preventDefault();
			var $select = $(this);
			var postId = $select.data('postid');
			var menu = $select.val();

			$select.prop('disabled', true);

			$.ajax({
				url: ajaxurl,
				type: 'POST',
				data: {
					action: 'change_furniture_apply_menu_2',
					nonce: $select.data('nonce'),
					post_id: postId,
					menu: menu
				},
				success: function(response){
					if(!response.success){
						alert('Lỗi: ' + response.data);
					}
				},
				error: function(){
					$select.val($select.data('backup'));
					alert('Lỗi khi gửi AJAX.');
				},
				complete: function() {
					$select.prop('disabled', false);
				}
			});
		});

		$(document).on('change', '.change_price', function(e){
			e.preventDefault();
			var $input = $(this);
			var postId = $input.data('postid');
			var price = $input.val();

			$input.prop('disabled', true);

			$.ajax({
				url: ajaxurl,
				type: 'POST',
				data: {
					action: 'change_furniture_price',
					nonce: $input.data('nonce'),
					post_id: postId,
					price: price
				},
				success: function(response){
					if(!response.success){
						alert('Lỗi: ' + response.data);
					}
				},
				error: function(){
					$input.val($input.data('backup'));
					alert('Lỗi khi gửi AJAX.');
				},
				complete: function() {
					$input.prop('disabled', false);
				}
			});
		});

		$(document).on('change', '.change_breadth', function(e){
			e.preventDefault();
			var $input = $(this);
			var postId = $input.data('postid');
			var breadth = $input.val();

			$input.prop('disabled', true);

			$.ajax({
				url: ajaxurl,
				type: 'POST',
				data: {
					action: 'change_furniture_breadth',
					nonce: $input.data('nonce'),
					post_id: postId,
					breadth: breadth
				},
				success: function(response){
					if(!response.success){
						alert('Lỗi: ' + response.data);
					}
				},
				error: function(){
					$input.val($input.data('backup'));
					alert('Lỗi khi gửi AJAX.');
				},
				complete: function() {
					$input.prop('disabled', false);
				}
			});
		});

		$(document).on('change', '.change_length', function(e){
			e.preventDefault();
			var $input = $(this);
			var postId = $input.data('postid');
			var length = $input.val();

			$input.prop('disabled', true);

			$.ajax({
				url: ajaxurl,
				type: 'POST',
				data: {
					action: 'change_furniture_length',
					nonce: $input.data('nonce'),
					post_id: postId,
					length: length
				},
				success: function(response){
					if(!response.success){
						alert('Lỗi: ' + response.data);
					}
				},
				error: function(){
					$input.val($input.data('backup'));
					alert('Lỗi khi gửi AJAX.');
				},
				complete: function() {
					$input.prop('disabled', false);
				}
			});
		});
	});
});