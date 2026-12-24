<?php
/**
 * PHP 8 compatibility bridge for PixelPost 1.7.
 *
 * The mysql_* wrappers are a Phase 1 boot shim only. Phase 2 replaces them
 * with PDO and removes this MySQL section.
 */

if (defined('PIXELPOST_PHP8_COMPAT')) {
	return;
}
define('PIXELPOST_PHP8_COMPAT', true);

if (!defined('MYSQL_ASSOC')) {
	define('MYSQL_ASSOC', MYSQLI_ASSOC);
}
if (!defined('MYSQL_NUM')) {
	define('MYSQL_NUM', MYSQLI_NUM);
}
if (!defined('MYSQL_BOTH')) {
	define('MYSQL_BOTH', MYSQLI_BOTH);
}

mysqli_report(MYSQLI_REPORT_OFF);

/**
 * @return mysqli|null
 */
function pp_mysqli_link($link = null)
{
	if ($link instanceof mysqli) {
		return $link;
	}
	if (isset($GLOBALS['pp_mysqli']) && $GLOBALS['pp_mysqli'] instanceof mysqli) {
		return $GLOBALS['pp_mysqli'];
	}
	return null;
}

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

if (!function_exists('mysql_connect')) {
	function mysql_connect($server = null, $username = null, $password = null, $new_link = false, $client_flags = 0)
	{
		$link = @mysqli_connect($server, $username, $password);
		if ($link instanceof mysqli) {
			$GLOBALS['pp_mysqli'] = $link;
			return $link;
		}
		return false;
	}
}

if (!function_exists('mysql_select_db')) {
	function mysql_select_db($database_name, $link = null)
	{
		$mysqli = pp_mysqli_link($link);
		if (!$mysqli) {
			return false;
		}
		return mysqli_select_db($mysqli, $database_name);
	}
}

if (!function_exists('mysql_query')) {
	function mysql_query($query, $link = null)
	{
		$mysqli = pp_mysqli_link($link);
		if (!$mysqli) {
			return false;
		}
		return mysqli_query($mysqli, $query);
	}
}

if (!function_exists('mysql_error')) {
	function mysql_error($link = null)
	{
		$mysqli = pp_mysqli_link($link);
		if (!$mysqli) {
			return mysqli_connect_error();
		}
		return mysqli_error($mysqli);
	}
}

if (!function_exists('mysql_errno')) {
	function mysql_errno($link = null)
	{
		$mysqli = pp_mysqli_link($link);
		if (!$mysqli) {
			return mysqli_connect_errno();
		}
		return mysqli_errno($mysqli);
	}
}

if (!function_exists('mysql_fetch_array')) {
	function mysql_fetch_array($result, $result_type = MYSQL_BOTH)
	{
		if (!$result instanceof mysqli_result) {
			return false;
		}
		return mysqli_fetch_array($result, $result_type);
	}
}

if (!function_exists('mysql_fetch_assoc')) {
	function mysql_fetch_assoc($result)
	{
		if (!$result instanceof mysqli_result) {
			return false;
		}
		return mysqli_fetch_assoc($result);
	}
}

if (!function_exists('mysql_fetch_row')) {
	function mysql_fetch_row($result)
	{
		if (!$result instanceof mysqli_result) {
			return false;
		}
		return mysqli_fetch_row($result);
	}
}

if (!function_exists('mysql_real_escape_string')) {
	function mysql_real_escape_string($unescaped_string, $link = null)
	{
		$mysqli = pp_mysqli_link($link);
		if (!$mysqli) {
			return addslashes($unescaped_string);
		}
		return mysqli_real_escape_string($mysqli, $unescaped_string);
	}
}

if (!function_exists('mysql_escape_string')) {
	function mysql_escape_string($unescaped_string)
	{
		return mysql_real_escape_string($unescaped_string);
	}
}

if (!function_exists('mysql_num_rows')) {
	function mysql_num_rows($result)
	{
		if (!$result instanceof mysqli_result) {
			return 0;
		}
		return mysqli_num_rows($result);
	}
}

if (!function_exists('mysql_insert_id')) {
	function mysql_insert_id($link = null)
	{
		$mysqli = pp_mysqli_link($link);
		if (!$mysqli) {
			return 0;
		}
		return mysqli_insert_id($mysqli);
	}
}

if (!function_exists('mysql_get_server_info')) {
	function mysql_get_server_info($link = null)
	{
		$mysqli = pp_mysqli_link($link);
		if (!$mysqli) {
			return false;
		}
		return mysqli_get_server_info($mysqli);
	}
}

if (!function_exists('mysql_version')) {
	function mysql_version()
	{
		return mysql_get_server_info();
	}
}

if (!function_exists('mysql_list_fields')) {
	function mysql_list_fields($database_name, $table_name, $link = null)
	{
		$mysqli = pp_mysqli_link($link);
		if (!$mysqli) {
			return false;
		}
		$database_name = str_replace('`', '', $database_name);
		$table_name = str_replace('`', '', $table_name);
		return mysqli_query($mysqli, 'SELECT * FROM `' . $database_name . '`.`' . $table_name . '` LIMIT 0');
	}
}

if (!function_exists('mysql_num_fields')) {
	function mysql_num_fields($result)
	{
		if (!$result instanceof mysqli_result) {
			return 0;
		}
		return mysqli_num_fields($result);
	}
}

if (!function_exists('mysql_field_name')) {
	function mysql_field_name($result, $field_offset)
	{
		if (!$result instanceof mysqli_result) {
			return false;
		}
		$field = mysqli_fetch_field_direct($result, $field_offset);
		return $field ? $field->name : false;
	}
}
