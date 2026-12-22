<?php
/**
 * Slider ảnh bìa video, bấm mở popup phát. Không có JS thì mở trang YouTube.
 *
 * @var array{videos: list<Nha88\Model\Video>} $args
 */

declare(strict_types=1);

use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

$nha88_items = array_map(
	static fn ( Nha88\Model\Video $video ): string => sprintf(
		'<a href="%s" data-video="%s" aria-label="%s"><img src="%s" alt="" width="480" height="360" loading="lazy"><span class="play"></span>%s</a>',
		esc_url( $video->url() ),
		esc_attr( $video->youtube_id ),
		esc_attr( trim( 'Phát video ' . $video->name ) ),
		esc_url( $video->thumbnail_url() ),
		'' !== $video->name ? '<span class="cap">' . esc_html( $video->name ) . '</span>' : ''
	),
	$args['videos']
);

Template::partial( 'project/slider', [ 'items' => $nha88_items ] );
