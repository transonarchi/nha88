<?php
declare(strict_types=1);

use Nha88\Core\Settings;

defined( 'ABSPATH' ) || exit;
?>
<header class="site-header">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo esc_html( Settings::text( 'company_name' ) ?: get_bloginfo( 'name' ) ); ?></a>
</header>
