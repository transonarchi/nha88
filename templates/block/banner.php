<?php
/**
 * Khối Banner: ảnh nền tràn chiều rộng, tiêu đề, mô tả, nút.
 *
 * @var array{image?: array{attachment_id?: int|string}, title?: string, text?: string, is_h1?: bool, button?: array{url?: string, text?: string, target?: string}} $args
 */

declare(strict_types=1);

use Nha88\Core\Setup;

defined( 'ABSPATH' ) || exit;

$nha88_image  = (int) ( $args['image']['attachment_id'] ?? 0 );
$nha88_title  = (string) ( $args['title'] ?? '' );
$nha88_text   = (string) ( $args['text'] ?? '' );
$nha88_tag    = empty( $args['is_h1'] ) ? 'h2' : 'h1';
$nha88_button = (array) ( $args['button'] ?? [] );
?>
<div class="b-banner">
	<?php echo wp_get_attachment_image( $nha88_image, Setup::IMG_WIDE, false, [ 'class' => 'b-banner-img', 'alt' => '', 'sizes' => '100vw' ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<div class="b-banner-body">
		<div class="fw-container">
			<?php if ( '' !== $nha88_title ) : ?>
				<?php printf( '<%1$s class="b-banner-title">%2$s</%1$s>', esc_html( $nha88_tag ), esc_html( $nha88_title ) ); ?>
			<?php endif; ?>
			<?php if ( '' !== $nha88_text ) : ?>
				<p><?php echo nl2br( esc_html( $nha88_text ) ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $nha88_button['url'] ) && ! empty( $nha88_button['text'] ) ) : ?>
				<a class="btn" href="<?php echo esc_url( $nha88_button['url'] ); ?>"<?php echo '_blank' === ( $nha88_button['target'] ?? '' ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $nha88_button['text'] ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</div>
