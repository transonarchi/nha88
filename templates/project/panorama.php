<?php
/**
 * Ảnh 360°. project.js tải Pannellum và ảnh khi khách mở phần này lần đầu.
 *
 * @var array{rooms: list<Nha88\Model\Panorama>} $args
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;
?>
<div class="pano"></div>
<div class="rooms"<?php echo count( $args['rooms'] ) > 1 ? '' : ' hidden'; ?>>
	<?php foreach ( $args['rooms'] as $nha88_i => $nha88_room ) : ?>
		<button type="button" class="pill" data-pano="<?php echo esc_url( $nha88_room->url() ); ?>" aria-pressed="<?php echo $nha88_i ? 'false' : 'true'; ?>"><?php echo esc_html( $nha88_room->name ); ?></button>
	<?php endforeach; ?>
</div>
