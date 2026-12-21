<?php
/**
 * @var array{design: Nha88\Model\Design, hide_project?: bool, hidden?: bool} $args
 */

declare(strict_types=1);

use Nha88\Core\Setup;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

$nha88_d       = $args['design'];
$nha88_style   = $nha88_d->style();
$nha88_project = empty( $args['hide_project'] ) ? $nha88_d->project() : null;
?>
<article class="card-design" data-toa="<?php echo esc_attr( $nha88_d->tower() ); ?>" data-bed="<?php echo esc_attr( $nha88_d->unit_type_slug() ); ?>"<?php echo empty( $args['hidden'] ) ? '' : ' hidden'; ?>>
	<a class="ph" href="<?php echo esc_url( $nha88_d->url() ); ?>" tabindex="-1" aria-hidden="true">
		<?php Template::image( $nha88_d->cover_id(), Setup::IMG_CARD, $nha88_d->title(), [ 'loading' => 'lazy' ] ); ?>
		<div class="badges">
			<?php if ( $nha88_style ) : ?><span class="badge"><?php echo esc_html( $nha88_style->name ); ?></span><?php endif; ?>
			<?php if ( $nha88_d->is_real() ) : ?><span class="badge badge-real">Ảnh thực tế</span><?php endif; ?>
		</div>
	</a>
	<?php if ( $nha88_project ) : ?>
		<div class="project"><?php echo esc_html( $nha88_project->name() ); ?></div>
	<?php endif; ?>
	<h3><a href="<?php echo esc_url( $nha88_d->url() ); ?>"><?php echo esc_html( $nha88_d->title() ); ?></a></h3>
	<div class="spec">
		<span>Tòa <?php echo esc_html( $nha88_d->tower_label() ); ?></span>
		<?php if ( '' !== $nha88_d->unit_type_label() ) : ?><span><?php echo esc_html( $nha88_d->unit_type_label() ); ?></span><?php endif; ?>
		<?php if ( '' !== $nha88_d->area_label() ) : ?><span><?php echo esc_html( $nha88_d->area_label() ); ?></span><?php endif; ?>
	</div>
	<?php if ( '' !== $nha88_d->budget() ) : ?>
		<div class="price"><?php echo esc_html( $nha88_d->budget() ); ?></div>
	<?php endif; ?>
</article>
