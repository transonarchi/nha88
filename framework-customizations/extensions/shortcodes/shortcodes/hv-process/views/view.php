<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode [hv_process] — Quy trình (như nhadepshouse.com)
 *
 * Cấu trúc:
 *   section.hv-proc
 *     .hv-proc__head        : tiêu đề + mô tả ngắn
 *     .hv-proc__tabs        : nút chuyển "Danh sách" / "Sơ đồ luồng" — CHỈ hiện dưới 992px
 *     #…-list  .hv-proc__list : danh sách theo giai đoạn (số lớn + tên bước, kẻ ngang phân cách) — chỉ dưới 992px
 *     #…-flow  .hv-proc__flow : sơ đồ uốn khúc
 *        - Desktop ≥ 992px: luôn hiện, rộng theo khối.
 *        - Dưới 992px: nằm trong khung có viền, giữ bề ngang tối thiểu như desktop và vuốt ngang để xem (như mẫu).
 *        ol.hv-proc__row (start = số bước đầu hàng): hàng chẵn có --rev, CSS đảo chiều hiển thị (direction: rtl)
 *        nhưng DOM vẫn đúng thứ tự. li.hv-proc__turn: đường cong nối xuống hàng sau.
 *
 * scripts.js chỉ lo chuyển tab (role="tablist", phím ← →). Không JS: hiện panel mặc định, bỏ qua nút.
 *
 * @var array $atts
 */

$steps_raw = ! empty( $atts['steps'] ) && is_array( $atts['steps'] ) ? $atts['steps'] : array();

/* Lọc bước trống, chia nhóm theo giai đoạn */
$steps    = array();
$groups   = array(); // [ [ 'no' => 1, 'name' => '...', 'steps' => [ index… ] ], … ]
$phase_no = 0;
foreach ( $steps_raw as $s ) {
	$title = isset( $s['title'] ) ? trim( (string) $s['title'] ) : '';
	if ( '' === $title ) {
		continue;
	}
	$phase_name = isset( $s['phase'] ) ? trim( (string) $s['phase'] ) : '';
	if ( '' !== $phase_name || ! $groups ) {
		// Bước đầu tiên không ghi giai đoạn → nhóm không tiêu đề (name rỗng)
		if ( '' !== $phase_name ) {
			$phase_no++;
		}
		$groups[] = array(
			'no'    => $phase_no,
			'name'  => $phase_name,
			'steps' => array(),
		);
	}
	$steps[] = $title;
	$groups[ count( $groups ) - 1 ]['steps'][] = count( $steps ) - 1;
}

if ( ! $steps ) {
	if ( current_user_can( 'edit_posts' ) ) {
		echo '<p class="text-warning small">' . esc_html__( '[Quy trình] Chưa có bước nào.', 'homeviet' ) . '</p>';
	}
	return;
}

$title     = isset( $atts['title'] ) ? trim( (string) $atts['title'] ) : '';
$subtitle  = isset( $atts['subtitle'] ) ? trim( (string) $atts['subtitle'] ) : '';
$title_tag = isset( $atts['title_tag'] ) && in_array( $atts['title_tag'], array( 'h2', 'h3', 'p' ), true ) ? $atts['title_tag'] : 'h2';
$cols      = isset( $atts['cols'] ) && in_array( (string) $atts['cols'], array( '3', '4', '5', '6' ), true ) ? (int) $atts['cols'] : 4;
$scheme    = isset( $atts['scheme'] ) && 'transparent' === $atts['scheme'] ? 'transparent' : 'dark'; // giá trị cũ 'red' cũng về 'dark'
$m_default = isset( $atts['mobile_view'] ) && 'flow' === $atts['mobile_view'] ? 'flow' : 'list';
$total     = count( $steps );
$rows      = array_chunk( range( 0, $total - 1 ), $cols );
$row_count = count( $rows );
$pad       = $total >= 10 ? 2 : 1; // danh sách: 01, 02… khi có từ 10 bước

