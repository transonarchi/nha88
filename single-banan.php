<?php
/**
 * Trang chi tiết Bàn ăn – dùng template chung của nhóm sản phẩm (template-parts/product/single.php).
 * File này phải giữ vì WordPress chọn template theo tên single-banan.php.
 */
get_template_part( 'template-parts/product/single', null, array( 'type' => 'banan' ) );
