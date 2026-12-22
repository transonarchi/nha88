<?php
declare(strict_types=1);

use Nha88\Core\Settings;
use Nha88\Frontend\Template;
use Nha88\Support\MapEmbed;

defined( 'ABSPATH' ) || exit;

$nha88_auto    = '' === Settings::text( 'contact_info' ); // chưa soạn thì tự hiện email, số điện thoại
$nha88_email   = Settings::text( 'email' );
$nha88_hotline = Settings::text( 'hotline' );
$nha88_map     = MapEmbed::url( Settings::get( 'map_embed' ) );
?>
<footer class="site-footer">
	<div class="container footer-grid">
		<div><?php Template::partial( 'layout/logo' ); ?></div>
		<div>
			<h2><?php echo esc_html( Settings::text( 'company_name' ) ?: get_bloginfo( 'name' ) ); ?></h2>
			<?php echo Settings::html( 'company_info' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- đã qua wp_kses_post ?>
		</div>
		<div>
			<h2>Liên hệ</h2>
			<?php echo Settings::html( 'contact_info' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- đã qua wp_kses_post ?>
			<?php if ( $nha88_auto && '' !== $nha88_email ) : ?>
				<p>Email: <a href="<?php echo esc_attr( 'mailto:' . antispambot( $nha88_email ) ); ?>"><?php echo esc_html( antispambot( $nha88_email ) ); ?></a></p>
			<?php endif; ?>
			<?php if ( $nha88_auto && '' !== $nha88_hotline ) : ?>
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
