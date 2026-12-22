<?php
/**
 * Nút hỗ trợ nổi góc dưới phải, bấm mở bảng nút Zalo, gọi điện, đặt lịch hẹn (support.js).
 * Nhãn và số nhập ở Cài đặt theme > Nút hỗ trợ; nhãn trống thì ẩn nút đó.
 */

declare(strict_types=1);

use Nha88\Core\Settings;

defined( 'ABSPATH' ) || exit;

$nha88_label = Settings::text( 'support_label' );
$nha88_phone = Settings::text( 'support_phone' ) ?: Settings::text( 'hotline' );
$nha88_zalo  = Settings::zalo_url( Settings::text( 'support_zalo' ) );

$nha88_has_zalo = '' !== Settings::text( 'support_zalo_label' ) && '' !== $nha88_zalo;
$nha88_has_call = '' !== Settings::text( 'support_call_label' ) && '' !== $nha88_phone;

if ( ! $nha88_has_zalo && ! $nha88_has_call && ! Settings::has_booking() ) {
	return;
}
?>
<div class="support">
	<div class="support-menu" id="ho-tro" hidden>
		<?php if ( $nha88_has_zalo ) : ?>
			<a class="support-item" href="<?php echo esc_url( $nha88_zalo ); ?>" target="_blank" rel="noopener">
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4c5 0 9 3.2 9 7.3s-4 7.3-9 7.3c-1.1 0-2.2-.2-3.2-.5L4.5 20l1-3.5C3.9 15.2 3 13.4 3 11.3 3 7.2 7 4 12 4z"/><path d="M9.5 9h5l-5 5h5"/></svg>
				<span><?php echo esc_html( Settings::text( 'support_zalo_label' ) ); ?><small><?php echo esc_html( Settings::text( 'support_zalo' ) ?: Settings::text( 'zalo' ) ?: Settings::text( 'hotline' ) ); ?></small></span>
			</a>
		<?php endif; ?>
		<?php if ( $nha88_has_call ) : ?>
			<a class="support-item" href="<?php echo esc_url( Settings::phone_href( $nha88_phone ) ); ?>">
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3.5h3.5l1.8 4.5-2.2 1.6a12 12 0 0 0 6.3 6.3l1.6-2.2 4.5 1.8V19a2 2 0 0 1-2.2 2A17 17 0 0 1 3 5.7 2 2 0 0 1 5 3.5z"/></svg>
				<span><?php echo esc_html( Settings::text( 'support_call_label' ) ); ?><small><?php echo esc_html( $nha88_phone ); ?></small></span>
			</a>
		<?php endif; ?>
		<?php if ( Settings::has_booking() ) : ?>
			<button class="support-item" type="button" data-open-form="dat-lich">
				<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4M9 15l2 2 4-4"/></svg>
				<span><?php echo esc_html( Settings::text( 'support_booking_label' ) ); ?></span>
			</button>
		<?php endif; ?>
	</div>
	<button class="support-toggle<?php echo '' === $nha88_label ? ' icon-only' : ''; ?>" type="button" aria-expanded="false" aria-controls="ho-tro">
		<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="13.5" width="4" height="6" rx="1.5"/><rect x="17" y="13.5" width="4" height="6" rx="1.5"/><path d="M19 19.5c0 1.5-2 2-5 2"/></svg>
		<span<?php echo '' === $nha88_label ? ' class="sr-only"' : ''; ?>><?php echo esc_html( $nha88_label ?: 'Hỗ trợ' ); ?></span>
	</button>
</div>
