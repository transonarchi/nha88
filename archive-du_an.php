<?php
/**
 * Danh sách dự án (/du-an/): lọc khu vực + tìm tên (JS, projects.js). ?khu-vuc= lọc phía server khi chưa có JS.
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

use Nha88\Frontend\Template;
use Nha88\Model\Project;
use Nha88\Repository\ProjectRepository;

global $wp_query;

$nha88_projects   = array_values( array_filter( array_map( [ Project::class, 'from' ], $wp_query->posts ) ) );
$nha88_all        = ( new ProjectRepository() )->all();
$nha88_regions    = ( new ProjectRepository() )->regions( $nha88_all );
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$nha88_region     = isset( $_GET['khu-vuc'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['khu-vuc'] ) ) : '';
$nha88_archive    = (string) get_post_type_archive_link( Nha88\Content\PostType\Project::TYPE );

get_header();

Template::partial( 'layout/page-hero', [ 'title' => 'Dự án chung cư', 'desc' => 'Chọn dự án bạn đang sở hữu căn hộ để xem các phương án thiết kế nội thất chia theo từng tòa.' ] );
?>
<section class="section" style="padding-top:36px">
	<div class="container" data-project-list>
		<div class="toolbar" style="margin-top:0">
			<?php if ( count( $nha88_regions ) > 1 ) : ?>
				<div class="chips" data-region-chips>
					<a class="chip<?php echo '' === $nha88_region ? ' active' : ''; ?>" href="<?php echo esc_url( $nha88_archive ); ?>" data-region="">Tất cả khu vực</a>
					<?php foreach ( $nha88_regions as $nha88_r ) : ?>
						<a class="chip<?php echo $nha88_r === $nha88_region ? ' active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'khu-vuc', rawurlencode( $nha88_r ), $nha88_archive ) ); ?>" data-region="<?php echo esc_attr( $nha88_r ); ?>"><?php echo esc_html( $nha88_r ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<input class="input" type="search" placeholder="Tìm tên dự án..." aria-label="Tìm tên dự án" style="max-width:280px" data-project-search>
		</div>
		<p class="muted" style="font-size:14px" data-project-count><?php echo esc_html( count( $nha88_projects ) . ' dự án' ); ?></p>
		<div class="grid grid-4">
			<?php foreach ( $nha88_projects as $nha88_project ) : ?>
				<?php Template::partial( 'card/project', [ 'project' => $nha88_project ] ); ?>
			<?php endforeach; ?>
			<div class="empty" style="grid-column:1/-1"<?php echo $nha88_projects ? ' hidden' : ''; ?> data-project-empty>Không tìm thấy dự án phù hợp.</div>
		</div>

		<?php Template::partial( 'layout/notice-box', [ 'title' => 'Không thấy dự án của bạn?', 'text' => 'Gửi tên dự án và mặt bằng căn hộ, chúng tôi lên phương án riêng trong 3 ngày.', 'button' => 'Gửi yêu cầu', 'context' => 'Dự án chưa có trong danh sách' ] ); ?>
	</div>
</section>
<?php
get_footer();
