<?php
declare(strict_types=1);

use Nha88\Core\Settings;
use Nha88\Frontend\Icons;

defined( 'ABSPATH' ) || exit;

$nha88_rows = [];
if ( '' !== Settings::text( 'hotline' ) ) {
	$nha88_rows[] = [ 'phone', 'Hotline', '<a href="' . esc_url( Settings::phone_href() ) . '"><b>' . esc_html( Settings::text( 'hotline' ) ) . '</b></a>' ];
}
if ( '' !== Settings::zalo_url() ) {
	$nha88_rows[] = [ 'chat', 'Zalo', '<a href="' . esc_url( Settings::zalo_url() ) . '" target="_blank" rel="noopener"><b>' . esc_html( Settings::text( 'zalo' ) ?: Settings::text( 'hotline' ) ) . '</b></a>' ];
}
if ( '' !== Settings::text( 'email' ) ) {
	$nha88_rows[] = [ 'mail', 'Email', '<a href="mailto:' . esc_attr( antispambot( Settings::text( 'email' ) ) ) . '">' . esc_html( antispambot( Settings::text( 'email' ) ) ) . '</a>' ];
}
if ( '' !== Settings::text( 'address' ) ) {
	$nha88_rows[] = [ 'pin', 'Văn phòng', esc_html( Settings::text( 'address' ) ) ];
}

if ( ! $nha88_rows ) {
	return;
}
?>
<div class="panel" id="lien-he" style="margin-top:24px">
	<h2>Liên hệ</h2>
	<ul class="contact-list">
		<?php foreach ( $nha88_rows as [ $nha88_icon, $nha88_label, $nha88_html ] ) : ?>
			<li><span class="ico"><?php Icons::print( $nha88_icon ); ?></span><div><span><?php echo esc_html( $nha88_label ); ?></span><?php echo $nha88_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- đã escape khi tạo. ?></div></li>
		<?php endforeach; ?>
	</ul>
</div>
