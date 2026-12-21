 <?php
/*
 * Template Name: Đồ nội thất
 *
 */

get_header();

while (have_posts()) {
	the_post();
	the_content();
}

get_footer();