<?php
/**
 * Ảnh 3D: slider, trên điện thoại xếp dọc. Bấm ảnh mở popup phóng to.
 *
 * @var array{ids: list<int>, alt: string, eager?: bool} $args eager = tải ngay ảnh đầu tiên
 */

declare(strict_types=1);

use Nha88\Core\Setup;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

$nha88_items = [];

foreach ( $args['ids'] as $nha88_id ) {
	$nha88_alt   = $args['alt'] . ' ' . ( count( $nha88_items ) + 1 );
	$nha88_load  = ! $nha88_items && ! empty( $args['eager'] ) ? [ 'loading' => 'eager', 'fetchpriority' => 'high' ] : [ 'loading' => 'lazy' ];
	$nha88_image = wp_get_attachment_image( $nha88_id, Setup::IMG_CARD, false, $nha88_load + [ 'alt' => $nha88_alt, 'sizes' => '(max-width: 767px) 100vw, (max-width: 1420px) 290px, 23vw' ] );

	if ( '' !== $nha88_image ) {
		$nha88_items[] = sprintf( '<a %s aria-label="%s">%s</a>', Template::zoom_attrs( $nha88_id ), esc_attr( 'Phóng to ảnh ' . $nha88_alt ), $nha88_image );
	}
}

Template::partial( 'project/slider', [ 'items' => $nha88_items ] );
