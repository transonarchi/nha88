<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="fw-container page-body empty">
	<h1>Không tìm thấy trang</h1>
	<p>Trang anh/chị tìm có thể đã đổi địa chỉ.</p>
	<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Xem các dự án</a>
</div>
<?php
get_footer();
