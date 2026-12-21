<?php
/**
 * @var array{projects: list<Nha88\Model\Project>} $args
 */

declare(strict_types=1);

use Nha88\Content\PostType\Project;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

if ( ! $args['projects'] ) {
	return;
}
?>
<section class="section">
	<div class="container">
		<?php Template::partial( 'home/section-head', [ 'title' => 'Dự án khác', 'link' => (string) get_post_type_archive_link( Project::TYPE ), 'link_text' => 'Tất cả dự án →' ] ); ?>
		<div class="grid grid-3">
			<?php foreach ( $args['projects'] as $nha88_project ) : ?>
				<?php Template::partial( 'card/project', [ 'project' => $nha88_project ] ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
