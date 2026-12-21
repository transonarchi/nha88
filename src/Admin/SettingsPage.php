<?php
declare(strict_types=1);

namespace Nha88\Admin;

use Nha88\Admin\Field\Field;
use Nha88\Admin\Field\Image;
use Nha88\Admin\Field\Number;
use Nha88\Admin\Field\Repeater;
use Nha88\Admin\Field\Text;
use Nha88\Admin\Field\Textarea;
use Nha88\Admin\Field\Url;
use Nha88\Core\Settings;
use Nha88\Lead\Recaptcha;

/**
 * Trang "Nha88 > Cài đặt theme" (Settings API). Mọi tab nằm trong một form, lưu một option nha88_settings.
 */
final class SettingsPage extends AdminService {

	public const SLUG  = 'nha88-settings';
	private const GROUP = 'nha88_settings_group';

	public function register(): void {
		add_action( 'admin_menu', [ $this, 'menu' ], 9 );
		add_action( 'admin_init', [ $this, 'register_setting' ] );
		add_action( 'admin_notices', [ $this, 'recaptcha_notice' ] );
	}

	public function menu(): void {
		add_menu_page( 'Cài đặt theme Nha88', 'Nha88', 'manage_options', self::SLUG, [ $this, 'render' ], 'dashicons-admin-home', 59 );
		add_submenu_page( self::SLUG, 'Cài đặt theme', 'Cài đặt theme', 'manage_options', self::SLUG, [ $this, 'render' ] );
	}

	public function register_setting(): void {
		register_setting( self::GROUP, Settings::OPTION, [ 'type' => 'array', 'sanitize_callback' => [ $this, 'sanitize' ] ] );
	}

	/** @return array<string, array{title: string, fields: list<Field>}> */
	private function tabs(): array {
		return [
			'chung'   => [
				'title'  => 'Thông tin chung',
				'fields' => [
					new Text( 'brand_name', 'Tên thương hiệu' ),
					new Text( 'brand_tagline', 'Khẩu hiệu dưới logo' ),
					new Image( 'logo', 'Logo', [ 'desc' => 'Để trống thì hiện tên thương hiệu dạng chữ.' ] ),
					new Text( 'hotline', 'Hotline', [ 'placeholder' => '0900 000 088' ] ),
					new Text( 'zalo', 'Số Zalo', [ 'desc' => 'Để trống thì dùng hotline.' ] ),
					new Text( 'email', 'Email', [ 'sanitize' => static fn ( $raw ): string => sanitize_email( (string) $raw ) ] ),
					new Text( 'address', 'Địa chỉ văn phòng' ),
					new Url( 'facebook', 'Facebook' ),
					new Url( 'youtube', 'YouTube' ),
					new Textarea( 'footer_about', 'Giới thiệu ở chân trang' ),
				],
			],
			'trangchu' => [
				'title'  => 'Trang chủ',
				'fields' => [
					new Image( 'hero_image', 'Ảnh lớn đầu trang', [ 'desc' => 'Để trống thì lấy ảnh bìa của phương án mới nhất.' ] ),
					new Text( 'hero_eyebrow', 'Dòng chữ nhỏ trên tiêu đề' ),
					new Text( 'hero_title', 'Tiêu đề' ),
					new Textarea( 'hero_lead', 'Mô tả ngắn' ),
					new Repeater( 'stats', 'Số liệu', [ 'add_text' => 'Thêm số liệu', 'title_field' => 'number', 'fields' => [ new Text( 'number', 'Số', [ 'placeholder' => '1.200+' ] ), new Text( 'label', 'Chú thích', [ 'placeholder' => 'căn hộ đã thi công' ] ) ] ] ),
					new Repeater( 'steps', 'Quy trình', [ 'add_text' => 'Thêm bước', 'title_field' => 'title', 'fields' => [ new Text( 'title', 'Tên bước' ), new Textarea( 'text', 'Mô tả', [ 'rows' => 2 ] ) ] ] ),
					new Repeater( 'testimonials', 'Ý kiến khách hàng', [ 'add_text' => 'Thêm ý kiến', 'title_field' => 'name', 'fields' => [ new Text( 'name', 'Tên khách' ), new Text( 'where', 'Căn / dự án' ), new Textarea( 'text', 'Nội dung', [ 'rows' => 3 ] ) ] ] ),
					new Text( 'cta_title', 'Khối form cuối trang: tiêu đề' ),
					new Textarea( 'cta_text', 'Khối form: mô tả' ),
					new Textarea( 'cta_points', 'Khối form: các ý (mỗi dòng một ý)', [ 'rows' => 4 ] ),
				],
			],
			'baogia'  => [
				'title'  => 'Báo giá',
				'fields' => [
					new Repeater( 'packages', 'Các gói', [
						'add_text'    => 'Thêm gói',
						'title_field' => 'name',
						'desc'        => 'Trang Báo giá tính: diện tích × đơn giá thấp nhất – cao nhất. Gói thứ 3 được chọn sẵn.',
						'fields'      => [
							new Text( 'name', 'Tên gói' ),
							new Text( 'note', 'Ghi chú', [ 'placeholder' => 'An Cường, phụ kiện Hafele/Blum…' ] ),
							new Number( 'min', 'Đơn giá thấp nhất (đ/m²)', [ 'step' => 1000, 'min' => 0 ] ),
							new Number( 'max', 'Đơn giá cao nhất (đ/m²)', [ 'step' => 1000, 'min' => 0 ] ),
						],
					] ),
					new Textarea( 'quote_note', 'Ghi chú dưới bảng gói' ),
				],
			],
			'form'    => [
				'title'  => 'Form & chống spam',
				'fields' => [
					new Textarea( 'lead_emails', 'Email nhận yêu cầu tư vấn', [ 'desc' => 'Mỗi dòng một email. Để trống thì gửi về email quản trị.', 'sanitize' => [ $this, 'sanitize_emails' ] ] ),
					new Text( 'recaptcha_site', 'reCAPTCHA v3 – Site key' ),
					new Text( 'recaptcha_secret', 'reCAPTCHA v3 – Secret key', [ 'desc' => 'Tạo tại google.com/recaptcha (chọn v3, thêm tên miền nha88.com). Chưa nhập thì form từ chối mọi yêu cầu để tránh spam.' ] ),
					new Number( 'recaptcha_score', 'Điểm tối thiểu', [ 'step' => '0.1', 'min' => 0, 'max' => 1, 'desc' => 'Mặc định 0.5. Tăng lên nếu vẫn nhận spam.' ] ),
					new Text( 'form_success', 'Thông báo gửi thành công' ),
				],
			],
			'machen'  => [
				'title'  => 'Mã chèn',
				'fields' => [
					new Textarea( 'head_code', 'Mã trong <head>', [ 'code' => true, 'rows' => 6, 'desc' => 'Google Analytics, Search Console, Pixel…' ] ),
					new Textarea( 'footer_code', 'Mã cuối trang', [ 'code' => true, 'rows' => 6 ] ),
				],
			],
		];
	}

