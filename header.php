<?php
/**
 * Đầu trang: header dính, menu, hotline, nút "Nhận tư vấn".
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sr-only skip-link" href="#main">Bỏ qua, tới nội dung</a>
<?php Nha88\Frontend\Template::partial( 'layout/site-header' ); ?>
<main id="main">
