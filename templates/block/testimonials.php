<?php
/**
 * Khối Testimonials: dải thẻ ý kiến khách, cuộn ngang bằng CSS, không cần JS.
 *
 * @var array{title?: string, testimonials?: list<array<string, mixed>>} $args
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;
?>
<div class="b-quotes">
	<?php if ( ! empty( $args['title'] ) ) : ?>
		<h2><?php echo esc_html( $args['title'] ); ?></h2>
	<?php endif; ?>
	<div class="b-quotes-track" tabindex="0" role="region" aria-label="<?php echo esc_attr( ( $args['title'] ?? '' ) ?: 'Ý kiến khách hàng' ); ?>">
		<?php foreach ( (array) ( $args['testimonials'] ?? [] ) as $nha88_item ) : ?>
			<figure>
				<blockquote><?php echo nl2br( esc_html( $nha88_item['content'] ?? '' ) ); ?></blockquote>
				<figcaption>
					<?php echo wp_get_attachment_image( (int) ( $nha88_item['author_avatar']['attachment_id'] ?? 0 ), 'thumbnail', false, [ 'alt' => '' ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>
						<b><?php echo esc_html( $nha88_item['author_name'] ?? '' ); ?></b>
						<small><?php echo esc_html( $nha88_item['author_job'] ?? '' ); ?></small>
						<?php if ( ! empty( $nha88_item['site_url'] ) ) : ?>
							<small><a href="<?php echo esc_url( $nha88_item['site_url'] ); ?>"><?php echo esc_html( ( $nha88_item['site_name'] ?? '' ) ?: $nha88_item['site_url'] ); ?></a></small>
						<?php endif; ?>
					</span>
				</figcaption>
			</figure>
		<?php endforeach; ?>
	</div>
</div>
