<?php
/**
 * Trang tĩnh: dựng bằng page builder thì in toàn chiều rộng, còn lại nằm trong khung hẹp.
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

use Nha88\Builder\PageBuilder;
use Nha88\Frontend\Template;

get_header();

while ( have_posts() ) :
	the_post();

	if ( PageBuilder::is_active( get_the_ID() ) ) {
		Template::partial( 'layout/builder-page' );
		continue;
	}

	Template::partial( 'layout/page-hero', [ 'title' => get_the_title() ] );
	?>
	<div class="fw-container fw-container-narrow page-body prose"><?php the_content(); ?></div>
	<?php
endwhile;

get_footer();
