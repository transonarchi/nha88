<?php
/**
 * Form tư vấn dùng chung. Gửi bằng JS tới REST nha88/v1/leads (main.js).
 *
 * @var array{
 *   variant?: 'modal'|'home'|'compact'|'quote',
 *   projects?: list<Nha88\Model\Project>,
 *   project_id?: int,
 *   design_id?: int,
 *   unit?: string,
 *   button?: string,
 * } $args
 */

declare(strict_types=1);

use Nha88\Core\Settings;

defined( 'ABSPATH' ) || exit;

$nha88_variant = $args['variant'] ?? 'modal';
$nha88_full    = in_array( $nha88_variant, [ 'modal', 'home' ], true );
$nha88_project = (int) ( $args['project_id'] ?? 0 );
$nha88_uid     = wp_unique_id( 'lead-' );
?>
<form class="consult-form" data-form="<?php echo esc_attr( $nha88_variant ); ?>" novalidate>
	<div class="form-body">
		<label class="field"><span>Họ tên</span><input class="input" name="name" autocomplete="name" maxlength="100" placeholder="Nguyễn Văn A"></label>
		<label class="field"><span>Số điện thoại *</span><input class="input" name="phone" type="tel" inputmode="tel" autocomplete="tel" required maxlength="20" placeholder="09xx xxx xxx"></label>
		<?php if ( $nha88_full ) : ?>
			<div class="form-row">
				<label class="field"><span>Dự án</span>
					<select class="select" name="project_id">
						<option value="">Chọn dự án</option>
						<?php foreach ( $args['projects'] ?? [] as $nha88_p ) : ?>
							<option value="<?php echo esc_attr( (string) $nha88_p->id() ); ?>" <?php selected( $nha88_p->id(), $nha88_project ); ?>><?php echo esc_html( $nha88_p->name() ); ?></option>
						<?php endforeach; ?>
						<option value="khac">Dự án khác</option>
					</select>
				</label>
				<label class="field"><span>Tòa / mã căn</span><input class="input" name="unit" maxlength="100" placeholder="VD: S1.03 - 1208" value="<?php echo esc_attr( $args['unit'] ?? '' ); ?>"></label>
			</div>
		<?php else : ?>
			<input type="hidden" name="project_id" value="<?php echo esc_attr( $nha88_project ? (string) $nha88_project : '' ); ?>">
			<input type="hidden" name="unit" value="<?php echo esc_attr( $args['unit'] ?? '' ); ?>">
		<?php endif; ?>
		<input type="hidden" name="design_id" value="<?php echo esc_attr( (string) ( $args['design_id'] ?? '' ) ); ?>">
		<input type="hidden" name="context">
		<input type="hidden" name="estimate">
		<div class="hp-field" aria-hidden="true">
			<label for="<?php echo esc_attr( $nha88_uid ); ?>">Website</label>
			<input id="<?php echo esc_attr( $nha88_uid ); ?>" name="website" tabindex="-1" autocomplete="off">
		</div>
		<button class="btn btn-primary btn-block" type="submit"><?php echo esc_html( $args['button'] ?? 'Gửi yêu cầu' ); ?></button>
		<p class="form-error" role="alert" hidden></p>
		<p class="form-note">Thông tin chỉ dùng để tư vấn, không chia sẻ cho bên thứ ba.</p>
	</div>
	<div class="form-success" role="status"><?php echo esc_html( Settings::text( 'form_success' ) ); ?></div>
</form>
