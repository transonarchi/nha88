<?php
/**
 * Bài viết (Cẩm nang).
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

use Nha88\Frontend\Breadcrumbs;
use Nha88\Frontend\Template;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article class="fw-container fw-container-narrow page-body">
		<?php Breadcrumbs::print(); ?>
		<h1 class="entry-title"><?php the_title(); ?></h1>
		<p class="muted entry-meta"><?php echo esc_html( get_the_date() ); ?></p>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="entry-thumb"><?php the_post_thumbnail( Nha88\Core\Setup::IMG_WIDE, [ 'loading' => 'eager' ] ); ?></div>
		<?php endif; ?>
		<div class="prose"><?php the_content(); ?></div>
		<?php Template::partial( 'layout/notice-box', [ 'title' => 'Cần tư vấn cho căn hộ của bạn?', 'text' => 'Để lại số điện thoại, kiến trúc sư sẽ gọi lại.', 'button' => 'Nhận tư vấn', 'context' => get_the_title() ] ); ?>
	</article>
	<?php
endwhile;

get_footer();
