<?php
/**
 * Ô tìm, lưới dự án và phân trang. home.js tải lại phần [data-results] khi gõ hoặc sang trang.
 *
 * Trong page builder: `url` là link của trang chứa khối, `block` để không in H1 và khung trang chủ.
 *
 * @var array{keyword: string, page: Nha88\Support\Page<Nha88\Model\Project>, url?: string, block?: bool} $args
 */

declare(strict_types=1);

use Nha88\Core\Settings;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

$nha88_url = ( $args['url'] ?? '' ) ?: home_url( '/' );
?>
<div class="<?php echo empty( $args['block'] ) ? 'fw-container home-projects' : 'b-projects'; ?>">
	<?php if ( empty( $args['block'] ) ) : ?>
		<h1 class="sr-only"><?php echo esc_html( Settings::text( 'company_name' ) ?: get_bloginfo( 'name' ) ); ?></h1>
	<?php endif; ?>
	<form class="search" role="search" action="<?php echo esc_url( $nha88_url ); ?>">
		<label class="sr-only" for="tim">Tìm dự án</label>
		<input class="input" id="tim" name="tim" type="search" value="<?php echo esc_attr( $args['keyword'] ); ?>" placeholder="Gõ tên dự án để tìm, ví dụ: S1.03" autocomplete="off" maxlength="100">
	</form>
	<p class="muted count" aria-live="polite"><?php echo esc_html( $args['page']->found . ' dự án' . ( '' !== $args['keyword'] ? ' phù hợp' : '' ) ); ?></p>
	<div data-results>
		<?php if ( $args['page']->items ) : ?>
			<div class="projects fw-grid fw-grid-2 fw-grid-sm-3">
				<?php foreach ( $args['page']->items as $nha88_project ) : ?>
					<?php Template::partial( 'card/project', [ 'project' => $nha88_project ] ); ?>
				<?php endforeach; ?>
			</div>
		<?php elseif ( '' !== $args['keyword'] ) : ?>
			<p class="empty">Không tìm thấy dự án nào. Anh/chị thử gõ tên khác.</p>
		<?php else : ?>
			<p class="empty">Chưa có dự án nào.</p>
		<?php endif; ?>
		<?php Template::partial( 'layout/pagination', [ 'page' => $args['page'], 'url' => $nha88_url, 'query' => [ 'tim' => $args['keyword'] ] ] ); ?>
	</div>
</div>
