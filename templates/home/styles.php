<?php
/**
 * @var array{styles: list<WP_Term>} $args
 */

declare(strict_types=1);

use Nha88\Content\Meta;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

if ( ! $args['styles'] ) {
	return;
}
?>
<section class="section">
	<div class="container">
		<?php Template::partial( 'home/section-head', [ 'eyebrow' => 'Cảm hứng', 'title' => 'Chọn theo phong cách' ] ); ?>
		<div class="style-strip">
			<?php foreach ( $args['styles'] as $nha88_style ) : ?>
				<a class="style-item" href="<?php echo esc_url( (string) get_term_link( $nha88_style ) ); ?>">
					<div class="ph"><?php Template::image( (int) get_term_meta( $nha88_style->term_id, Meta::ANH, true ), 'medium_large', $nha88_style->name, [ 'loading' => 'lazy', 'sizes' => '(max-width: 640px) 42vw, 180px' ] ); ?></div>
					<span><?php echo esc_html( $nha88_style->name ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
