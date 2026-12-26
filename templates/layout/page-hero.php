<?php
/**
 * Tiêu đề trang con: breadcrumb + H1 + mô tả.
 *
 * @var array{title: string, desc?: string} $args
 */

declare(strict_types=1);

use Nha88\Frontend\Breadcrumbs;

defined( 'ABSPATH' ) || exit;
?>
<section class="page-hero">
	<div class="fw-container">
		<?php Breadcrumbs::print(); ?>
		<h1><?php echo esc_html( $args['title'] ); ?></h1>
		<?php if ( ! empty( $args['desc'] ) ) : ?>
			<p><?php echo esc_html( $args['desc'] ); ?></p>
		<?php endif; ?>
	</div>
</section>
