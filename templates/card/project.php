<?php
/**
 * @var array{project: Nha88\Model\Project} $args
 */

declare(strict_types=1);

use Nha88\Core\Setup;
use Nha88\Frontend\Template;
use Nha88\Repository\DesignIndex;

defined( 'ABSPATH' ) || exit;

$nha88_p = $args['project'];
?>
<a class="card-project" href="<?php echo esc_url( $nha88_p->url() ); ?>" data-region="<?php echo esc_attr( $nha88_p->region() ); ?>" data-name="<?php echo esc_attr( mb_strtolower( $nha88_p->name() ) ); ?>">
	<div class="ph">
		<?php Template::image( $nha88_p->image_id(), Setup::IMG_CARD, $nha88_p->name(), [ 'loading' => 'lazy' ] ); ?>
		<?php if ( '' !== $nha88_p->region() ) : ?>
			<span class="tag-area"><?php echo esc_html( $nha88_p->region() ); ?></span>
		<?php endif; ?>
	</div>
	<div class="body">
		<h3><?php echo esc_html( $nha88_p->name() ); ?></h3>
		<div class="sub"><?php echo esc_html( $nha88_p->subzone() ); ?></div>
		<div class="meta"><span><?php echo esc_html( (string) DesignIndex::tower_count( $nha88_p->id() ) ); ?> tòa có thiết kế</span><b><?php echo esc_html( (string) DesignIndex::design_count( $nha88_p->id() ) ); ?> thiết kế</b></div>
	</div>
</a>
