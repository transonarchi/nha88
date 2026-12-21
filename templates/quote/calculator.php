<?php
/**
 * @var array{finder: list<array{id:int, name:string, url:string, towers:list<string>}>, packages: list<array<string, mixed>>} $args
 */

declare(strict_types=1);

use Nha88\Core\Settings;
use Nha88\Frontend\Template;
use Nha88\Support\Money;

defined( 'ABSPATH' ) || exit;

$nha88_packages = array_values( array_filter( $args['packages'], static fn ( array $p ): bool => (float) ( $p['min'] ?? 0 ) > 0 ) );
$nha88_default  = min( 2, max( 0, count( $nha88_packages ) - 1 ) );
?>
<div class="panel" data-quote>
	<h2>1. Thông tin căn hộ</h2>
	<div class="form-row">
		<label class="field"><span>Dự án</span>
			<select class="select" data-quote-project>
				<option value="">Chọn dự án</option>
				<?php foreach ( $args['finder'] as $nha88_p ) : ?>
					<option value="<?php echo esc_attr( (string) $nha88_p['id'] ); ?>"><?php echo esc_html( $nha88_p['name'] ); ?></option>
				<?php endforeach; ?>
				<option value="khac">Dự án khác</option>
			</select>
		</label>
		<label class="field"><span>Tòa</span><select class="select" data-quote-tower><option value="">Chọn tòa</option></select></label>
	</div>
	<label class="field"><span>Diện tích thông thủy (m²)</span><input class="input" type="number" min="20" max="300" step="0.1" value="65" inputmode="decimal" data-quote-area></label>

	<h2 style="margin-top:24px">2. Chọn gói</h2>
	<?php if ( $nha88_packages ) : ?>
		<div class="pkg-list">
			<?php foreach ( $nha88_packages as $nha88_i => $nha88_pkg ) : ?>
				<label class="pkg">
					<input type="radio" name="pkg" value="<?php echo esc_attr( (string) $nha88_i ); ?>" data-min="<?php echo esc_attr( (string) (float) $nha88_pkg['min'] ); ?>" data-max="<?php echo esc_attr( (string) (float) ( $nha88_pkg['max'] ?? $nha88_pkg['min'] ) ); ?>" data-name="<?php echo esc_attr( (string) ( $nha88_pkg['name'] ?? '' ) ); ?>" <?php checked( $nha88_i, $nha88_default ); ?>>
					<span><b><?php echo esc_html( (string) ( $nha88_pkg['name'] ?? '' ) ); ?></b><small><?php echo esc_html( (string) ( $nha88_pkg['note'] ?? '' ) ); ?></small></span>
					<em><?php echo esc_html( Money::unit( (float) $nha88_pkg['min'] ) . ' – ' . Money::unit( (float) ( $nha88_pkg['max'] ?? $nha88_pkg['min'] ) ) . '/m²' ); ?></em>
				</label>
			<?php endforeach; ?>
		</div>
	<?php else : ?>
		<p class="muted">Chưa có gói báo giá. Nhập các gói ở Cài đặt theme &gt; Báo giá.</p>
	<?php endif; ?>
	<p class="form-note"><?php echo esc_html( Settings::text( 'quote_note' ) ); ?></p>
	<?php Template::json( 'nha88-finder', $args['finder'] ); ?>
</div>
