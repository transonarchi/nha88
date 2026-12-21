<?php
/**
 * Chi tiết thiết kế: ảnh theo phòng (design.js + PhotoSwipe), thông tin dính bên phải, phương án liên quan.
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

use Nha88\Frontend\Breadcrumbs;
use Nha88\Frontend\Template;
use Nha88\Model\Design;
use Nha88\Repository\DesignRepository;

$nha88_design = Design::from( get_queried_object_id() );

if ( ! $nha88_design ) {
	return;
}

$nha88_repo        = new DesignRepository();
$nha88_same_tower  = $nha88_repo->same_tower( $nha88_design, 4 );
$nha88_same_style  = $nha88_repo->same_style( $nha88_design, array_map( static fn ( Design $d ): int => $d->id(), $nha88_same_tower ), 4 );
$nha88_project     = $nha88_design->project();

_prime_post_caches( $nha88_design->all_image_ids(), false, true );

get_header();
?>
<section class="section" style="padding-top:28px">
	<div class="container">
		<?php Breadcrumbs::print(); ?>
		<div class="design-layout">
			<div>
				<?php Template::partial( 'design/gallery', [ 'design' => $nha88_design ] ); ?>

				<?php if ( '' !== trim( $nha88_design->post->post_content ) ) : ?>
					<div class="content-block">
						<h2>Ý tưởng thiết kế</h2>
						<div class="prose"><?php echo apply_filters( 'the_content', $nha88_design->post->post_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $nha88_design->video_url() ) : ?>
					<div class="content-block">
						<h2>Video</h2>
						<div class="video-box"><?php echo wp_oembed_get( esc_url_raw( $nha88_design->video_url() ) ) ?: ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML nhúng của oEmbed. ?></div>
					</div>
				<?php endif; ?>

				<?php if ( $nha88_design->floor_plan_id() ) : ?>
					<div class="content-block">
						<h2>Mặt bằng bố trí</h2>
						<div class="plan-box">
							<?php Template::image( $nha88_design->floor_plan_id(), 'large', 'Mặt bằng bố trí nội thất ' . $nha88_design->title(), [ 'loading' => 'lazy' ] ); ?>
							<div class="plan-caption">
								<?php echo esc_html( trim( 'Mặt bằng bố trí nội thất ' . $nha88_design->unit_code() . ( $nha88_project ? ' – tòa ' . $nha88_design->tower_label() : '' ) ) ); ?>
							</div>
						</div>
					</div>
				<?php endif; ?>

				<?php Template::partial( 'design/rooms', [ 'design' => $nha88_design ] ); ?>
			</div>

			<?php Template::partial( 'design/aside', [ 'design' => $nha88_design ] ); ?>
		</div>
	</div>
</section>
<?php
Template::partial( 'design/related', [ 'design' => $nha88_design, 'same_tower' => $nha88_same_tower, 'same_style' => $nha88_same_style ] );

get_footer();
