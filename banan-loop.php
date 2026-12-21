<?php
/**
 * Loop Bàn ăn – dùng loop chung của nhóm sản phẩm (template-parts/product/loop.php).
 * Giữ file này để các chỗ đang gọi get_template_part( 'banan', 'loop' ) không phải sửa.
 */
get_template_part( 'template-parts/product/loop', null, array( 'type' => 'banan' ) );
