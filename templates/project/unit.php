<?php
/**
 * Khối một loại căn hộ. Cột trái: hàng nút Phong cách và hàng nút Xem; cột phải: nội dung đang chọn.
 * Mọi nội dung có sẵn trong HTML; ảnh ở phần đang ẩn chỉ tải khi mở (loading="lazy"). Riêng ảnh 3D đầu tiên của trang tải ngay.
 *
 * @var array{design: Nha88\Model\Design, project: Nha88\Model\Project, first?: bool} $args first = khối đầu trang, ảnh đầu tải ngay
 */

declare(strict_types=1);

use Nha88\Content\Taxonomy\Style;
use Nha88\Frontend\Template;

defined( 'ABSPATH' ) || exit;

$nha88_design   = $args['design'];
$nha88_name     = $nha88_design->title();
$nha88_project  = $args['project']->name();
$nha88_variants = $nha88_design->variants();
$nha88_open     = (int) array_search( Style::DEFAULT, array_column( $nha88_variants, 'slug' ), true ); // không có thì phong cách đầu
$nha88_current  = $nha88_variants[ $nha88_open ] ?? null;
$nha88_parts    = []; // mỗi phương án: danh sách [nhãn nút, template, tham số], chỉ gồm phần có dữ liệu

foreach ( $nha88_variants as $nha88_i => $nha88_variant ) {
	$nha88_alt  = $nha88_name . ' ' . $nha88_variant->name;
	$nha88_note = ', phong cách ' . $nha88_variant->name;

	$nha88_parts[ $nha88_i ] = array_values(
		array_filter(
			[
				$nha88_variant->render_ids ? [ '3D', 'gallery', [ 'ids' => $nha88_variant->render_ids, 'alt' => $nha88_alt, 'eager' => ! empty( $args['first'] ) && $nha88_i === $nha88_open ] ] : null,
				$nha88_variant->plan_id ? [ 'Mặt bằng', 'plan', [ 'before' => $nha88_design->current_plan_id(), 'after' => $nha88_variant->plan_id, 'name' => $nha88_alt ] ] : null,
				$nha88_variant->panoramas ? [ '360°', 'panorama', [ 'rooms' => $nha88_variant->panoramas ] ] : null,
				$nha88_variant->videos ? [ 'Video', 'videos', [ 'videos' => $nha88_variant->videos ] ] : null,
				$nha88_variant->rough ? [ 'Dự toán phần thô', 'estimate', [ 'title' => 'Dự toán phần thô' . $nha88_note, 'estimate' => $nha88_variant->rough ] ] : null,
				$nha88_variant->wood ? [ 'Đồ gỗ', 'estimate', [ 'title' => 'Đồ gỗ' . $nha88_note, 'estimate' => $nha88_variant->wood ] ] : null,
			]
		)
	);
}
?>
<section class="unit fw-with-sidebar fw-sidebar-left" data-unit>
	<div class="side">
		<h2><?php echo esc_html( $nha88_name ); ?></h2>
		<p class="of"><?php echo esc_html( $nha88_project ); ?></p>
		<?php if ( $nha88_variants ) : ?>
			<h3>Phong cách</h3>
			<div class="pills styles">
				<?php foreach ( $nha88_variants as $nha88_i => $nha88_variant ) : ?>
					<button type="button" class="pill" data-variant="<?php echo esc_attr( (string) $nha88_i ); ?>" data-style="<?php echo esc_attr( (string) $nha88_variant->style_id ); ?>" aria-pressed="<?php echo $nha88_i === $nha88_open ? 'true' : 'false'; ?>"><?php echo esc_html( $nha88_variant->name ); ?></button>
				<?php endforeach; ?>
			</div>
			<h3>Xem</h3>
			<?php foreach ( $nha88_parts as $nha88_i => $nha88_list ) : ?>
				<div class="pills" data-parts="<?php echo esc_attr( (string) $nha88_i ); ?>"<?php echo $nha88_i === $nha88_open ? '' : ' hidden'; ?>>
					<?php foreach ( $nha88_list as $nha88_j => [ $nha88_label ] ) : ?>
						<button type="button" class="pill" data-show="<?php echo esc_attr( $nha88_i . '-' . $nha88_j ); ?>" aria-pressed="<?php echo $nha88_i === $nha88_open && 0 === $nha88_j ? 'true' : 'false'; ?>"><?php echo esc_html( $nha88_label ); ?></button>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>
		<button type="button" class="btn" data-open-form data-design="<?php echo esc_attr( (string) $nha88_design->id() ); ?>" data-unit-name="<?php echo esc_attr( $nha88_name ); ?>" data-style="<?php echo esc_attr( (string) ( $nha88_current->style_id ?? '' ) ); ?>" data-style-name="<?php echo esc_attr( $nha88_current->name ?? '' ); ?>" data-project-name="<?php echo esc_attr( $nha88_project ); ?>">Đăng ký thi công</button>
	</div>
	<div class="view">
		<?php foreach ( $nha88_parts as $nha88_i => $nha88_list ) : ?>
			<?php foreach ( $nha88_list as $nha88_j => [ , $nha88_template, $nha88_args ] ) : ?>
				<div data-panel="<?php echo esc_attr( $nha88_i . '-' . $nha88_j ); ?>"<?php echo $nha88_i === $nha88_open && 0 === $nha88_j ? '' : ' hidden'; ?>>
					<?php Template::partial( 'project/' . $nha88_template, $nha88_args ); ?>
				</div>
			<?php endforeach; ?>
		<?php endforeach; ?>
	</div>
</section>
