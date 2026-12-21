<?php
/**
 * Loop Sofa – dùng loop chung của nhóm sản phẩm (template-parts/product/loop.php).
 * Giữ file này để các chỗ đang gọi get_template_part( 'furniture', 'loop' ) không phải sửa.
 */
get_template_part( 'template-parts/product/loop', null, array( 'type' => 'furniture' ) );
