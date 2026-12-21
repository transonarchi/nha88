<?php
/**
 * @var array{projects: list<Nha88\Model\Project>} $args
 */

declare(strict_types=1);

use Nha88\Core\Settings;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;
?>
<section class="section">
	<div class="container">
		<div class="cta-band">
			<div class="text">
				<div class="eyebrow" style="color:#e8d4bd">Miễn phí</div>
				<h2><?php echo esc_html( Settings::text( 'cta_title' ) ); ?></h2>
				<p><?php echo esc_html( Settings::text( 'cta_text' ) ); ?></p>
				<?php if ( Settings::lines( 'cta_points' ) ) : ?>
					<ul class="cta-list">
						<?php foreach ( Settings::lines( 'cta_points' ) as $nha88_point ) : ?>
							<li><?php echo esc_html( $nha88_point ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<?php Template::partial( 'form/consult', [ 'variant' => 'home', 'projects' => $args['projects'], 'button' => 'Nhận tư vấn miễn phí' ] ); ?>
		</div>
	</div>
</section>
