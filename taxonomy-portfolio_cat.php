<?php
get_header();

global $wp_query;

\HomeViet\Template_Tags::portfolios($wp_query);

get_footer();