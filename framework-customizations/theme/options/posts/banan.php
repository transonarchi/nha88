<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Options của bài viết banan (metabox khi sửa bài).
 * Dùng chung cho Sofa / Giường / Bàn ăn: định nghĩa ở inc/products/options-post.php.
 */
$options = \HomeViet\Products::options( 'post', 'banan' );
