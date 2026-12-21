<?php
/**
 * Cột lọc của thư viện: form GET (chạy cả khi chưa có JS). Chip là link tới URL đã đổi tham số.
 *
 * @var array{filter: Nha88\Query\DesignFilter, projects: list<Nha88\Model\Project>} $args
 */

declare(strict_types=1);

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design;
use Nha88\Content\Taxonomy\Style;
use Nha88\Content\Taxonomy\UnitType;
use Nha88\Model\Design as DesignModel;
use Nha88\Query\TowerSorter;
use Nha88\Repository\DesignIndex;

defined( 'ABSPATH' ) || exit;

$nha88_f      = $args['filter'];
$nha88_styles = get_terms( [ 'taxonomy' => Style::TAXONOMY, 'hide_empty' => true ] );
$nha88_units  = array_filter( UnitType::all(), static fn ( WP_Term $t ): bool => $t->count > 0 );
$nha88_towers = $nha88_f->project ? DesignIndex::towers( $nha88_f->project->id() ) : [];

$nha88_chip = static function ( string $label, string $key, string $value, string $current ) use ( $nha88_f ): void {
	printf(
		'<a class="chip%s" href="%s" rel="nofollow">%s</a>',
		$value === $current ? ' active' : '',
		esc_url( $nha88_f->url( [ $key => $value ] ) ),
		esc_html( $label )
	);
};
?>
<form class="filters" id="filters" method="get" action="<?php echo esc_url( (string) get_post_type_archive_link( Design::TYPE ) ); ?>">
	<?php foreach ( array_diff_key( $nha88_f->params(), [ 'du-an' => 1, 'sap-xep' => 1 ] ) as $nha88_key => $nha88_value ) : ?>
		<input type="hidden" name="<?php echo esc_attr( $nha88_key ); ?>" value="<?php echo esc_attr( $nha88_value ); ?>" data-keep>
	<?php endforeach; ?>

	<div class="filter-group">
		<h4><label for="f-project">Dự án</label></h4>
		<select class="select" id="f-project" name="du-an" data-auto-submit>
			<option value="">Tất cả dự án</option>
			<?php foreach ( $args['projects'] as $nha88_p ) : ?>
				<option value="<?php echo esc_attr( $nha88_p->slug() ); ?>" <?php selected( $nha88_f->project?->id(), $nha88_p->id() ); ?>><?php echo esc_html( $nha88_p->name() ); ?></option>
			<?php endforeach; ?>
		</select>
	</div>

	<?php if ( $nha88_towers ) : ?>
		<div class="filter-group">
			<h4>Tòa</h4>
			<div class="chips">
				<?php $nha88_chip( 'Tất cả', 'toa', '', null === $nha88_f->tower ? '' : TowerSorter::to_param( $nha88_f->tower ) ); ?>
				<?php foreach ( $nha88_towers as $nha88_t ) : ?>
					<?php $nha88_chip( '' === $nha88_t ? DesignModel::OTHER_TOWER : $nha88_t, 'toa', TowerSorter::to_param( $nha88_t ), null === $nha88_f->tower ? '' : TowerSorter::to_param( $nha88_f->tower ) ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( is_array( $nha88_styles ) && $nha88_styles ) : ?>
		<div class="filter-group">
			<h4>Phong cách</h4>
			<div class="chips">
				<?php $nha88_chip( 'Tất cả', 'phong-cach', '', $nha88_f->style ); ?>
				<?php foreach ( $nha88_styles as $nha88_s ) : ?>
					<?php $nha88_chip( $nha88_s->name, 'phong-cach', $nha88_s->slug, $nha88_f->style ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $nha88_units ) : ?>
		<div class="filter-group">
			<h4>Loại căn</h4>
			<div class="chips">
				<?php $nha88_chip( 'Tất cả', 'loai-can', '', $nha88_f->unit ); ?>
				<?php foreach ( $nha88_units as $nha88_u ) : ?>
					<?php $nha88_chip( $nha88_u->name, 'loai-can', $nha88_u->slug, $nha88_f->unit ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<div class="filter-group">
		<h4>Hình ảnh</h4>
		<div class="chips">
			<?php $nha88_chip( 'Tất cả', 'loai', '', $nha88_f->kind ); ?>
			<?php $nha88_chip( 'Phương án mẫu', 'loai', Meta::LOAI_MAU, $nha88_f->kind ); ?>
			<?php $nha88_chip( 'Ảnh thực tế', 'loai', Meta::LOAI_THUC_TE, $nha88_f->kind ); ?>
		</div>
	</div>

	<div class="filter-group">
		<noscript><button class="btn btn-primary btn-sm btn-block" type="submit" style="margin-bottom:8px">Lọc</button></noscript>
		<a class="btn btn-outline btn-sm btn-block" href="<?php echo esc_url( (string) get_post_type_archive_link( Design::TYPE ) ); ?>">Xóa bộ lọc</a>
	</div>
</form>
