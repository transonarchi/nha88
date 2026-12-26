<?php
/**
 * Slider cuộn ngang 2 dòng (tối đa 3 mục thì 1 dòng). Mỗi mục là HTML đã escape.
 * stack: trên điện thoại xếp dọc thay cho slider.
 *
 * @var array{items: list<string>, stack?: bool} $args
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;
?>
<div class="slider">
	<div class="track<?php echo count( $args['items'] ) > 3 ? '' : ' one-row'; ?><?php echo empty( $args['stack'] ) ? '' : ' stack'; ?>">
		<?php echo implode( '', $args['items'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- gallery.php và videos.php đã escape. ?>
	</div>
	<button type="button" class="arrow prev" aria-label="Lùi lại" hidden>‹</button>
	<button type="button" class="arrow next" aria-label="Xem tiếp" hidden>›</button>
</div>
