<?php
/**
 * Popup đặt lịch hẹn: khách chỉ nhập số điện thoại. Mở từ nút hỗ trợ, gửi bằng form.js.
 * Ở trang dự án gửi kèm ID dự án để biết khách đang xem tòa nào.
 */

declare(strict_types=1);

use Nha88\Content\PostType\Project;
use Nha88\Core\Settings;
use Nha88\Lead\LeadRequest;

defined( 'ABSPATH' ) || exit;

$nha88_text = Settings::text( 'booking_text' );
?>
<dialog class="popup" id="dat-lich" data-form-popup aria-labelledby="dat-lich-title">
	<button class="popup-close" type="button" aria-label="Đóng">×</button>
	<form novalidate>
		<h2 id="dat-lich-title"><?php echo esc_html( Settings::text( 'booking_title' ) ?: Settings::text( 'support_booking_label' ) ); ?></h2>
		<?php if ( '' !== $nha88_text ) : ?>
			<p class="popup-text"><?php echo esc_html( $nha88_text ); ?></p>
		<?php endif; ?>
		<label for="b-phone"><?php echo esc_html( Settings::text( 'booking_phone_label' ) ?: 'Số điện thoại' ); ?></label>
		<input class="input" id="b-phone" name="phone" type="tel" autocomplete="tel" maxlength="20" required aria-describedby="b-error">
		<p class="error" id="b-error" role="alert"></p>
		<input type="hidden" name="type" value="<?php echo esc_attr( LeadRequest::TYPE_BOOKING ); ?>">
		<?php if ( is_singular( Project::TYPE ) ) : ?>
			<input type="hidden" name="project_id" value="<?php echo esc_attr( (string) get_queried_object_id() ); ?>">
		<?php endif; ?>
		<div class="hp-field" aria-hidden="true">
			<label for="b-website">Website</label>
			<input id="b-website" name="website" tabindex="-1" autocomplete="off">
		</div>
		<button class="btn" type="submit"><?php echo esc_html( Settings::text( 'booking_submit' ) ?: 'Gửi' ); ?></button>
		<p class="sending" role="status"></p>
	</form>
	<p class="done" role="status" hidden><?php echo esc_html( Settings::text( 'booking_success' ) ?: Settings::text( 'form_success' ) ); ?></p>
</dialog>
