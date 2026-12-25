<?php
/**
 * Nội dung trang dựng bằng page builder, in toàn chiều rộng. Gọi trong vòng lặp.
 * Trang chưa có khối nào là H1 thì tự thêm tiêu đề: trang tĩnh hiện phần đầu trang, trang chủ chỉ thêm cho máy đọc.
 */

declare(strict_types=1);

use Nha88\Core\Settings;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

$nha88_content = (string) apply_filters( 'the_content', get_the_content() );

if ( ! preg_match( '/<h1[\s>]/i', $nha88_content ) ) {
	if ( is_front_page() ) {
		printf( '<h1 class="sr-only">%s</h1>', esc_html( Settings::text( 'company_name' ) ?: get_bloginfo( 'name' ) ) );
	} else {
		Template::partial( 'layout/page-hero', [ 'title' => get_the_title() ] );
	}
}

echo $nha88_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- như the_content()
