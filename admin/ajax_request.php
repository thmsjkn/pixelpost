<?php

require_once('../includes/php8_compat.php');
require_once('../includes/db.php');
require_once('../includes/auth.php');
require_once('../includes/security.php');
pp_enforce_https();

pp_session_start();

if (!file_exists('../includes/pixelpost.php')) {
	http_response_code(403);
	exit;
}

require_once('../includes/pixelpost.php');
require_once('../includes/functions.php');
start_mysql('../includes/pixelpost.php', 'admin');

if (!pp_is_admin()) {
	http_response_code(403);
	die('Try another day!!');
}

if (isset($_GET['request']) && $_GET['request'] == 'dateformat') {
	$format = isset($_GET['format']) ? (string) $_GET['format'] : '';
	if (!pp_date_format_ok($format)) {
		http_response_code(400);
		echo 'df_preview|';
		exit;
	}
	echo 'df_preview|' . date($format);
}
