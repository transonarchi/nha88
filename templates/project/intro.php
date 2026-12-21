<?php
/**
 * @var array{project: Nha88\Model\Project} $args
 */

declare(strict_types=1);

use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

$nha88_p = $args['project'];
?>
<section class="section section-alt">
	<div class="container project-intro">
		<div>
			<div class="eyebrow">Về dự án</div>
			<h2>Tổng quan</h2>
			<div class="prose"><?php echo apply_filters( 'the_content', $nha88_p->post->post_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- nội dung bài, đã qua the_content. ?></div>
			<?php if ( '' !== $nha88_p->address() ) : ?>
				<p class="muted"><b>Địa chỉ:</b> <?php echo esc_html( $nha88_p->address() ); ?></p>
			<?php endif; ?>
		</div>
		<div class="panel">
			<h3 style="font-size:18px">Tư vấn nhanh cho căn hộ tại dự án này</h3>
			<?php Template::partial( 'form/consult', [ 'variant' => 'compact', 'project_id' => $nha88_p->id(), 'button' => 'Gửi mặt bằng, nhận tư vấn' ] ); ?>
		</div>
	</div>
</section>
