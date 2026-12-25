<?php
/**
 * Khối Nút đặt lịch hẹn: mở popup đặt lịch (form.js). Đã tắt đặt lịch ở Cài đặt theme thì không hiện.
 *
 * @var array{label?: string, centered?: bool} $args
 */

declare(strict_types=1);

use Nha88\Core\Settings;

defined( 'ABSPATH' ) || exit;

if ( ! Settings::has_booking() ) {
	return;
}
?>
<p<?php echo empty( $args['centered'] ) ? '' : ' class="b-center"'; ?>>
	<button class="btn" type="button" data-open-form="dat-lich"><?php echo esc_html( ( $args['label'] ?? '' ) ?: Settings::text( 'support_booking_label' ) ); ?></button>
</p>
