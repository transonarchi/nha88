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
		<?php Template::partial( 'home/section-head', [ 'eyebrow' => 'Theo dự án', 'title' => 'Dự án chung cư nổi bật', 'desc' => 'Mỗi dự án có thiết kế chia theo từng tòa, đúng mặt bằng căn hộ.', 'link' => (string) get_post_type_archive_link( Project::TYPE ), 'link_text' => 'Xem tất cả dự án →' ] ); ?>
		<div class="grid grid-4">
			<?php foreach ( $args['projects'] as $nha88_project ) : ?>
				<?php Template::partial( 'card/project', [ 'project' => $nha88_project ] ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
