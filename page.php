<?php
/**
 * Trang thường.
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

use Nha88\Frontend\Template;

get_header();

while ( have_posts() ) :
	the_post();
	Template::partial( 'layout/page-hero', [ 'title' => get_the_title() ] );
	?>
	<div class="container container-narrow page-body prose"><?php the_content(); ?></div>
	<?php
endwhile;

get_footer();
