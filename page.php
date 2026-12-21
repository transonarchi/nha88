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
	<section class="section" style="padding-top:40px">
		<div class="container container-narrow prose"><?php the_content(); ?></div>
	</section>
	<?php
endwhile;

get_footer();
