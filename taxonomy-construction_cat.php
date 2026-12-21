<?php
get_header();

global $wp_query;

\HomeViet\Template_Tags::constructions($wp_query);

get_footer();