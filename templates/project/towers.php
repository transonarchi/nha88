<?php
/**
 * Tab tòa + lọc loại căn + lưới thiết kế.
 *
 * @var array{project: Nha88\Model\Project, groups: array<string, list<Nha88\Model\Design>>, active: string} $args
 */

declare(strict_types=1);

use Nha88\Content\Taxonomy\UnitType;
use Nha88\Frontend\Template;
use Nha88\Model\Design;
use Nha88\Query\TowerSorter;

defined( 'ABSPATH' ) || exit;

$nha88_p      = $args['project'];
$nha88_active = $args['active'];
$nha88_label  = static fn ( string $tower ): string => '' === $tower ? Design::OTHER_TOWER : 'Tòa ' . $tower;

// Loại căn có trong tòa đang chọn (theo thứ tự chuẩn) — JS dựng lại khi đổi tab.
$nha88_units = [];
foreach ( $args['groups'][ $nha88_active ] ?? [] as $nha88_d ) {
	if ( $nha88_d->unit_type() ) {
		$nha88_units[ $nha88_d->unit_type_slug() ] = $nha88_d->unit_type();
	}
}
$nha88_units = UnitType::sort( array_values( $nha88_units ) );
$nha88_order = array_map( static fn ( WP_Term $t ): string => $t->slug, UnitType::all() );
$nha88_count = count( $args['groups'][ $nha88_active ] ?? [] );
?>
<section class="section" style="padding-top:48px">
	<div class="container" data-towers data-project-name="<?php echo esc_attr( $nha88_p->name() ); ?>" data-project-id="<?php echo esc_attr( (string) $nha88_p->id() ); ?>" data-unit-order="<?php echo esc_attr( implode( ',', $nha88_order ) ); ?>">
		<div class="section-head" style="margin-bottom:12px">
			<div><div class="eyebrow">Thiết kế theo tòa</div><h2>Chọn tòa của bạn</h2></div>
		</div>

		<?php if ( ! $args['groups'] ) : ?>
			<div class="empty">Dự án này đang cập nhật phương án thiết kế.</div>
		<?php else : ?>
			<div class="tabs" role="tablist">
				<?php foreach ( $args['groups'] as $nha88_tower => $nha88_designs ) : ?>
					<?php $nha88_tower = (string) $nha88_tower; ?>
					<a class="tab<?php echo $nha88_tower === $nha88_active ? ' active' : ''; ?>" role="tab" aria-selected="<?php echo $nha88_tower === $nha88_active ? 'true' : 'false'; ?>" href="<?php echo esc_url( $nha88_p->url( TowerSorter::to_param( $nha88_tower ) ) ); ?>" data-toa="<?php echo esc_attr( $nha88_tower ); ?>" data-label="<?php echo esc_attr( $nha88_label( $nha88_tower ) ); ?>"><?php echo esc_html( $nha88_label( $nha88_tower ) ); ?><span class="count"><?php echo esc_html( (string) count( $nha88_designs ) ); ?></span></a>
				<?php endforeach; ?>
			</div>
			<div class="toolbar">
				<h3 style="margin:0;font-size:18px" data-tower-title><?php echo esc_html( $nha88_label( $nha88_active ) . ' · ' . $nha88_count . ' phương án' ); ?></h3>
				<div class="chips" data-bed-chips>
					<?php if ( count( $nha88_units ) > 1 ) : ?>
						<button class="chip active" type="button" data-bed="">Tất cả</button>
						<?php foreach ( $nha88_units as $nha88_unit ) : ?>
							<button class="chip" type="button" data-bed="<?php echo esc_attr( $nha88_unit->slug ); ?>" data-label="<?php echo esc_attr( $nha88_unit->name ); ?>"><?php echo esc_html( $nha88_unit->name ); ?></button>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</div>
			<div class="grid grid-3 keep-2" data-tower-grid>
				<?php foreach ( $args['groups'] as $nha88_tower => $nha88_designs ) : ?>
					<?php foreach ( $nha88_designs as $nha88_design ) : ?>
						<?php Template::partial( 'card/design', [ 'design' => $nha88_design, 'hide_project' => true, 'hidden' => (string) $nha88_tower !== $nha88_active ] ); ?>
					<?php endforeach; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="notice-box">
			<div><h3>Chưa thấy căn của bạn?</h3><p>Gửi mã căn, chúng tôi gửi phương án phù hợp mặt bằng trong 24 giờ.</p></div>
			<button class="btn btn-primary" type="button" data-open-form data-context="<?php echo esc_attr( $nha88_p->name() . ( $args['groups'] ? ' – ' . $nha88_label( $nha88_active ) : '' ) ); ?>" data-notice-btn>Gửi mã căn</button>
		</div>
	</div>
</section>
