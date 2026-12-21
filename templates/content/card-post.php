<?php
declare(strict_types=1);

use Nha88\Core\Setup;

defined( 'ABSPATH' ) || exit;
?>
<article <?php post_class( 'card-design card-post' ); ?>>
	<a class="ph" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( Setup::IMG_CARD, [ 'loading' => 'lazy' ] ); ?>
		<?php endif; ?>
	</a>
	<div class="project"><?php echo esc_html( get_the_date() ); ?></div>
	<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	<p class="muted" style="font-size:14px;margin:0"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
</article>
