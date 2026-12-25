<?php
/**
 * Khối Call To Action: tiêu đề, nội dung và nút. Chưa nhập đường dẫn (trống hoặc #) thì nút mở popup đặt lịch hẹn.
 *
 * @var array{title?: string, message?: string, button_label?: string, button_link?: string, button_target?: string} $args
 */

declare(strict_types=1);

use Nha88\Core\Settings;

defined( 'ABSPATH' ) || exit;

$nha88_label = trim( (string) ( $args['button_label'] ?? '' ) );
$nha88_link  = trim( (string) ( $args['button_link'] ?? '' ) );
$nha88_popup = in_array( $nha88_link, [ '', '#' ], true );
?>
<div class="b-cta">
	<div>
		<?php if ( ! empty( $args['title'] ) ) : ?>
			<h2><?php echo esc_html( $args['title'] ); ?></h2>
		<?php endif; ?>
		<?php echo wpautop( wp_kses_post( $args['message'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
	<?php if ( '' !== $nha88_label && $nha88_popup && Settings::has_booking() ) : ?>
		<button class="btn" type="button" data-open-form="dat-lich"><?php echo esc_html( $nha88_label ); ?></button>
	<?php elseif ( '' !== $nha88_label && ! $nha88_popup ) : ?>
		<a class="btn" href="<?php echo esc_url( $nha88_link ); ?>"<?php echo '_blank' === ( $args['button_target'] ?? '' ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $nha88_label ); ?></a>
	<?php endif; ?>
</div>
