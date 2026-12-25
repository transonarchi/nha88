<?php
/**
 * Thông tin liên hệ ở Cài đặt theme; chưa soạn thì tự hiện email, số điện thoại. Dùng ở chân trang và khối Liên hệ.
 */

declare(strict_types=1);

use Nha88\Core\Settings;

defined( 'ABSPATH' ) || exit;

echo Settings::html( 'contact_info' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- đã qua wp_kses_post

if ( '' !== Settings::text( 'contact_info' ) ) {
	return;
}

$nha88_email   = Settings::text( 'email' );
$nha88_hotline = Settings::text( 'hotline' );
?>
<?php if ( '' !== $nha88_email ) : ?>
	<p>Email: <a href="<?php echo esc_attr( 'mailto:' . antispambot( $nha88_email ) ); ?>"><?php echo esc_html( antispambot( $nha88_email ) ); ?></a></p>
<?php endif; ?>
<?php if ( '' !== $nha88_hotline ) : ?>
	<p>SĐT: <a href="<?php echo esc_url( Settings::phone_href() ); ?>"><?php echo esc_html( $nha88_hotline ); ?></a></p>
<?php endif; ?>
