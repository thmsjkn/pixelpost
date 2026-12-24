<?php
function pp_deny_direct_file($file)
{
	if (PHP_SAPI === 'cli') {
		return;
	}
	$script = isset($_SERVER['SCRIPT_FILENAME']) ? realpath((string) $_SERVER['SCRIPT_FILENAME']) : false;
	$self = realpath($file);
	if ($script !== false && $self !== false && $script === $self) {
		http_response_code(403);
		exit;
	}
}

pp_deny_direct_file(__FILE__);
