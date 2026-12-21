<?php
/**
 * @var array{design: Nha88\Model\Design, same_tower: list<Nha88\Model\Design>, same_style: list<Nha88\Model\Design>} $args
 */

declare(strict_types=1);

use Nha88\Content\PostType\Design;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

$nha88_d       = $args['design'];
$nha88_project = $nha88_d->project();
$nha88_style   = $nha88_d->style();
?>
<?php if ( $nha88_project ) : ?>
	<section class="section section-alt">
		<div class="container">
			<?php Template::partial( 'home/section-head', [ 'title' => 'Phương án khác tại tòa ' . $nha88_d->tower_label() ] ); ?>
			<?php if ( $args['same_tower'] ) : ?>
				<div class="grid grid-4 keep-2">
					<?php foreach ( $args['same_tower'] as $nha88_item ) : ?>
						<?php Template::partial( 'card/design', [ 'design' => $nha88_item, 'hide_project' => true ] ); ?>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<p class="muted">Chưa có phương án khác tại tòa này. <a class="link-arrow" href="<?php echo esc_url( $nha88_project->url() ); ?>">Xem các tòa khác của <?php echo esc_html( $nha88_project->name() ); ?> →</a></p>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( $nha88_style && $args['same_style'] ) : ?>
	<section class="section">
		<div class="container">
			<?php Template::partial( 'home/section-head', [ 'title' => 'Cùng phong cách ' . $nha88_style->name, 'link' => (string) get_post_type_archive_link( Design::TYPE ), 'link_text' => 'Thư viện thiết kế →' ] ); ?>
			<div class="grid grid-4 keep-2">
				<?php foreach ( $args['same_style'] as $nha88_item ) : ?>
					<?php Template::partial( 'card/design', [ 'design' => $nha88_item ] ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>
