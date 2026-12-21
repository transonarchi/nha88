<?php
/**
 * Template dự phòng: Cẩm nang (danh sách bài viết), lưu trữ, tìm kiếm.
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

use Nha88\Frontend\Template;

if ( is_search() ) {
	/* translators: %s: từ khoá */
	$nha88_title = sprintf( 'Kết quả tìm: %s', get_search_query() );
} elseif ( is_home() ) {
	$nha88_title = (int) get_option( 'page_for_posts' ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : 'Cẩm nang';
} elseif ( is_archive() ) {
	$nha88_title = wp_strip_all_tags( get_the_archive_title() );
} else {
	$nha88_title = get_bloginfo( 'name' );
}

get_header();

Template::partial( 'layout/page-hero', [ 'title' => $nha88_title, 'desc' => is_archive() ? wp_strip_all_tags( get_the_archive_description() ) : '' ] );
?>
<section class="section" style="padding-top:40px">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="grid grid-3">
				<?php
				while ( have_posts() ) :
					the_post();
					Template::partial( 'content/card-post' );
				endwhile;
				?>
			</div>
			<?php Template::partial( 'layout/pagination' ); ?>
		<?php else : ?>
			<div class="empty">Chưa có bài viết nào.</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
