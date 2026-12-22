<?php
/**
 * Khối mời đăng ký ở cuối bài viết.
 *
 * @var array{title: string, text: string, button: string, context: string} $args
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;
?>
<div class="notice-box">
	<div><h2><?php echo esc_html( $args['title'] ); ?></h2><p><?php echo esc_html( $args['text'] ); ?></p></div>
	<button class="btn" type="button" data-open-form data-context="<?php echo esc_attr( $args['context'] ); ?>"><?php echo esc_html( $args['button'] ); ?></button>
</div>
