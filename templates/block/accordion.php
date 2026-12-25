<?php
/**
 * Khối Accordion (hỏi đáp): dùng <details> của trình duyệt, không cần JS.
 *
 * @var array{tabs?: list<array{tab_title?: string, tab_content?: string}>} $args
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;
?>
<div class="b-accordion">
	<?php foreach ( (array) ( $args['tabs'] ?? [] ) as $nha88_tab ) : ?>
		<details>
			<summary><?php echo esc_html( $nha88_tab['tab_title'] ?? '' ); ?></summary>
			<?php echo wpautop( wp_kses_post( do_shortcode( $nha88_tab['tab_content'] ?? '' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</details>
	<?php endforeach; ?>
</div>
