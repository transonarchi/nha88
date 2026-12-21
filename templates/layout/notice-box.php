<?php
/**
 * @var array{title: string, text: string, button: string, context?: string} $args
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;
?>
<div class="notice-box">
	<div><h3><?php echo esc_html( $args['title'] ); ?></h3><p><?php echo esc_html( $args['text'] ); ?></p></div>
	<button class="btn btn-primary" type="button" data-open-form<?php echo empty( $args['context'] ) ? '' : ' data-context="' . esc_attr( $args['context'] ) . '"'; ?>><?php echo esc_html( $args['button'] ); ?></button>
</div>
