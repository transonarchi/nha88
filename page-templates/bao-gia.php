<?php
/**
 * Template Name: Báo giá
 *
 * Dự toán chi phí theo diện tích + gói (quote.js), form nhận báo giá, khối liên hệ.
 * Các gói nhập ở Cài đặt theme > Báo giá.
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

use Nha88\Core\Settings;
use Nha88\Frontend\Template;
use Nha88\Repository\ProjectRepository;

get_header();

while ( have_posts() ) :
	the_post();
	Template::partial(
		'layout/page-hero',
		[
			'title' => get_the_title(),
			'desc'  => has_excerpt() ? get_the_excerpt() : 'Ước tính nhanh theo diện tích và gói hoàn thiện. Báo giá chính xác sẽ có sau khi khảo sát căn hộ.',
		]
	);
	?>
	<section class="section" style="padding-top:40px">
		<div class="container estimate">
			<?php Template::partial( 'quote/calculator', [ 'finder' => ( new ProjectRepository() )->finder_data(), 'packages' => Settings::rows( 'packages' ) ] ); ?>
			<div>
				<div class="panel">
					<div class="result">
						<span>Chi phí dự kiến</span>
						<b data-quote-result>—</b>
						<small data-quote-note></small>
					</div>
					<h3 style="font-size:18px">Nhận báo giá chi tiết từng hạng mục</h3>
					<?php Template::partial( 'form/consult', [ 'variant' => 'quote', 'button' => 'Nhận báo giá chi tiết' ] ); ?>
				</div>
				<?php Template::partial( 'quote/contact' ); ?>
			</div>
		</div>
		<?php if ( '' !== trim( get_the_content() ) ) : ?>
			<div class="container prose" style="margin-top:48px"><?php the_content(); ?></div>
		<?php endif; ?>
	</section>
	<?php
endwhile;

get_footer();
