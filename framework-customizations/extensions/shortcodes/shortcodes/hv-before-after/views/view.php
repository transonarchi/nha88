<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode [hv_before_after] — so sánh ảnh trước / sau bằng thanh kéo
 *
 * Cấu trúc lớp:
 *  - Ảnh SAU nằm dưới, phủ kín khung.
 *  - Ảnh TRƯỚC nằm trên, cắt bằng clip-path theo biến CSS --hv-ba-pos (0–100%) → phần trái là ảnh trước.
 *  - Thanh kéo (role="slider") đặt tại left: --hv-ba-pos, mang 2 nhãn BEFORE | AFTER hai bên vạch.
 *    Mỗi nhãn có cả chữ và dashicon tam giác; từ 576px hiện chữ, dưới 576px 2 nhãn ghép thành 1 nút tròn chứa 2 tam giác.
 * JS chỉ cập nhật --hv-ba-pos; mọi thứ khác do CSS tự vẽ.
 *
 * @var array  $atts
 * @var string $content
 * @var string $tag
 */

$before_id = isset( $atts['before_image']['attachment_id'] ) ? absint( $atts['before_image']['attachment_id'] ) : 0;
$after_id  = isset( $atts['after_image']['attachment_id'] ) ? absint( $atts['after_image']['attachment_id'] ) : 0;

if ( ! $before_id || ! $after_id || ! wp_attachment_is_image( $before_id ) || ! wp_attachment_is_image( $after_id ) ) {
	if ( current_user_can( 'edit_posts' ) ) {
		echo '<p class="text-warning small">' . esc_html__( '[Ảnh trước – sau] Cần chọn đủ 2 ảnh.', 'homeviet' ) . '</p>';
	}
	return;
}

$before_label = isset( $atts['before_label'] ) ? trim( (string) $atts['before_label'] ) : '';
$after_label  = isset( $atts['after_label'] ) ? trim( (string) $atts['after_label'] ) : '';
$caption      = isset( $atts['caption'] ) ? trim( (string) $atts['caption'] ) : '';

$start = isset( $atts['start'] ) ? (int) $atts['start'] : 50;
$start = max( 0, min( 100, $start ) );

/*
 * Tỉ lệ khung (aspect-ratio). "auto" lấy theo kích thước gốc của ảnh trước;
 * không đọc được metadata thì về 16:9.
 */
$ratios = array(
	'16x9' => array( 16, 9 ),
	'3x2'  => array( 3, 2 ),
	'4x3'  => array( 4, 3 ),
	'1x1'  => array( 1, 1 ),
	'4x5'  => array( 4, 5 ),
);
$ratio_key = isset( $atts['ratio'] ) ? (string) $atts['ratio'] : 'auto';
if ( isset( $ratios[ $ratio_key ] ) ) {
	list( $rw, $rh ) = $ratios[ $ratio_key ];
} else {
	$meta = wp_get_attachment_metadata( $before_id );
	$rw   = ! empty( $meta['width'] ) ? (int) $meta['width'] : 16;
	$rh   = ! empty( $meta['height'] ) ? (int) $meta['height'] : 9;
}

/*
 * Ảnh: dùng bản 'full' để WordPress sinh đủ srcset; sizes=100vw vì khối thường rộng gần hết màn hình
 * (trình duyệt tự chọn bản vừa đủ theo độ rộng màn hình + mật độ điểm ảnh).
 * Alt: ưu tiên alt của ảnh trong Thư viện, trống thì dùng nhãn.
 */
$img_attr = function ( $id, $label, $fallback ) {
	$attr = array(
		'class'     => 'hv-ba__photo d-block w-100 h-100',
		'sizes'     => '100vw',
		'loading'   => 'lazy',
		'decoding'  => 'async',
		'draggable' => 'false',
	);
	if ( '' === trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) ) {
		$attr['alt'] = '' !== $label ? $label : $fallback;
	}
	return $attr;
};

$before_img = wp_get_attachment_image( $before_id, 'full', false, $img_attr( $before_id, $before_label, __( 'Ảnh trước', 'homeviet' ) ) );
$after_img  = wp_get_attachment_image( $after_id, 'full', false, $img_attr( $after_id, $after_label, __( 'Ảnh sau', 'homeviet' ) ) );

$classes = 'hv-ba position-relative overflow-hidden';

$style = sprintf( '--hv-ba-pos:%d%%;aspect-ratio:%d / %d;', $start, $rw, $rh );
?>
<figure class="hv-ba-wrap m-0">
	<div class="<?php echo esc_attr( $classes ); ?>" data-hv-ba style="<?php echo esc_attr( $style ); ?>">
		<div class="hv-ba__layer hv-ba__layer--after position-absolute top-0 start-0 w-100 h-100">
			<?php echo $after_img; // HTML do wp_get_attachment_image() tạo, đã escape ?>
		</div>
		<div class="hv-ba__layer hv-ba__layer--before position-absolute top-0 start-0 w-100 h-100">
			<?php echo $before_img; ?>
		</div>

		<div class="hv-ba__handle position-absolute top-0 h-100"
			role="slider"
			tabindex="0"
			aria-label="<?php esc_attr_e( 'Kéo để so sánh ảnh trước và sau', 'homeviet' ); ?>"
			aria-valuemin="0"
			aria-valuemax="100"
			aria-valuenow="<?php echo esc_attr( $start ); ?>"
			aria-valuetext="<?php echo esc_attr( $start . '%' ); ?>">
			<span class="hv-ba__line position-absolute top-0 h-100" aria-hidden="true"></span>
			<?php
			/*
			 * Luôn in đủ 2 nửa nhãn: trên mobile chúng ghép thành 1 nút tròn giữa vạch (2 tam giác trái/phải).
			 * Nửa nào không nhập chữ thì gắn --no-text → từ 576px trở lên bị ẩn như trước đây.
			 */
			$hv_ba_labels = array(
				'before' => array( $before_label, 'dashicons-arrow-left' ),
				'after'  => array( $after_label, 'dashicons-arrow-right' ),
			);
			foreach ( $hv_ba_labels as $side => $item ) :
				list( $text, $icon ) = $item;
				$label_class = 'hv-ba__label hv-ba__label--' . $side . ' position-absolute top-50 text-nowrap';
				if ( '' === $text ) {
					$label_class .= ' hv-ba__label--no-text';
				}
				?>
				<span class="<?php echo esc_attr( $label_class ); ?>" aria-hidden="true">
					<?php if ( '' !== $text ) : ?>
						<span class="hv-ba__label-text"><?php echo esc_html( $text ); ?></span>
					<?php endif; ?>
					<span class="hv-ba__label-icon dashicons <?php echo esc_attr( $icon ); ?>"></span>
				</span>
			<?php endforeach; ?>
		</div>
	</div>

	<?php if ( '' !== $caption ) : ?>
		<figcaption class="hv-ba__caption mt-3 small text-center"><?php echo nl2br( esc_html( $caption ) ); ?></figcaption>
	<?php endif; ?>
</figure>
