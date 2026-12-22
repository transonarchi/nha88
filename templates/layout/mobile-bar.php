<?php
declare(strict_types=1);

use Nha88\Core\Settings;

defined( 'ABSPATH' ) || exit;

if ( '' === Settings::text( 'hotline' ) && '' === Settings::zalo_url() ) {
	return;
}
?>
<div class="mobile-bar">
	<?php if ( '' !== Settings::text( 'hotline' ) ) : ?>
		<a class="call" href="<?php echo esc_url( Settings::phone_href() ); ?>">Gọi ngay</a>
	<?php endif; ?>
	<?php if ( '' !== Settings::zalo_url() ) : ?>
		<a href="<?php echo esc_url( Settings::zalo_url() ); ?>" target="_blank" rel="noopener">Chat Zalo</a>
	<?php endif; ?>
</div>
