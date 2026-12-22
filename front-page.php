<?php
/**
 * Trang chủ: ô tìm và lưới dự án. ?tim= là từ khoá, ?trang= là số trang.
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

use Nha88\Frontend\Template;
use Nha88\Repository\ProjectRepository;
use Nha88\Support\Request;

$nha88_keyword = Request::keyword();

get_header();

Template::partial(
	'home/projects',
	[
		'keyword' => $nha88_keyword,
		'page'    => ( new ProjectRepository() )->search( $nha88_keyword, Request::page() ),
	]
);

get_footer();
