<?php
/**
 * Trang chủ. Trang được chọn làm trang chủ đã dựng bằng page builder thì in nội dung của trang đó,
 * còn lại là ô tìm và lưới dự án. ?tim= là từ khoá, ?trang= là số trang.
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

use Nha88\Builder\PageBuilder;
use Nha88\Frontend\Template;
use Nha88\Repository\ProjectRepository;
use Nha88\Support\Request;

get_header();

if ( PageBuilder::is_active( get_queried_object_id() ) ) {
	while ( have_posts() ) {
		the_post();
		Template::partial( 'layout/builder-page' );
	}

	get_footer();
	return;
}

$nha88_keyword = Request::keyword();

Template::partial(
	'home/projects',
	[
		'keyword' => $nha88_keyword,
		'page'    => ( new ProjectRepository() )->search( $nha88_keyword, Request::page() ),
	]
);

get_footer();
