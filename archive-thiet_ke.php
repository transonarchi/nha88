<?php
/**
 * Thư viện thiết kế (/thiet-ke/), Công trình thực tế (?loai=thuc-te) và trang phong cách (/phong-cach/{slug}/).
 * Lọc phía server (Query\DesignFilter), bộ lọc là link/form GET; library.js chỉ làm mượt.
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

use Nha88\Content\Taxonomy\Style;
use Nha88\Frontend\Template;
use Nha88\Query\ArchiveQuery;
use Nha88\Query\DesignFilter;
use Nha88\Repository\DesignRepository;
use Nha88\Repository\ProjectRepository;

global $wp_query;

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$nha88_filter  = ArchiveQuery::filter() ?? DesignFilter::from_request( $_GET );
$nha88_designs = ( new DesignRepository() )->wrap( $wp_query->posts );
$nha88_term    = is_tax( Style::TAXONOMY ) ? get_queried_object() : null;

if ( $nha88_term instanceof WP_Term ) {
	$nha88_title = 'Phong cách ' . $nha88_term->name;
	$nha88_desc  = wp_strip_all_tags( term_description( $nha88_term ) ) ?: 'Các phương án thiết kế nội thất chung cư phong cách ' . $nha88_term->name . '.';
} elseif ( $nha88_filter->is_real_works() ) {
	$nha88_title = 'Công trình thực tế';
	$nha88_desc  = 'Ảnh chụp thực tế các căn hộ đã thi công và bàn giao cho khách hàng.';
} else {
	$nha88_title = 'Thư viện thiết kế';
	$nha88_desc  = 'Lọc theo dự án, tòa, phong cách và loại căn để tìm phương án gần nhất với căn hộ của bạn.';
}

get_header();

Template::partial( 'layout/page-hero', [ 'title' => $nha88_title, 'desc' => $nha88_desc ] );
?>
<section class="section" style="padding-top:36px">
	<div class="container library">
		<?php Template::partial( 'library/filters', [ 'filter' => $nha88_filter, 'projects' => ( new ProjectRepository() )->all() ] ); ?>
		<div>
			<div class="toolbar" style="margin-top:0">
				<div style="display:flex;gap:10px;align-items:center">
					<button class="btn btn-outline btn-sm filters-toggle" type="button" aria-controls="filters" aria-expanded="false">Bộ lọc</button>
					<b><?php echo esc_html( (int) $wp_query->found_posts . ' phương án' ); ?></b>
				</div>
				<select class="select" name="sap-xep" form="filters" aria-label="Sắp xếp" style="max-width:220px;height:40px" data-auto-submit>
					<?php foreach ( DesignFilter::SORTS as $nha88_value => $nha88_label ) : ?>
						<option value="<?php echo esc_attr( $nha88_value ); ?>" <?php selected( $nha88_filter->sort, $nha88_value ); ?>><?php echo esc_html( $nha88_label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<?php if ( $nha88_designs ) : ?>
				<div class="grid grid-3 keep-2">
					<?php foreach ( $nha88_designs as $nha88_design ) : ?>
						<?php Template::partial( 'card/design', [ 'design' => $nha88_design ] ); ?>
					<?php endforeach; ?>
				</div>
				<?php Template::partial( 'layout/pagination' ); ?>
			<?php else : ?>
				<div class="empty">Chưa có phương án phù hợp. <a class="link-arrow" href="#" data-open-form data-context="Đặt thiết kế riêng">Đặt thiết kế riêng →</a></div>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
