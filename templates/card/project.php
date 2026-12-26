<?php
/**
 * @var array{project: Nha88\Model\Project} $args
 */

declare(strict_types=1);

use Nha88\Core\Setup;

defined( 'ABSPATH' ) || exit;

$nha88_project = $args['project'];
?>
<a class="project" href="<?php echo esc_url( $nha88_project->url() ); ?>">
	<span class="ph"><?php echo wp_get_attachment_image( $nha88_project->image_id(), Setup::IMG_CARD, false, [ 'alt' => '', 'sizes' => '(max-width: 767px) 50vw, (max-width: 1420px) 400px, 29vw' ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
	<span class="name"><?php echo esc_html( $nha88_project->name() ); ?></span>
</a>
