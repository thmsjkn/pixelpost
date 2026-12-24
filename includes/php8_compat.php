<?php
require_once __DIR__ . '/deny_direct.php';
pp_deny_direct_file(__FILE__);
/**
 * PHP 8 compatibility helpers for PixelPost.
 */

if (defined('PIXELPOST_PHP8_COMPAT')) {
	return;
}
define('PIXELPOST_PHP8_COMPAT', true);

function pp_posix_to_pcre($pattern, $caseInsensitive = false)
{
	$compiled = '~' . str_replace('~', '\~', $pattern) . '~';
	if ($caseInsensitive) {
		$compiled .= 'i';
	}
	return $compiled;
}

function pp_ereg($pattern, $string, &$regs = null)
{
	return pp_ereg_match($pattern, $string, false, $regs, func_num_args() > 2);
}

function pp_eregi($pattern, $string, &$regs = null)
{
	return pp_ereg_match($pattern, $string, true, $regs, func_num_args() > 2);
}

function pp_ereg_match($pattern, $string, $caseInsensitive, &$regs, $regsPassed)
{
	$result = preg_match(pp_posix_to_pcre($pattern, $caseInsensitive), $string, $matches);
	if ($result === 1 && $regsPassed) {
		$regs = $matches;
	}
	return $result === 1 ? (strlen($matches[0]) > 0 ? strlen($matches[0]) : 1) : false;
}

function pp_ereg_replace($pattern, $replacement, $string)
{
	return preg_replace(pp_posix_to_pcre($pattern, false), $replacement, $string);
}

function pp_eregi_replace($pattern, $replacement, $string)
{
	return preg_replace(pp_posix_to_pcre($pattern, true), $replacement, $string);
}

function pp_split($pattern, $string, $limit = -1)
{
	return preg_split(pp_posix_to_pcre($pattern, false), $string, $limit);
}

function pp_apply_error_reporting()
{
	$host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '';
	$local = ($host === '127.0.0.1' || $host === 'localhost' || strpos($host, '127.0.0.1:') === 0 || strpos($host, 'localhost:') === 0);
	if ($local || PHP_SAPI === 'cli') {
		error_reporting(E_ALL);
		ini_set('display_errors', '1');
		return;
	}
	error_reporting(0);
}
