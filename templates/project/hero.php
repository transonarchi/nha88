<?php
/**
 * @var array{project: Nha88\Model\Project, tower_count: int, design_count: int} $args
 */

declare(strict_types=1);

use Nha88\Frontend\Breadcrumbs;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

$nha88_p     = $args['project'];
$nha88_facts = array_filter(
	[
		'Khu vực'           => $nha88_p->region(),
		'Bàn giao'          => $nha88_p->handover(),
		'Tòa có thiết kế'   => (string) $args['tower_count'],
		'Phương án thiết kế' => (string) $args['design_count'],
	],
	'strlen'
);
?>
<section class="project-hero">
	<div class="hero-bg ph"><?php Template::image( $nha88_p->image_id(), 'full', '', [ 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw' ] ); ?></div>
	<div class="container">
		<?php Breadcrumbs::print(); ?>
		<h1><?php echo esc_html( $nha88_p->name() ); ?></h1>
		<?php if ( '' !== $nha88_p->subzone() ) : ?>
			<div class="project-sub"><?php echo esc_html( $nha88_p->subzone() ); ?></div>
		<?php endif; ?>
		<div class="project-facts">
			<?php foreach ( $nha88_facts as $nha88_label => $nha88_value ) : ?>
				<div><span><?php echo esc_html( $nha88_label ); ?></span><b><?php echo esc_html( $nha88_value ); ?></b></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
