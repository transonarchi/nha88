<?php
declare(strict_types=1);

use Nha88\Core\Settings;
use Nha88\Frontend\Icons;
use Nha88\Frontend\Menu;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;
?>
<header class="site-header">
	<div class="container">
		<?php Template::partial( 'layout/logo' ); ?>
		<nav class="main-nav" id="main-nav" aria-label="Menu chính"><?php Menu::print_primary(); ?></nav>
		<div class="header-cta">
			<?php if ( '' !== Settings::text( 'hotline' ) ) : ?>
				<a class="hotline" href="<?php echo esc_url( Settings::phone_href() ); ?>"><?php Icons::print( 'phone' ); ?><?php echo esc_html( Settings::text( 'hotline' ) ); ?></a>
			<?php endif; ?>
			<button class="btn btn-primary btn-sm" type="button" data-open-form>Nhận tư vấn</button>
		</div>
		<button class="menu-toggle" type="button" aria-label="Mở menu" aria-controls="main-nav" aria-expanded="false"><span></span><span></span><span></span></button>
	</div>
</header>
