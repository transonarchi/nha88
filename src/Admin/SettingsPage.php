<?php
declare(strict_types=1);

namespace Nha88\Admin;

use Nha88\Admin\Field\Editor;
use Nha88\Admin\Field\Field;
use Nha88\Admin\Field\Image;
use Nha88\Admin\Field\Text;
use Nha88\Admin\Field\Textarea;
use Nha88\Core\Settings;
use Nha88\Support\MapEmbed;

/**
 * Trang "Nha88 > Cài đặt theme" (Settings API). Mọi tab nằm trong một form, lưu một option nha88_settings.
 */
final class SettingsPage extends AdminService {

	public const SLUG  = 'nha88-settings';
	private const GROUP = 'nha88_settings_group';

	public function register(): void {
		add_action( 'admin_menu', [ $this, 'menu' ], 9 );
		add_action( 'admin_init', [ $this, 'register_setting' ] );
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
			'chung'  => [
				'title'  => 'Thông tin chung',
				'fields' => [
					new Text( 'company_name', 'Tên công ty', [ 'desc' => 'Hiện giữa đầu trang và ở chân trang.' ] ),
					new Text( 'brand_name', 'Tên thương hiệu', [ 'desc' => 'Dùng cho logo chữ khi chưa có ảnh logo, và tiêu đề email báo khách.' ] ),
					new Editor( 'company_info', 'Thông tin công ty ở chân trang', [ 'desc' => 'Giới thiệu ngắn, địa chỉ, mã số thuế… Dòng đầu cũng là mô tả trang chủ trên Google.' ] ),
					new Editor( 'contact_info', 'Thông tin liên hệ ở chân trang', [ 'desc' => 'Hiện dưới tiêu đề Liên hệ. Để trống thì tự hiện Email và Số điện thoại nhập bên dưới. Muốn khách bấm số để gọi: chọn số, bấm nút link, nhập tel:0900000088.' ] ),
					new Image( 'logo', 'Logo chân trang' ),
					new Text( 'hotline', 'Số điện thoại', [ 'placeholder' => '0900 000 088' ] ),
					new Text( 'zalo', 'Số Zalo', [ 'desc' => 'Để trống thì dùng số điện thoại.' ] ),
					new Text( 'email', 'Email', [ 'sanitize' => static fn ( $raw ): string => sanitize_email( (string) $raw ) ] ),
					new Textarea( 'map_embed', 'Bản đồ Google', [ 'desc' => 'Google Maps > Chia sẻ > Nhúng bản đồ > Sao chép HTML, rồi dán vào đây. Theme chỉ giữ lại đường dẫn bản đồ.', 'sanitize' => [ MapEmbed::class, 'url' ] ] ),
				],
			],
			'form'   => [
				'title'  => 'Form và email nhận',
				'fields' => [
					new Textarea(
						'lead_emails',
						'Danh sách email nhận thông tin từ form',
						[
							'rows'        => 5,
							'placeholder' => 'ten@congty.vn',
							'desc'        => sprintf( 'Mỗi dòng một email, email nào cũng nhận được khi khách gửi form. Để trống thì gửi về email quản trị: %s', get_option( 'admin_email' ) ),
							'sanitize'    => [ $this, 'sanitize_emails' ],
						]
					),
					new Text( 'form_success', 'Thông báo gửi thành công' ),
				],
			],
			'hotro'  => [
				'title'  => 'Nút hỗ trợ',
				'fields' => [
					new Text( 'support_label', 'Nhãn nút hỗ trợ', [ 'desc' => 'Nút nổi ở góc dưới bên phải mọi trang. Để trống thì chỉ hiện biểu tượng.' ] ),
					new Text( 'support_zalo_label', 'Nhãn nút Zalo', [ 'desc' => 'Để trống nhãn thì ẩn nút này.' ] ),
					new Text( 'support_zalo', 'Số Zalo của nút', [ 'placeholder' => Settings::text( 'zalo' ) ?: Settings::text( 'hotline' ), 'desc' => 'Để trống thì dùng số ở tab Thông tin chung.' ] ),
					new Text( 'support_call_label', 'Nhãn nút gọi điện', [ 'desc' => 'Để trống nhãn thì ẩn nút này.' ] ),
					new Text( 'support_phone', 'Số điện thoại của nút', [ 'placeholder' => Settings::text( 'hotline' ), 'desc' => 'Để trống thì dùng số ở tab Thông tin chung.' ] ),
					new Text( 'support_booking_label', 'Nhãn nút đặt lịch hẹn', [ 'desc' => 'Để trống nhãn thì ẩn nút này và popup đặt lịch hẹn.' ] ),
					new Text( 'booking_title', 'Popup đặt lịch: tiêu đề' ),
					new Textarea( 'booking_text', 'Popup đặt lịch: nội dung mô tả', [ 'rows' => 4 ] ),
					new Text( 'booking_phone_label', 'Popup đặt lịch: nhãn ô số điện thoại' ),
					new Text( 'booking_submit', 'Popup đặt lịch: nhãn nút gửi' ),
					new Text( 'booking_success', 'Popup đặt lịch: thông báo gửi thành công', [ 'desc' => 'Thông tin khách gửi về các email ở tab Form và email nhận.' ] ),
				],
			],
			'machen' => [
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
				if ( ! array_key_exists( $field->key, $input ) ) {
					continue; // Ô không gửi lên (vd. lưu từ nơi khác): giữ giá trị cũ.
				}

				$clean[ $field->key ] = $field->sanitize( $input[ $field->key ] );
			}
		}

		Settings::flush();

		return $clean;
	}

	public function sanitize_emails( mixed $raw ): string {
		$lines  = preg_split( '/[\s,;]+/', is_scalar( $raw ) ? (string) $raw : '', -1, PREG_SPLIT_NO_EMPTY ) ?: [];
		$emails = array_filter( $lines, 'is_email' );
		$wrong  = array_diff( $lines, $emails );

		if ( $wrong ) {
			add_settings_error( Settings::OPTION, 'lead_emails', 'Đã lưu cài đặt, nhưng bỏ qua email không đúng: ' . esc_html( implode( ', ', $wrong ) ), 'warning' );
		}

		return implode( "\n", array_unique( $emails ) );
	}
}
