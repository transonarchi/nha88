<?php
declare(strict_types=1);

use Nha88\Core\Settings;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

$nha88_steps = Settings::rows( 'steps' );

if ( ! $nha88_steps ) {
	return;
}
?>
<section class="section section-alt">
	<div class="container">
		<?php Template::partial( 'home/section-head', [ 'eyebrow' => 'Quy trình', 'title' => count( $nha88_steps ) . ' bước từ bàn giao thô đến dọn vào ở' ] ); ?>
		<div class="steps">
			<?php foreach ( $nha88_steps as $nha88_step ) : ?>
				<div class="step"><h3><?php echo esc_html( (string) ( $nha88_step['title'] ?? '' ) ); ?></h3><p><?php echo esc_html( (string) ( $nha88_step['text'] ?? '' ) ); ?></p></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
