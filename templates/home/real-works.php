<?php
/**
 * @var array{designs: list<Nha88\Model\Design>} $args
 */

declare(strict_types=1);

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

if ( ! $args['designs'] ) {
	return;
}
?>
<section class="section">
	<div class="container">
		<?php Template::partial( 'home/section-head', [ 'eyebrow' => 'Đã bàn giao', 'title' => 'Công trình thực tế', 'desc' => 'Ảnh chụp sau thi công, giống phối cảnh 3D đến từng chi tiết.', 'link' => add_query_arg( 'loai', Meta::LOAI_THUC_TE, (string) get_post_type_archive_link( Design::TYPE ) ) ] ); ?>
		<div class="grid grid-3">
			<?php foreach ( $args['designs'] as $nha88_design ) : ?>
				<?php Template::partial( 'card/design', [ 'design' => $nha88_design ] ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
