<?php
/**
 * @var array{finder: list<array{id:int, name:string, url:string, towers:list<string>}>, fallback_image: ?Nha88\Model\Design} $args
 */

declare(strict_types=1);

use Nha88\Core\Settings;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

$nha88_image = (int) Settings::get( 'hero_image' ) ?: ( $args['fallback_image']?->cover_id() ?? 0 );
$nha88_stats = Settings::rows( 'stats' );
?>
<section class="hero">
	<div class="hero-bg ph"><?php Template::image( $nha88_image, 'full', '', [ 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw' ] ); ?></div>
	<div class="container">
		<div class="hero-eyebrow"><?php echo esc_html( Settings::text( 'hero_eyebrow' ) ); ?></div>
		<h1><?php echo esc_html( Settings::text( 'hero_title' ) ); ?></h1>
		<p class="lead"><?php echo esc_html( Settings::text( 'hero_lead' ) ); ?></p>
		<?php if ( $args['finder'] ) : ?>
			<form class="finder" id="finder" action="<?php echo esc_url( (string) get_post_type_archive_link( Nha88\Content\PostType\Project::TYPE ) ); ?>">
				<div><label for="finder-project">Dự án</label>
					<select class="select" id="finder-project" required>
						<option value="">Chọn dự án của bạn</option>
						<?php foreach ( $args['finder'] as $nha88_p ) : ?>
							<option value="<?php echo esc_attr( (string) $nha88_p['id'] ); ?>"><?php echo esc_html( $nha88_p['name'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div><label for="finder-toa">Tòa</label><select class="select" id="finder-toa" disabled><option value="">Tất cả các tòa</option></select></div>
				<button class="btn btn-primary" type="submit">Xem thiết kế</button>
			</form>
			<?php Template::json( 'nha88-finder', $args['finder'] ); ?>
		<?php endif; ?>
		<?php if ( $nha88_stats ) : ?>
			<div class="hero-stats">
				<?php foreach ( $nha88_stats as $nha88_stat ) : ?>
					<div><b><?php echo esc_html( (string) ( $nha88_stat['number'] ?? '' ) ); ?></b><span><?php echo esc_html( (string) ( $nha88_stat['label'] ?? '' ) ); ?></span></div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
