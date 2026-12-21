<?php
/**
 * Trang Phong cách Nhà phố (/phong-cach-nha-pho/{slug}/). Dùng chung giao diện với trang danh sách.
 * Module: inc/class-townhouse-list.php
 */
get_header();

\HomeViet\Townhouse_List::render_archive();

get_footer();
