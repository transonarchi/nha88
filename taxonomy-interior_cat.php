<?php
get_header();

global $wp_query;

\HomeViet\Template_Tags::interiors($wp_query);

get_footer();