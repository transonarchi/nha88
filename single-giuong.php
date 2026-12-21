<?php
/**
 * Trang chi tiết Giường ngủ – dùng template chung của nhóm sản phẩm (template-parts/product/single.php).
 * File này phải giữ vì WordPress chọn template theo tên single-giuong.php.
 */
get_template_part( 'template-parts/product/single', null, array( 'type' => 'giuong' ) );
