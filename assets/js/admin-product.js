/**
 * Admin Sofa / Giường / Bàn ăn (nạp bởi inc/admin/class-admin-products.php).
 * Thay cho admin-furniture.js: 7 handler sửa nhanh chép y hệt -> 1 handler theo data-field.
 */
window.addEventListener('DOMContentLoaded', function(){
	jQuery(function($){

		const type = (typeof hvAdminProduct !== 'undefined' && hvAdminProduct.type) ? hvAdminProduct.type : 'furniture';

		// Ô tìm nhanh trong hộp chọn Phân loại ({type}_cat) ở màn hình sửa bài
		const checklist = '#'+type+'_catchecklist';
		$('<input id="find-'+type+'_catchecklist" type="text" placeholder="Tìm..." style="width:100%">').insertBefore($('#'+type+'_cat-tabs'));
		$(document).on('keyup', '#find-'+type+'_catchecklist', function(){
			const s = $(this).val().toLowerCase();
			$(checklist+' li').filter(function() {
				$(this).toggle($(this).text().toLowerCase().indexOf(s) > -1);
			});
		});

		// Sửa nhanh ở danh sách bài: <input|select class="hv-quick-edit" data-field data-postid data-nonce data-backup>
		$(document).on('change', '.hv-quick-edit', function(e){
			e.preventDefault();
			const $field = $(this);

			$field.prop('disabled', true);

			$.ajax({
				url: ajaxurl,
				type: 'POST',
				dataType: 'json',
				data: {
					action: 'admin_product_quick_edit',
					nonce: $field.data('nonce'),
					post_id: $field.data('postid'),
					field: $field.data('field'),
					value: $field.val()
				},
				success: function(response){
					if(response.success){
						// Hiện lại giá trị đã làm sạch phía server và cập nhật bản sao lưu
						$field.val(response.data.value);
						$field.data('backup', response.data.value);
					} else {
						$field.val($field.data('backup'));
						alert('Lỗi: ' + response.data);
					}
				},
				error: function(){
					$field.val($field.data('backup'));
					alert('Lỗi khi gửi AJAX.');
				},
				complete: function() {
					$field.prop('disabled', false);
				}
			});
		});
	});
});