	public function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$values = Settings::all();
		?>
		<div class="wrap nha88-settings">
			<h1>Cài đặt theme Nha88</h1>
			<?php settings_errors(); ?>
			<nav class="nav-tab-wrapper" data-nha88-tabs>
				<?php foreach ( $this->tabs() as $key => $tab ) : ?>
					<a href="#<?php echo esc_attr( $key ); ?>" class="nav-tab" data-tab="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $tab['title'] ); ?></a>
				<?php endforeach; ?>
			</nav>
			<form method="post" action="options.php">
				<?php settings_fields( self::GROUP ); ?>
				<?php foreach ( $this->tabs() as $key => $tab ) : ?>
					<section class="nha88-tab nha88-fields" id="tab-<?php echo esc_attr( $key ); ?>" data-tab-panel="<?php echo esc_attr( $key ); ?>">
						<?php foreach ( $tab['fields'] as $field ) : ?>
							<?php $field->row( Settings::OPTION . '[' . $field->key . ']', $values[ $field->key ] ?? $field->default() ); ?>
						<?php endforeach; ?>
					</section>
				<?php endforeach; ?>
				<?php submit_button( 'Lưu cài đặt' ); ?>
			</form>
		</div>
		<?php
	}

	/**
	 * @param mixed $input
	 * @return array<string, mixed>
	 */
	public function sanitize( $input ): array {
		$input = is_array( $input ) ? $input : [];
		$old   = get_option( Settings::OPTION, [] );
		$old   = is_array( $old ) ? $old : [];
		$clean = $old;

		foreach ( $this->tabs() as $tab ) {
			foreach ( $tab['fields'] as $field ) {
				if ( ! array_key_exists( $field->key, $input ) && ! $field instanceof \Nha88\Admin\Field\Toggle ) {
					// Ô không gửi lên (vd. lưu từ nơi khác, hoặc danh sách lặp đã xoá hết dòng).
					$clean[ $field->key ] = $field instanceof Repeater ? [] : ( $old[ $field->key ] ?? $field->default() );
					continue;
				}

				$clean[ $field->key ] = $field->sanitize( $input[ $field->key ] ?? null );
			}
		}

		Settings::flush();

		return $clean;
	}

	public function sanitize_emails( mixed $raw ): string {
		$lines = preg_split( '/[\s,;]+/', is_scalar( $raw ) ? (string) $raw : '' ) ?: [];

		return implode( "\n", array_values( array_filter( array_map( 'sanitize_email', $lines ), 'is_email' ) ) );
	}

	public function recaptcha_notice(): void {
		if ( Recaptcha::is_configured() || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		printf(
			'<div class="notice notice-warning"><p><b>Form tư vấn chưa nhận được yêu cầu:</b> chưa nhập khoá reCAPTCHA v3. <a href="%s">Nhập ở Cài đặt theme &gt; Form &amp; chống spam</a>.</p></div>',
			esc_url( admin_url( 'admin.php?page=' . self::SLUG . '#form' ) )
		);
	}
}
