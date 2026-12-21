<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$nha88_links = paginate_links(
	[
		'type'      => 'array',
		'prev_text' => '‹ Trước',
		'next_text' => 'Sau ›',
		'mid_size'  => 1,
	]
);

if ( ! $nha88_links ) {
	return;
}
?>
<nav class="pagination" aria-label="Phân trang">
	<?php echo implode( '', $nha88_links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core đã escape. ?>
</nav>
