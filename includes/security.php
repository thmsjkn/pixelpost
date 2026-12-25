<?php
require_once __DIR__ . '/deny_direct.php';
pp_deny_direct_file(__FILE__);
/**
 * Input, output, file, and template hardening for PixelPost 2.0.
 */

if (defined('PIXELPOST_SECURITY')) {
	return;
}
define('PIXELPOST_SECURITY', true);

function pp_h($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function pp_send_security_headers()
{
	if (headers_sent()) {
		return;
	}
	header('X-Content-Type-Options: nosniff');
	header('Referrer-Policy: strict-origin-when-cross-origin');
	header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self'; frame-ancestors 'self'");
}

function pp_hide_visitor_errors()
{
	if (function_exists('pp_is_admin') && pp_is_admin() && (isset($_GET['errors']) || isset($_GET['errorsall']))) {
		return;
	}
	ini_set('display_errors', '0');
}

function pp_language_name_ok($name)
{
	return is_string($name) && preg_match('/^[A-Za-z]+([0-9]+)?$/', $name) === 1;
}

function pp_template_name_ok($name)
{
	return is_string($name) && preg_match('/^[A-Za-z0-9_-]+$/', $name) === 1;
}

/**
 * Site pages start as samples. Copy a sample only when the live page is missing,
 * so a later deploy can replace the sample without touching the edited page.
 */
function pp_site_page_names()
{
	return array('about', 'imprint', 'privacy');
}

function pp_ensure_site_pages($template_dir)
{
	$template_dir = rtrim((string) $template_dir, '/');
	if ($template_dir === '' || !is_dir($template_dir)) {
		return;
	}

	foreach (pp_site_page_names() as $page) {
		$live = $template_dir . '/' . $page . '_template.html';
		$sample = $template_dir . '/' . $page . '_template.sample.html';
		if (!is_file($live) && is_file($sample) && is_readable($sample)) {
			@copy($sample, $live);
		}
	}
}

function pp_neutralize_template_php($text)
{
	$text = preg_replace('/<\?(?:php|=)?/i', '&lt;?', (string) $text);
	$text = preg_replace('/<script\b[^>]*\blanguage\s*=\s*([\'"]?)php\1[^>]*>.*?<\/script>/is', '', $text);
	return $text;
}

function pp_compile_template($file)
{
	$root = realpath(dirname(__DIR__) . '/templates');
	$real = realpath($file);
	if ($root === false || $real === false || !is_readable($real)) {
		return false;
	}
	if ($real !== $root && strpos($real, $root . DIRECTORY_SEPARATOR) !== 0) {
		return false;
	}
	$contents = file_get_contents($real);
	if ($contents === false) {
		return false;
	}
	return pp_neutralize_template_php($contents);
}

function pp_sanitize_upload_name($name)
{
	$name = strtolower(basename(str_replace('\\', '/', (string) $name)));
	$name = str_replace(' ', '_', $name);
	$name = preg_replace('/[^a-z0-9._-]/', '', $name);
	return is_string($name) ? $name : '';
}

function pp_allowed_image_extension($name)
{
	$ext = strtolower(pathinfo((string) $name, PATHINFO_EXTENSION));
	return in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp'), true);
}

function pp_validate_uploaded_image($tmpPath, $originalName)
{
	if (!is_string($tmpPath) || $tmpPath === '' || !is_uploaded_file($tmpPath) && !is_readable($tmpPath)) {
		return false;
	}
	$safeName = pp_sanitize_upload_name($originalName);
	if ($safeName === '' || !pp_allowed_image_extension($safeName)) {
		return false;
	}
	$finfo = new finfo(FILEINFO_MIME_TYPE);
	$mime = $finfo->file($tmpPath);
	$allowedMime = array('image/jpeg', 'image/png', 'image/gif', 'image/webp');
	if (!in_array($mime, $allowedMime, true)) {
		return false;
	}
	$info = @getimagesize($tmpPath);
	if ($info === false) {
		return false;
	}
	$allowedTypes = array(IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF);
	if (defined('IMAGETYPE_WEBP')) {
		$allowedTypes[] = IMAGETYPE_WEBP;
	}
	return in_array($info[2], $allowedTypes, true);
}

function pp_safe_image_basename($name)
{
	$name = pp_sanitize_upload_name($name);
	if ($name === '' || !pp_allowed_image_extension($name)) {
		return '';
	}
	return $name;
}

function pp_image_storage_path($directory, $name, $prefix = '')
{
	$base = pp_safe_image_basename($name);
	if ($base === '') {
		return '';
	}
	$directory = rtrim((string) $directory, '/\\') . '/';
	return $directory . $prefix . $base;
}

function pp_path_is_inside($path, $root)
{
	$realPath = realpath($path);
	$realRoot = realpath($root);
	if ($realPath === false || $realRoot === false) {
		return false;
	}
	return $realPath === $realRoot || strpos($realPath, $realRoot . DIRECTORY_SEPARATOR) === 0;
}

function pp_resolve_import_directory($requested)
{
	$siteRoot = dirname(__DIR__);
	$importRoot = $siteRoot . '/import';
	if (!is_dir($importRoot)) {
		return false;
	}
	$requested = str_replace('\\', '/', (string) $requested);
	$requested = trim($requested);
	if ($requested === '' || strpos($requested, '..') !== false) {
		return false;
	}
	if ($requested[0] !== '/') {
		$requested = $siteRoot . '/' . ltrim($requested, '/');
	}
	$real = realpath($requested);
	if ($real === false || !is_dir($real) || !pp_path_is_inside($real, $importRoot)) {
		return false;
	}
	return $real;
}

function pp_date_format_ok($format)
{
	return is_string($format) && $format !== '' && strlen($format) <= 30 && preg_match('/^[A-Za-z0-9 :\\/_.,-]+$/', $format) === 1;
}

function pp_addon_filename_ok($name)
{
	return is_string($name) && preg_match('/^[A-Za-z0-9_]+$/', $name) === 1;
}

function pp_admin_url(array $extra = array())
{
	$params = array();
	$query = isset($_SERVER['QUERY_STRING']) ? (string) $_SERVER['QUERY_STRING'] : '';
	if ($query !== '') {
		parse_str($query, $params);
	}
	foreach ($extra as $key => $value) {
		$params[$key] = $value;
	}
	$built = http_build_query($params, '', '&');
	return 'index.php' . ($built !== '' ? '?' . $built : '');
}

function pp_admin_href(array $extra = array())
{
	return pp_h(pp_admin_url($extra));
}

function pp_post_text($key)
{
	return (isset($_POST[$key]) && is_string($_POST[$key])) ? $_POST[$key] : '';
}

function pp_is_post()
{
	return isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST';
}

function pp_default_site_scheme()
{
	return (function_exists('pp_is_https') && pp_is_https()) ? 'https://' : 'http://';
}

function pp_normalize_site_url($url)
{
	$url = trim((string) $url);
	if ($url === '') {
		return '';
	}
	if (substr($url, -1) != '/') {
		$url .= '/';
	}
	$url = preg_replace('#[\\\\/]{3,}#', '/', $url);
	$url = is_string($url) ? trim($url) : '';
	if ($url === '') {
		return '';
	}
	if (preg_match('#^(https?)://#i', $url, $scheme)) {
		$url = strtolower($scheme[1]) . '://' . substr($url, strlen($scheme[0]));
	} else {
		$url = pp_default_site_scheme() . ltrim($url, '/');
	}
	return $url;
}

function pp_comment_homepage_url($url)
{
	$url = trim((string) $url);
	if ($url === '') {
		return '';
	}
	if (preg_match('#^(https?)://#i', $url, $scheme)) {
		$url = strtolower($scheme[1]) . '://' . substr($url, strlen($scheme[0]));
	} else {
		$url = 'https://' . $url;
	}
	return $url;
}

function pp_send_template($tpl)
{
	if (!is_string($tpl) || $tpl === '') {
		return;
	}
	echo $tpl;
}

function pp_admin_html_lang($language)
{
	$codes = array(
		'danish' => 'da',
		'dutch' => 'nl',
		'english' => 'en',
		'french' => 'fr',
		'german' => 'de',
		'hungarian' => 'hu',
		'italian' => 'it',
		'japanese' => 'ja',
		'norwegian' => 'no',
		'polish' => 'pl',
		'romanian' => 'ro',
		'simplified_chinese' => 'zh',
		'spanish' => 'es',
		'swedish' => 'sv',
	);
	$language = strtolower((string) $language);
	return isset($codes[$language]) ? $codes[$language] : 'en';
}
