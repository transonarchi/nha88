<?php
/**
 * Trang dự án (một tòa): mỗi loại căn hộ một khối, phân trang bằng ?trang=.
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

use Nha88\Frontend\Template;
use Nha88\Model\Project;
use Nha88\Repository\DesignRepository;
use Nha88\Support\Request;

$nha88_project = Project::from( get_queried_object_id() );

if ( ! $nha88_project ) {
	return;
}

$nha88_page = ( new DesignRepository() )->for_project( $nha88_project->id(), Request::page() );

get_header();
?>
<div class="fw-container units-page">
	<h1 class="sr-only"><?php echo esc_html( $nha88_project->name() ); ?></h1>
	<?php foreach ( $nha88_page->items as $nha88_index => $nha88_design ) : ?>
		<?php Template::partial( 'project/unit', [ 'design' => $nha88_design, 'project' => $nha88_project, 'first' => 0 === $nha88_index ] ); ?>
	<?php endforeach; ?>
	<?php if ( ! $nha88_page->items ) : ?>
		<p class="empty"><?php echo esc_html( $nha88_project->name() ); ?>: các loại căn hộ đang được cập nhật.</p>
	<?php endif; ?>
	<?php Template::partial( 'layout/pagination', [ 'page' => $nha88_page, 'url' => $nha88_project->url() ] ); ?>
</div>
<dialog class="popup popup-video" id="video" aria-label="Xem video">
	<button class="popup-close" type="button" aria-label="Đóng">×</button>
	<div class="player"></div>
</dialog>
<?php
get_footer();
