<?php
declare(strict_types=1);

use Nha88\Core\Settings;
use Nha88\Frontend\Icons;

defined( 'ABSPATH' ) || exit;
?>
<div class="mobile-bar">
	<a href="<?php echo esc_url( Settings::phone_href() ); ?>"><?php Icons::print( 'phone' ); ?>Gọi ngay</a>
	<?php if ( '' !== Settings::zalo_url() ) : ?>
		<a href="<?php echo esc_url( Settings::zalo_url() ); ?>" target="_blank" rel="noopener"><?php Icons::print( 'chat' ); ?>Chat Zalo</a>
	<?php endif; ?>
	<button class="primary" type="button" data-open-form><?php Icons::print( 'doc' ); ?>Nhận báo giá</button>
</div>
