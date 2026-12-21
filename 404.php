<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

use Nha88\Content\PostType\Design;
use Nha88\Content\PostType\Project;

get_header();
?>
<section class="section">
	<div class="container empty" style="background:none">
		<h1>Không tìm thấy trang</h1>
		<p>Trang anh/chị tìm có thể đã đổi địa chỉ. Thử xem các dự án hoặc thư viện thiết kế.</p>
		<p style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
			<a class="btn btn-primary" href="<?php echo esc_url( (string) get_post_type_archive_link( Project::TYPE ) ); ?>">Xem dự án</a>
			<a class="btn btn-outline" href="<?php echo esc_url( (string) get_post_type_archive_link( Design::TYPE ) ); ?>">Thư viện thiết kế</a>
		</p>
	</div>
</section>
<?php
get_footer();
