<?php
/**
 * Khối một loại căn hộ: cột trái tên + các nút, cột phải nội dung của nút đang chọn.
 * Mọi nội dung có sẵn trong HTML; ảnh ở phần đang ẩn chỉ tải khi mở (loading="lazy").
 *
 * @var array{design: Nha88\Model\Design, project: Nha88\Model\Project} $args
 */

declare(strict_types=1);

use Nha88\Content\Taxonomy\Style;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

$nha88_design  = $args['design'];
$nha88_name    = $nha88_design->title();
$nha88_project = $args['project']->name();
$nha88_panels  = []; // [nhãn nút, template, tham số]
$nha88_open    = 0;

foreach ( $nha88_design->styles() as $nha88_i => $nha88_style ) {
	$nha88_panels[] = [ $nha88_style->name, 'gallery', [ 'ids' => $nha88_style->image_ids, 'alt' => $nha88_name . ' ' . $nha88_style->name ] ];

	if ( Style::DEFAULT === $nha88_style->slug ) {
		$nha88_open = $nha88_i;
	}
}

if ( $nha88_design->current_plan_id() || $nha88_design->floor_plan_id() ) {
	$nha88_panels[] = [ 'Mặt bằng', 'plan', [ 'before' => $nha88_design->current_plan_id(), 'after' => $nha88_design->floor_plan_id(), 'name' => $nha88_name ] ];
}

if ( $nha88_design->render_ids() ) {
	$nha88_panels[] = [ '3D', 'gallery', [ 'ids' => $nha88_design->render_ids(), 'alt' => $nha88_name . ' 3D' ] ];
}

if ( $nha88_design->panoramas() ) {
	$nha88_panels[] = [ '360°', 'panorama', [ 'rooms' => $nha88_design->panoramas() ] ];
}

if ( $nha88_design->videos() ) {
	$nha88_panels[] = [ 'Video', 'videos', [ 'videos' => $nha88_design->videos() ] ];
}

foreach ( [ 'Dự toán phần thô' => $nha88_design->rough_estimate(), 'Đồ gỗ' => $nha88_design->wood_estimate() ] as $nha88_label => $nha88_estimate ) {
	if ( $nha88_estimate ) {
		$nha88_panels[] = [ $nha88_label, 'estimate', [ 'title' => $nha88_label, 'estimate' => $nha88_estimate ] ];
	}
}
?>
<section class="unit" data-unit>
	<div class="side">
		<h2><?php echo esc_html( $nha88_name ); ?></h2>
		<p class="of"><?php echo esc_html( $nha88_project ); ?></p>
		<?php if ( $nha88_panels ) : ?>
			<div class="pills">
				<?php foreach ( $nha88_panels as $nha88_i => [ $nha88_label ] ) : ?>
					<button type="button" class="pill" data-show="<?php echo esc_attr( (string) $nha88_i ); ?>" aria-pressed="<?php echo $nha88_i === $nha88_open ? 'true' : 'false'; ?>"><?php echo esc_html( $nha88_label ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<button type="button" class="btn" data-open-form data-design="<?php echo esc_attr( (string) $nha88_design->id() ); ?>" data-unit-name="<?php echo esc_attr( $nha88_name ); ?>" data-project-name="<?php echo esc_attr( $nha88_project ); ?>">Đăng ký thi công</button>
	</div>
	<div class="view">
		<?php foreach ( $nha88_panels as $nha88_i => [ , $nha88_template, $nha88_args ] ) : ?>
			<div data-panel="<?php echo esc_attr( (string) $nha88_i ); ?>"<?php echo $nha88_i === $nha88_open ? '' : ' hidden'; ?>>
				<?php Template::partial( 'project/' . $nha88_template, $nha88_args ); ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>
