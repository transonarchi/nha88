<?php
/**
 * Trang danh sách Nhà phố (/nha-pho/). Module: inc/class-townhouse-list.php
 */
get_header();

\HomeViet\Townhouse_List::render_archive();

get_footer();
