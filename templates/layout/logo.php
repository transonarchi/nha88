<?php
declare(strict_types=1);

use Nha88\Core\Settings;

defined( 'ABSPATH' ) || exit;

$nha88_logo = (int) Settings::get( 'logo' );
?>
<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
	<?php if ( $nha88_logo ) : ?>
		<?php echo wp_get_attachment_image( $nha88_logo, 'medium', false, [ 'alt' => Settings::text( 'brand_name' ), 'class' => 'logo-img' ] ); ?>
	<?php else : ?>
		<b><?php echo esc_html( Settings::text( 'brand_name' ) ?: get_bloginfo( 'name' ) ); ?></b>
		<span><?php echo esc_html( Settings::text( 'brand_tagline' ) ); ?></span>
	<?php endif; ?>
</a>
