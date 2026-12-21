<?php
declare(strict_types=1);

use Nha88\Core\Settings;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

$nha88_quotes = Settings::rows( 'testimonials' );

if ( ! $nha88_quotes ) {
	return;
}
?>
<section class="section section-alt">
	<div class="container">
		<?php Template::partial( 'home/section-head', [ 'eyebrow' => 'Khách hàng', 'title' => 'Cư dân nói gì về chúng tôi' ] ); ?>
		<div class="grid grid-3">
			<?php foreach ( $nha88_quotes as $nha88_quote ) : ?>
				<blockquote class="quote">
					<div class="stars" aria-label="5 sao">★★★★★</div>
					<p><?php echo esc_html( (string) ( $nha88_quote['text'] ?? '' ) ); ?></p>
					<footer><b><?php echo esc_html( (string) ( $nha88_quote['name'] ?? '' ) ); ?></b><span><?php echo esc_html( (string) ( $nha88_quote['where'] ?? '' ) ); ?></span></footer>
				</blockquote>
			<?php endforeach; ?>
		</div>
	</div>
</section>
