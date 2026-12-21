<?php
/**
 * Trang chi tiết Sofa – dùng template chung của nhóm sản phẩm (template-parts/product/single.php).
 * File này phải giữ vì WordPress chọn template theo tên single-furniture.php.
 */
get_template_part( 'template-parts/product/single', null, array( 'type' => 'furniture' ) );
