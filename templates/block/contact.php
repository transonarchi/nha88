<?php
/**
 * Khối Liên hệ và bản đồ, nội dung lấy từ Cài đặt theme.
 *
 * @var array{title?: string, show_map?: bool} $args
 */

declare(strict_types=1);

use Nha88\Core\Settings;
use Nha88\Frontend\Template;
use Nha88\Support\MapEmbed;

defined( 'ABSPATH' ) || exit;

$nha88_map = empty( $args['show_map'] ) ? '' : MapEmbed::url( Settings::get( 'map_embed' ) );
?>
<div class="b-contact fw-grid">
	<div<?php echo '' === $nha88_map ? '' : ' class="fw-span-sm-5"'; ?>>
		<?php if ( ! empty( $args['title'] ) ) : ?>
			<h2><?php echo esc_html( $args['title'] ); ?></h2>
		<?php endif; ?>
		<?php Template::partial( 'layout/contact-info' ); ?>
	</div>
	<?php if ( '' !== $nha88_map ) : ?>
		<iframe class="map fw-span-sm-7" src="<?php echo esc_url( $nha88_map ); ?>" title="Bản đồ Google" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
	<?php endif; ?>
</div>
