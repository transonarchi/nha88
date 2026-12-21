<?php
get_header();

$location = get_queried_object();
?>
<div class="container">
	<h1 class="text-center mt-3 h3">Dự án tại <?php echo esc_html($location->name); ?></h1>
</div>
<?php

global $wp_query;
\HomeViet\Template_Tags::exteriors($wp_query);

get_footer();