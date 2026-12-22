<?php
declare(strict_types=1);

use Nha88\Core\Settings;
use Nha88\Frontend\Template;
use Nha88\Support\MapEmbed;

defined( 'ABSPATH' ) || exit;

$nha88_email   = Settings::text( 'email' );
$nha88_hotline = Settings::text( 'hotline' );
$nha88_map     = MapEmbed::url( Settings::get( 'map_embed' ) );
?>
<footer class="site-footer">
	<div class="container footer-grid">
		<div><?php Template::partial( 'layout/logo' ); ?></div>
		<div>
			<h2><?php echo esc_html( Settings::text( 'company_name' ) ?: get_bloginfo( 'name' ) ); ?></h2>
			<?php foreach ( Settings::lines( 'company_info' ) as $nha88_line ) : ?>
				<p><?php echo esc_html( $nha88_line ); ?></p>
			<?php endforeach; ?>
		</div>
		<div>
			<h2>Liên hệ</h2>
			<?php if ( '' !== $nha88_email ) : ?>
				<p>Email: <a href="<?php echo esc_attr( 'mailto:' . antispambot( $nha88_email ) ); ?>"><?php echo esc_html( antispambot( $nha88_email ) ); ?></a></p>
			<?php endif; ?>
			<?php if ( '' !== $nha88_hotline ) : ?>
				<p>SĐT: <a href="<?php echo esc_url( Settings::phone_href() ); ?>"><?php echo esc_html( $nha88_hotline ); ?></a></p>
			<?php endif; ?>
		</div>
		<?php if ( '' !== $nha88_map ) : ?>
			<div>
				<h2>Bản đồ</h2>
				<iframe class="map" src="<?php echo esc_url( $nha88_map ); ?>" title="Bản đồ Google" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
			</div>
		<?php endif; ?>
	</div>
</footer>
