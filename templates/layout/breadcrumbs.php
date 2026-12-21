<?php
/**
 * @var array{items: list<array{0:string, 1:string}>, class: string} $args
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

if ( count( $args['items'] ) < 2 ) {
	return;
}
?>
<nav class="<?php echo esc_attr( $args['class'] ); ?>" aria-label="Breadcrumb">
	<?php foreach ( $args['items'] as $nha88_i => [ $nha88_label, $nha88_url ] ) : ?>
		<?php $nha88_inner = '' !== $nha88_url ? '<a href="' . esc_url( $nha88_url ) . '">' . esc_html( $nha88_label ) . '</a>' : esc_html( $nha88_label ); ?>
		<?php if ( 0 === $nha88_i ) : ?>
			<?php echo $nha88_inner; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- đã escape ở trên. ?>
		<?php else : ?>
			<span<?php echo '' === $nha88_url ? ' aria-current="page"' : ''; ?>><?php echo $nha88_inner; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<?php endif; ?>
	<?php endforeach; ?>
</nav>
