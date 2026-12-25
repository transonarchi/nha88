<?php
/**
 * Khối Image: ảnh rộng bằng cột, có srcset; bấm mở đường dẫn nếu có.
 *
 * @var array{image?: array{attachment_id?: int|string}, link?: string, target?: string} $args
 */

declare(strict_types=1);

use Nha88\Core\Setup;

defined( 'ABSPATH' ) || exit;

$nha88_image = wp_get_attachment_image( (int) ( $args['image']['attachment_id'] ?? 0 ), Setup::IMG_WIDE, false, [ 'class' => 'b-image' ] );

if ( '' === $nha88_image ) {
	return;
}

if ( empty( $args['link'] ) ) {
	echo $nha88_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}
?>
<a href="<?php echo esc_url( $args['link'] ); ?>"<?php echo '_blank' === ( $args['target'] ?? '' ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo $nha88_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
