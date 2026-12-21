<?php
get_header();

global $wp_query;

\HomeViet\Template_Tags::cprojects($wp_query);

get_footer();