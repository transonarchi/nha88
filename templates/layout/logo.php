<?php
/**
 * Logo chân trang: ảnh trong Cài đặt theme, chưa có thì logo chữ từ tên thương hiệu.
 */

declare(strict_types=1);

use Nha88\Core\Settings;

defined( 'ABSPATH' ) || exit;

$nha88_logo  = (int) Settings::get( 'logo' );
$nha88_brand = Settings::text( 'brand_name' ) ?: get_bloginfo( 'name' );
$nha88_words = array_filter( explode( ' ', $nha88_brand ), static fn ( string $text ): bool => '' !== $text );
?>
<?php if ( $nha88_logo ) : ?>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo wp_get_attachment_image( $nha88_logo, 'medium', false, [ 'alt' => $nha88_brand, 'class' => 'logo-img' ] ); ?></a>
<?php else : ?>
	<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $nha88_brand ); ?>">
		<b><?php echo esc_html( implode( '', array_map( static fn ( string $word ): string => mb_substr( $word, 0, 1 ), $nha88_words ) ) ); ?></b>
		<span><?php echo esc_html( $nha88_brand ); ?></span>
	</a>
<?php endif; ?>
