<?php
/**
 * @var array{design: Nha88\Model\Design} $args
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$nha88_rooms = array_filter( $args['design']->rooms(), static fn ( Nha88\Model\Room $room ): bool => '' !== trim( $room->description ) );

if ( ! $nha88_rooms ) {
	return;
}
?>
<div class="content-block">
	<h2>Chi tiết từng không gian</h2>
	<ul class="features">
		<?php foreach ( $nha88_rooms as $nha88_room ) : ?>
			<li><b><?php echo esc_html( $nha88_room->name ); ?></b><?php echo esc_html( $nha88_room->description ); ?></li>
		<?php endforeach; ?>
	</ul>
</div>
