<?php
define('THEME_DIR', get_stylesheet_directory());
define('THEME_URI', get_stylesheet_directory_uri());

if(class_exists('ActionScheduler')) {
	require_once THEME_DIR.'/inc/action-scheduler-hooks.php';
}

if (!defined('FW')) {
	$unyson_path = get_template_directory() . '/unyson/framework/bootstrap.php';
	if (file_exists($unyson_path)) {
		require_once $unyson_path;
	}
}

require_once THEME_DIR.'/inc/class-theme.php';

\HomeViet\Theme::instance();