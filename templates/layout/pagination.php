<?php
/**
 * Phân trang. Không truyền gì thì dùng cho truy vấn chính (danh sách bài viết);
 * truyền $args['page'] thì dùng cho danh sách phân trang bằng ?trang=.
 *
 * @var array{page?: Nha88\Support\Page, url?: string, query?: array<string, string>} $args
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$nha88_options = [
	'type'      => 'array',
	'prev_text' => '‹<span class="sr-only"> Trang trước</span>',
	'next_text' => '›<span class="sr-only"> Trang sau</span>',
	'mid_size'  => 1,
];

if ( isset( $args['page'] ) ) {
	$nha88_url      = add_query_arg( array_map( 'rawurlencode', array_filter( $args['query'] ?? [], static fn ( string $text ): bool => '' !== $text ) ), $args['url'] ?? home_url( '/' ) );
	$nha88_options += [
		'base'     => $nha88_url . '%_%',
		'format'   => ( str_contains( $nha88_url, '?' ) ? '&' : '?' ) . 'trang=%#%',
		'current'  => $args['page']->current,
		'total'    => $args['page']->total,
		'add_args' => false,
	];
}

$nha88_links = paginate_links( $nha88_options );

if ( ! $nha88_links ) {
	return;
}
?>
<nav class="pager" aria-label="Phân trang">
	<?php echo implode( '', $nha88_links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core đã escape. ?>
</nav>
