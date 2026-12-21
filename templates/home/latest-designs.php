<?php
/**
 * @var array{designs: list<Nha88\Model\Design>} $args
 */

declare(strict_types=1);

use Nha88\Content\PostType\Design;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

if ( ! $args['designs'] ) {
	return;
}
?>
<section class="section section-alt">
	<div class="container">
		<?php Template::partial( 'home/section-head', [ 'eyebrow' => 'Thư viện', 'title' => 'Phương án thiết kế mới', 'link' => (string) get_post_type_archive_link( Design::TYPE ), 'link_text' => 'Toàn bộ thiết kế →' ] ); ?>
		<div class="grid grid-4 keep-2">
			<?php foreach ( $args['designs'] as $nha88_design ) : ?>
				<?php Template::partial( 'card/design', [ 'design' => $nha88_design ] ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
