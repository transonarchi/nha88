<?php
/**
 * @var array{eyebrow?: string, title: string, desc?: string, link?: string, link_text?: string} $args
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;
?>
<div class="section-head">
	<div>
		<?php if ( ! empty( $args['eyebrow'] ) ) : ?><div class="eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></div><?php endif; ?>
		<h2><?php echo esc_html( $args['title'] ); ?></h2>
		<?php if ( ! empty( $args['desc'] ) ) : ?><p><?php echo esc_html( $args['desc'] ); ?></p><?php endif; ?>
	</div>
	<?php if ( ! empty( $args['link'] ) ) : ?>
		<a class="link-arrow" href="<?php echo esc_url( $args['link'] ); ?>"><?php echo esc_html( $args['link_text'] ?? 'Xem tất cả →' ); ?></a>
	<?php endif; ?>
</div>
