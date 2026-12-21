<?php
/**
 * Chân trang + thanh liên hệ điện thoại + modal tư vấn.
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

use Nha88\Content\Taxonomy\Style;
use Nha88\Frontend\Template;
use Nha88\Repository\ProjectRepository;

$nha88_projects = ( new ProjectRepository() )->all();
$nha88_styles   = get_terms( [ 'taxonomy' => Style::TAXONOMY, 'hide_empty' => false, 'number' => 6 ] );
?>
</main>
<?php
Template::partial(
	'layout/site-footer',
	[
		'projects' => $nha88_projects,
		'styles'   => is_array( $nha88_styles ) ? $nha88_styles : [],
	]
);
Template::partial( 'layout/mobile-bar' );
Template::partial( 'layout/consult-modal', [ 'projects' => $nha88_projects ] );
wp_footer();
?>
</body>
</html>
