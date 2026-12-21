<?php
/**
 * @var array{projects: list<Nha88\Model\Project>, styles: list<WP_Term>} $args
 */

declare(strict_types=1);

use Nha88\Content\PostType\Design;
use Nha88\Core\Settings;
use Nha88\Frontend\Menu;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

$nha88_quote = Menu::quote_page_url();
?>
<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div>
				<?php Template::partial( 'layout/logo' ); ?>
				<p style="margin-top:16px"><?php echo esc_html( Settings::text( 'footer_about' ) ); ?></p>
			</div>
			<?php if ( $args['projects'] ) : ?>
				<div>
					<h4>Dự án</h4>
					<ul>
						<?php foreach ( array_slice( $args['projects'], 0, 6 ) as $nha88_project ) : ?>
							<li><a href="<?php echo esc_url( $nha88_project->url() ); ?>"><?php echo esc_html( $nha88_project->name() ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
			<?php if ( $args['styles'] ) : ?>
				<div>
					<h4>Phong cách</h4>
					<ul>
						<?php foreach ( $args['styles'] as $nha88_style ) : ?>
							<li><a href="<?php echo esc_url( (string) get_term_link( $nha88_style ) ); ?>"><?php echo esc_html( $nha88_style->name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
			<div>
				<h4>Liên hệ</h4>
				<ul>
					<?php if ( '' !== Settings::text( 'address' ) ) : ?>
						<li><?php echo esc_html( Settings::text( 'address' ) ); ?></li>
					<?php endif; ?>
					<?php if ( '' !== Settings::text( 'hotline' ) ) : ?>
						<li>Hotline: <a href="<?php echo esc_url( Settings::phone_href() ); ?>"><b style="color:#fff"><?php echo esc_html( Settings::text( 'hotline' ) ); ?></b></a></li>
					<?php endif; ?>
					<?php if ( '' !== Settings::text( 'email' ) ) : ?>
						<li>Email: <a href="mailto:<?php echo esc_attr( antispambot( Settings::text( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( Settings::text( 'email' ) ) ); ?></a></li>
					<?php endif; ?>
					<li><a href="<?php echo esc_url( $nha88_quote ? $nha88_quote . '#lien-he' : (string) get_post_type_archive_link( Design::TYPE ) ); ?>">Gửi yêu cầu báo giá →</a></li>
				</ul>
			</div>
		</div>
		<div class="footer-bottom">
			<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( Settings::text( 'brand_name' ) ?: get_bloginfo( 'name' ) ); ?>.</span>
			<span>
				<?php if ( '' !== Settings::text( 'facebook' ) ) : ?><a href="<?php echo esc_url( Settings::text( 'facebook' ) ); ?>" target="_blank" rel="noopener">Facebook</a><?php endif; ?>
				<?php if ( '' !== Settings::text( 'youtube' ) ) : ?> · <a href="<?php echo esc_url( Settings::text( 'youtube' ) ); ?>" target="_blank" rel="noopener">YouTube</a><?php endif; ?>
			</span>
		</div>
	</div>
</footer>
