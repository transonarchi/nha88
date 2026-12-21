<?php
/**
 * Cột phải dính khi cuộn: thông tin căn + nút báo giá / Zalo.
 *
 * @var array{design: Nha88\Model\Design} $args
 */

declare(strict_types=1);

use Nha88\Core\Settings;
use Nha88\Query\TowerSorter;

defined( 'ABSPATH' ) || exit;

$nha88_d       = $args['design'];
$nha88_project = $nha88_d->project();
$nha88_style   = $nha88_d->style();
$nha88_unit    = trim( $nha88_d->unit_type_label() . ( '' !== $nha88_d->area_label() ? ' · ' . $nha88_d->area_label() : '' ), ' ·' );

$nha88_link = static fn ( string $url, string $text ): string => '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';

$nha88_rows = [];
if ( $nha88_project ) {
	$nha88_rows['Dự án'] = $nha88_link( $nha88_project->url(), $nha88_project->name() );
	$nha88_rows['Tòa']   = $nha88_link( $nha88_project->url( TowerSorter::to_param( $nha88_d->tower() ) ), $nha88_d->tower_label() );
}
if ( '' !== $nha88_d->unit_code() ) {
	$nha88_rows['Mã căn'] = esc_html( $nha88_d->unit_code() );
}
if ( '' !== $nha88_unit ) {
	$nha88_rows['Loại căn'] = esc_html( $nha88_unit );
}
if ( $nha88_style ) {
	$nha88_rows['Phong cách'] = $nha88_link( (string) get_term_link( $nha88_style ), $nha88_style->name );
}
$nha88_rows['Hình ảnh'] = esc_html( $nha88_d->kind_label() );

$nha88_context = $nha88_d->title() . ( $nha88_project ? ' – ' . $nha88_project->name() . ', tòa ' . $nha88_d->tower_label() : '' );
$nha88_unit_text = trim( $nha88_d->tower() . ( '' !== $nha88_d->unit_code() ? ' - ' . $nha88_d->unit_code() : '' ), ' -' );
?>
<aside class="aside-card" data-design-id="<?php echo esc_attr( (string) $nha88_d->id() ); ?>" data-project-id="<?php echo esc_attr( (string) $nha88_d->project_id() ); ?>" data-unit="<?php echo esc_attr( $nha88_unit_text ); ?>">
	<h1><?php echo esc_html( $nha88_d->title() ); ?></h1>
	<table class="spec-table">
		<tbody>
			<?php foreach ( $nha88_rows as $nha88_label => $nha88_html ) : ?>
				<tr><th scope="row"><?php echo esc_html( $nha88_label ); ?></th><td><?php echo $nha88_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- đã escape khi tạo. ?></td></tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php if ( '' !== $nha88_d->budget() ) : ?>
		<div class="budget"><span>Ngân sách tham khảo (thi công trọn gói)</span><b><?php echo esc_html( $nha88_d->budget() ); ?></b></div>
	<?php endif; ?>
	<div class="aside-actions">
		<button class="btn btn-primary btn-block" type="button" data-open-form data-context="<?php echo esc_attr( $nha88_context ); ?>">Nhận báo giá cho căn của tôi</button>
		<?php if ( '' !== Settings::zalo_url() ) : ?>
			<a class="btn btn-zalo btn-block" href="<?php echo esc_url( Settings::zalo_url() ); ?>" target="_blank" rel="noopener">Chat Zalo với kiến trúc sư</a>
		<?php endif; ?>
	</div>
	<p class="form-note" style="text-align:center">Phương án được hiệu chỉnh miễn phí theo nhu cầu gia đình.</p>
</aside>
