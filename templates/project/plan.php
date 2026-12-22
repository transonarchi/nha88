<?php
/**
 * Mặt bằng: đủ hai ảnh thì chồng lên nhau, kéo thanh ở giữa để so sánh; có một ảnh thì hiện ảnh đó.
 *
 * @var array{before: int, after: int, name: string} $args before = hiện trạng, after = thiết kế
 */

declare(strict_types=1);

use Nha88\Core\Setup;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

$nha88_plans = array_filter( [ 'Hiện trạng' => $args['before'], 'Thiết kế' => $args['after'] ], 'wp_attachment_is_image' );

if ( ! $nha88_plans ) {
	return;
}

$nha88_pair = 2 === count( $nha88_plans );
$nha88_size = wp_get_attachment_image_src( (int) end( $nha88_plans ), Setup::IMG_WIDE );
?>
<div class="plan">
<div class="tags">
	<?php foreach ( array_keys( $nha88_plans ) as $nha88_label ) : ?>
		<span class="tag"><?php echo esc_html( $nha88_label ); ?></span>
	<?php endforeach; ?>
</div>
<div class="compare" style="--ratio:<?php echo esc_attr( (string) round( $nha88_size[1] / max( 1, $nha88_size[2] ), 4 ) ); ?>"<?php echo $nha88_pair ? ' data-compare' : ''; ?>>
	<?php
	foreach ( array_reverse( $nha88_plans ) as $nha88_label => $nha88_id ) {
		echo wp_get_attachment_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			$nha88_id,
			Setup::IMG_WIDE,
			false,
			[
				'alt'       => 'Mặt bằng ' . mb_strtolower( $nha88_label ) . ' ' . $args['name'],
				'class'     => $nha88_pair && 'Hiện trạng' === $nha88_label ? 'before' : '',
				'loading'   => 'lazy',
				'draggable' => 'false',
				'sizes'     => '(max-width: 1000px) 100vw, (max-width: 1420px) 900px, 70vw',
			]
		);
	}
	?>
	<?php if ( $nha88_pair ) : ?>
		<input type="range" min="0" max="100" value="50" aria-label="Kéo để so sánh hiện trạng và thiết kế">
		<span class="handle" aria-hidden="true"></span>
	<?php endif; ?>
</div>
</div>
<div class="compare-foot">
	<?php foreach ( array_values( $nha88_plans ) as $nha88_i => $nha88_id ) : ?>
		<?php // Link của ảnh hiện trạng chỉ để popup phóng to có đủ hai ảnh. ?>
		<a class="pill" <?php echo Template::zoom_attrs( $nha88_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo $nha88_i === count( $nha88_plans ) - 1 ? '' : ' hidden'; ?>>Xem ảnh lớn</a>
	<?php endforeach; ?>
</div>
