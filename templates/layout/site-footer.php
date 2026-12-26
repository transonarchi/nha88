<?php
declare(strict_types=1);

use Nha88\Core\Settings;
use Nha88\Frontend\Template;
use Nha88\Support\MapEmbed;

defined( 'ABSPATH' ) || exit;

$nha88_map = MapEmbed::url( Settings::get( 'map_embed' ) );
?>
<footer class="site-footer">
	<div class="fw-container">
		<div class="footer-grid fw-grid">
			<div class="fw-span-sm-6 fw-span-lg-2"><?php Template::partial( 'layout/logo' ); ?></div>
			<div class="fw-span-sm-6 fw-span-lg-4">
				<h2><?php echo esc_html( Settings::text( 'company_name' ) ?: get_bloginfo( 'name' ) ); ?></h2>
				<?php echo Settings::html( 'company_info' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- đã qua wp_kses_post ?>
			</div>
			<div class="fw-span-sm-6 fw-span-lg-3">
				<h2>Liên hệ</h2>
				<?php Template::partial( 'layout/contact-info' ); ?>
			</div>
			<?php if ( '' !== $nha88_map ) : ?>
				<div class="fw-span-sm-6 fw-span-lg-3">
					<h2>Bản đồ</h2>
					<iframe class="map" src="<?php echo esc_url( $nha88_map ); ?>" title="Bản đồ Google" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
				</div>
			<?php endif; ?>
		</div>
	</div>
</footer>
