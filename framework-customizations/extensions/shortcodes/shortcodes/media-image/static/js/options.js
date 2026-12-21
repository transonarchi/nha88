(function($) {
    fwEvents.on('fw:options:init', function(data) {
		var $popup = data.$elements; // popup element
		if ($popup.find('#effect-preview').length > 0) {
			// Khi bấm nút preview
			$popup.on('click', '.effect-preview-btn', function(e){
				
				var effect = $popup.find('#fw-edit-options-modal-effect').val();
				var $text = $popup.find('.effect-preview-text');

				// reset animation
				$text.removeClass().addClass('effect-preview-text animate__animated ' + effect);

				// làm lại animation (tránh stuck)
				setTimeout(function(){
					$text.removeClass(effect);
				}, 1500);
			});
		}
    });
})(jQuery);