static $hv_proc_instance = 0;
$hv_proc_instance++;
$uid = 'hv-proc-' . $hv_proc_instance;
?>
<section class="hv-proc hv-proc--<?php echo esc_attr( $scheme ); ?>" id="<?php echo esc_attr( $uid ); ?>" style="--hv-proc-cols:<?php echo (int) $cols; ?>;"<?php echo '' !== $title ? ' aria-labelledby="' . esc_attr( $uid ) . '-title"' : ''; ?>>
	<div class="hv-proc__inner">

		<?php if ( '' !== $title || '' !== $subtitle ) : ?>
			<div class="hv-proc__head text-center">
				<?php if ( '' !== $title ) : ?>
					<<?php echo $title_tag; // whitelist h2|h3|p ?> id="<?php echo esc_attr( $uid ); ?>-title" class="hv-proc__title"><?php echo nl2br( esc_html( $title ) ); ?></<?php echo $title_tag; ?>>
				<?php endif; ?>
				<?php if ( '' !== $subtitle ) : ?>
					<p class="hv-proc__subtitle mx-auto mb-0"><?php echo nl2br( esc_html( $subtitle ) ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<!-- Nút chuyển chế độ xem (chỉ hiện dưới 992px) -->
		<div class="hv-proc__tabs d-flex mx-auto" role="tablist" aria-label="<?php esc_attr_e( 'Chế độ xem quy trình', 'homeviet' ); ?>">
			<?php
			foreach ( array(
				'list' => __( 'Danh sách', 'homeviet' ),
				'flow' => __( 'Sơ đồ luồng', 'homeviet' ),
			) as $key => $label ) :
				$active = $key === $m_default;
				?>
				<button type="button" class="hv-proc__tab flex-fill<?php echo $active ? ' is-active' : ''; ?>" role="tab"
					id="<?php echo esc_attr( $uid . '-tab-' . $key ); ?>"
					aria-controls="<?php echo esc_attr( $uid . '-' . $key ); ?>"
					aria-selected="<?php echo $active ? 'true' : 'false'; ?>"
					tabindex="<?php echo $active ? '0' : '-1'; ?>"
					data-view="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></button>
			<?php endforeach; ?>
		</div>

		<!-- ===== Danh sách theo giai đoạn (chỉ dưới 992px) ===== -->
		<div class="hv-proc__panel hv-proc__list<?php echo 'list' === $m_default ? ' is-active' : ''; ?>" id="<?php echo esc_attr( $uid ); ?>-list" role="tabpanel" aria-labelledby="<?php echo esc_attr( $uid ); ?>-tab-list">
			<?php foreach ( $groups as $group ) : ?>
				<div class="hv-proc__group">
					<?php if ( '' !== $group['name'] ) : ?>
						<p class="hv-proc__group-head d-flex align-items-center flex-wrap mb-0">
							<span class="hv-proc__group-no"><?php echo esc_html( sprintf( /* translators: %s: 01, 02… */ __( 'Giai đoạn %s', 'homeviet' ), str_pad( (string) $group['no'], 2, '0', STR_PAD_LEFT ) ) ); ?></span>
							<span class="hv-proc__group-sep" aria-hidden="true"></span>
							<span class="hv-proc__group-name"><?php echo esc_html( $group['name'] ); ?></span>
						</p>
					<?php endif; ?>
					<ol class="hv-proc__items list-unstyled mb-0" start="<?php echo (int) ( $group['steps'][0] + 1 ); ?>">
						<?php foreach ( $group['steps'] as $i ) : ?>
							<li class="hv-proc__item d-flex align-items-start">
								<span class="hv-proc__item-no" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $i + 1 ), $pad, '0', STR_PAD_LEFT ) ); ?></span>
								<span class="hv-proc__item-text"><?php echo esc_html( preg_replace( '/\s+/u', ' ', $steps[ $i ] ) ); ?></span>
							</li>
						<?php endforeach; ?>
					</ol>
				</div>
			<?php endforeach; ?>
		</div>

		<!-- ===== Sơ đồ uốn khúc (desktop luôn hiện; dưới 992px là tab "Sơ đồ luồng", vuốt ngang) ===== -->
		<div class="hv-proc__panel hv-proc__flow<?php echo 'flow' === $m_default ? ' is-active' : ''; ?>" id="<?php echo esc_attr( $uid ); ?>-flow" role="tabpanel" aria-labelledby="<?php echo esc_attr( $uid ); ?>-tab-flow">
			<div class="hv-proc__scroller" tabindex="0" aria-label="<?php esc_attr_e( 'Sơ đồ quy trình, vuốt ngang để xem hết', 'homeviet' ); ?>">
				<div class="hv-proc__rows">
					<?php
					foreach ( $rows as $r => $row ) :
						$is_rev  = 1 === $r % 2;               // hàng thứ 2, 4… chạy phải → trái
						$is_last = $r === $row_count - 1;
						$row_n   = count( $row );
						?>
						<ol class="hv-proc__row list-unstyled<?php echo $is_rev ? ' hv-proc__row--rev' : ''; ?>" start="<?php echo (int) ( $row[0] + 1 ); ?>">
							<?php foreach ( $row as $k => $i ) : ?>
								<li class="hv-proc__step<?php echo $k === $row_n - 1 ? ' hv-proc__step--row-end' : ''; ?>">
									<span class="hv-proc__num" aria-hidden="true"><?php echo (int) ( $i + 1 ); ?></span>
									<span class="hv-proc__dot" aria-hidden="true"></span>
									<span class="hv-proc__text"><?php echo nl2br( esc_html( $steps[ $i ] ) ); ?></span>
								</li>
							<?php endforeach; ?>
							<?php if ( ! $is_last ) : ?>
								<li class="hv-proc__turn" aria-hidden="true" role="presentation"></li>
							<?php endif; ?>
						</ol>
					<?php endforeach; ?>
				</div>
			</div>
			<p class="hv-proc__hint text-center mb-0" aria-hidden="true"><?php esc_html_e( '← Vuốt ngang để xem toàn bộ sơ đồ →', 'homeviet' ); ?></p>
		</div>

	</div>
</section>
