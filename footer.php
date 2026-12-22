<?php
/**
 * Chân trang, thanh liên hệ trên điện thoại, nút hỗ trợ; popup đăng ký ở trang có nút mở form.
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

use Nha88\Core\Assets;
use Nha88\Core\Settings;
use Nha88\Frontend\Template;
?>
</main>
<?php
Template::partial( 'layout/site-footer' );
Template::partial( 'layout/mobile-bar' );
Template::partial( 'layout/support' );

if ( Assets::has_form() ) {
	Template::partial( 'layout/register-popup' );
}

if ( Settings::has_booking() ) {
	Template::partial( 'layout/booking-popup' );
}

wp_footer();
?>
</body>
</html>
