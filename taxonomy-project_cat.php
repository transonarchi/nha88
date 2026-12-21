<?php
get_header();

global $wp_query;

\HomeViet\Template_Tags::projects($wp_query);

get_footer();