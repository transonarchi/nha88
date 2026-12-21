<?php
/**
 * Loop Giường ngủ – dùng loop chung của nhóm sản phẩm (template-parts/product/loop.php).
 * Giữ file này để các chỗ đang gọi get_template_part( 'giuong', 'loop' ) không phải sửa.
 */
get_template_part( 'template-parts/product/loop', null, array( 'type' => 'giuong' ) );
