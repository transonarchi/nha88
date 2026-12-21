<?php
/**
 * Ảnh lớn + tab phòng + ảnh nhỏ. Không JS: ảnh nhỏ là link mở ảnh gốc.
 * design.js đọc data-* để đổi ảnh, đổi phòng và mở PhotoSwipe cho toàn bộ ảnh.
 *
 * @var array{design: Nha88\Model\Design} $args
 */

declare(strict_types=1);

use Nha88\Core\Setup;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

$nha88_d     = $args['design'];
$nha88_rooms = $nha88_d->rooms();
$nha88_first = $nha88_rooms[0]->image_ids[0] ?? $nha88_d->cover_id();

if ( ! $nha88_first ) {
	return;
}

/** Thông tin ảnh cho PhotoSwipe: ảnh gốc (giới hạn 2560px) + kích thước. */
$nha88_full = static function ( int $id ): array {
	$src = wp_get_attachment_image_src( $id, 'full' );

	return $src ? [ 'src' => $src[0], 'w' => (int) $src[1], 'h' => (int) $src[2] ] : [ 'src' => '', 'w' => 0, 'h' => 0 ];
};
?>
<div class="gallery" data-gallery>
	<div class="gallery-main ph" data-gallery-main>
		<?php Template::image( $nha88_first, Setup::IMG_WIDE, $nha88_d->title(), [ 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 900px) 100vw, 840px', 'data-gallery-img' => '' ] ); ?>
		<?php if ( count( $nha88_d->all_image_ids() ) > 1 ) : ?>
			<button class="gallery-nav prev" type="button" aria-label="Ảnh trước" data-gallery-prev>‹</button>
			<button class="gallery-nav next" type="button" aria-label="Ảnh sau" data-gallery-next>›</button>
		<?php endif; ?>
		<span class="gallery-counter" data-gallery-counter><?php echo esc_html( ( $nha88_rooms[0]->name ?? '' ) . ( $nha88_rooms ? ' · 1/' . count( $nha88_rooms[0]->image_ids ) : '' ) ); ?></span>
	</div>

	<?php if ( count( $nha88_rooms ) > 1 ) : ?>
		<div class="tabs room-tabs" role="tablist">
			<?php foreach ( $nha88_rooms as $nha88_i => $nha88_room ) : ?>
				<button class="tab<?php echo 0 === $nha88_i ? ' active' : ''; ?>" type="button" role="tab" aria-selected="<?php echo 0 === $nha88_i ? 'true' : 'false'; ?>" data-room="<?php echo esc_attr( (string) $nha88_i ); ?>"><?php echo esc_html( $nha88_room->name ); ?><span class="count"><?php echo esc_html( (string) count( $nha88_room->image_ids ) ); ?></span></button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="thumbs" data-gallery-thumbs>
		<?php $nha88_n = 0; ?>
		<?php foreach ( $nha88_rooms as $nha88_i => $nha88_room ) : ?>
			<?php foreach ( $nha88_room->image_ids as $nha88_j => $nha88_id ) : ?>
				<?php
				$nha88_big = $nha88_full( $nha88_id );
				$nha88_mid = wp_get_attachment_image_src( $nha88_id, Setup::IMG_WIDE );
				?>
				<a href="<?php echo esc_url( $nha88_big['src'] ); ?>"
					class="<?php echo 0 === $nha88_n ? 'active' : ''; ?>"
					data-room="<?php echo esc_attr( (string) $nha88_i ); ?>"
					data-index="<?php echo esc_attr( (string) $nha88_n ); ?>"
					data-room-name="<?php echo esc_attr( $nha88_room->name ); ?>"
					data-room-pos="<?php echo esc_attr( ( $nha88_j + 1 ) . '/' . count( $nha88_room->image_ids ) ); ?>"
					data-mid="<?php echo esc_url( $nha88_mid ? $nha88_mid[0] : $nha88_big['src'] ); ?>"
					data-pswp-width="<?php echo esc_attr( (string) $nha88_big['w'] ); ?>"
					data-pswp-height="<?php echo esc_attr( (string) $nha88_big['h'] ); ?>"
					<?php echo 0 === $nha88_i ? '' : 'hidden'; ?>>
					<?php echo wp_get_attachment_image( $nha88_id, 'medium', false, [ 'loading' => 'lazy', 'alt' => $nha88_room->name . ' ' . ( $nha88_j + 1 ) ] ); ?>
				</a>
				<?php ++$nha88_n; ?>
			<?php endforeach; ?>
		<?php endforeach; ?>
	</div>
</div>
