<?php
/**
 * Popup đăng ký thi công. Mở từ nút [data-open-form], gửi bằng JS tới REST nha88/v1/leads (form.js).
 */

declare(strict_types=1);

use Nha88\Core\Settings;

defined( 'ABSPATH' ) || exit;
?>
<dialog class="popup" id="dang-ky" data-form-popup aria-labelledby="dang-ky-title">
	<button class="popup-close" type="button" aria-label="Đóng">×</button>
	<form novalidate>
		<h2 id="dang-ky-title">Đăng ký thi công</h2>
		<p class="context" hidden></p>
		<label for="f-name">Họ tên</label>
		<input class="input" id="f-name" name="name" autocomplete="name" maxlength="100">
		<label for="f-phone">Số điện thoại *</label>
		<input class="input" id="f-phone" name="phone" type="tel" autocomplete="tel" maxlength="20" required aria-describedby="f-error">
		<p class="error" id="f-error" role="alert"></p>
		<label for="f-note">Nội dung cần tư vấn</label>
		<textarea class="input" id="f-note" name="note" rows="3" maxlength="2000"></textarea>
		<input type="hidden" name="design_id">
		<input type="hidden" name="style_id">
		<input type="hidden" name="context">
		<div class="hp-field" aria-hidden="true">
			<label for="f-website">Website</label>
			<input id="f-website" name="website" tabindex="-1" autocomplete="off">
		</div>
		<button class="btn" type="submit">Gửi đăng ký</button>
		<p class="sending" role="status"></p>
	</form>
	<p class="done" role="status" hidden><?php echo esc_html( Settings::text( 'form_success' ) ); ?></p>
</dialog>
