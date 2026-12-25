<?php
require_once __DIR__ . '/deny_direct.php';
pp_deny_direct_file(__FILE__);
/**
 * Authentication, session, CSRF, and cookie helpers for PixelPost 2.0.
 */

if (defined('PIXELPOST_AUTH')) {
	return;
}
define('PIXELPOST_AUTH', true);

define('PP_REMEMBER_COOKIE', 'pp_remember');
define('PP_CSRF_FIELD', 'pp_csrf');
define('PP_LOGIN_MAX_ATTEMPTS', 5);
define('PP_LOGIN_WINDOW_SECONDS', 900);
define('PP_RECOVERY_MAX_ATTEMPTS', 3);
define('PP_RECOVERY_WINDOW_SECONDS', 3600);
define('PP_RESET_TTL_SECONDS', 3600);
define('PP_REMEMBER_TTL_SECONDS', 604800);

function pp_is_https()
{
	if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
		return true;
	}
	if (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) {
		return true;
	}
	if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
		return true;
	}
	return false;
}

function pp_request_hostname()
{
	$host = strtolower(trim((string) ($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '')));
	if ($host === '') {
		return '';
	}
	if ($host[0] === '[') {
		$end = strpos($host, ']');
		return $end === false ? $host : substr($host, 1, $end - 1);
	}
	if (substr_count($host, ':') === 1) {
		return explode(':', $host, 2)[0];
	}
	return $host;
}

/**
 * HTTP stays available for the host name localhost, including admin.
 * Every other host, including 127.0.0.1 and ::1, must use HTTPS.
 */
function pp_http_allowed()
{
	return pp_request_hostname() === 'localhost';
}

function pp_enforce_https()
{
	if (PHP_SAPI === 'cli' || pp_is_https() || pp_http_allowed()) {
		return;
	}

	$host = (string) ($_SERVER['HTTP_HOST'] ?? '');
	if ($host === '' || preg_match('/[\r\n]/', $host)) {
		http_response_code(400);
		exit;
	}

	$uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
	if ($uri === '' || $uri[0] !== '/') {
		$uri = '/';
	}

	header('Location: https://' . $host . $uri, true, 301);
	exit;
}

/**
 * @SuppressWarnings("php:S2092") Secure is set when the request is HTTPS; local HTTP still needs the cookie.
 */
function pp_cookie_options($expires, $path = '/')
{
	return array(
		'expires' => (int) $expires,
		'path' => $path,
		'secure' => pp_is_https(),
		'httponly' => true,
		'samesite' => 'Lax',
	);
}

function pp_set_cookie($name, $value, $expires, $path = '/')
{
	setcookie($name, (string) $value, pp_cookie_options($expires, $path));
	if ((int) $expires > 0 && (int) $expires < time()) {
		unset($_COOKIE[$name]);
	} else {
		$_COOKIE[$name] = (string) $value;
	}
}

/**
 * @SuppressWarnings("php:S2092") Secure is set when the request is HTTPS; local HTTP still needs the session cookie.
 */
function pp_session_start()
{
	if (session_status() === PHP_SESSION_ACTIVE) {
		return;
	}
	session_set_cookie_params(array(
		'lifetime' => 0,
		'path' => '/',
		'secure' => pp_is_https(),
		'httponly' => true,
		'samesite' => 'Lax',
	));
	session_start();
}

function pp_password_hash($password)
{
	return password_hash((string) $password, PASSWORD_DEFAULT);
}

function pp_password_verify($password, $hash)
{
	if (!is_string($hash) || $hash === '') {
		return false;
	}
	return password_verify((string) $password, $hash);
}

function pp_is_admin()
{
	return isset($_SESSION['pixelpost_admin'])
		&& is_string($_SESSION['pixelpost_admin'])
		&& $_SESSION['pixelpost_admin'] !== '';
}

function pp_require_admin()
{
	if (!pp_is_admin()) {
		die('Try another day!!');
	}
}

function pp_login_admin($remember = false)
{
	pp_session_start();
	session_regenerate_id(true);
	$_SESSION['pixelpost_admin'] = bin2hex(random_bytes(32));
	if ($remember) {
		pp_issue_remember_cookie();
	}
}

function pp_logout_admin()
{
	global $pixelpost_db_prefix;
	pp_clear_remember_cookie($pixelpost_db_prefix);
	$_SESSION = array();
	if (session_status() === PHP_SESSION_ACTIVE) {
		session_regenerate_id(true);
	}
	unset($_SESSION['pixelpost_admin']);
}

function pp_csrf_token()
{
	pp_session_start();
	if (empty($_SESSION['pp_csrf']) || !is_string($_SESSION['pp_csrf'])) {
		$_SESSION['pp_csrf'] = bin2hex(random_bytes(32));
	}
	return $_SESSION['pp_csrf'];
}

function pp_csrf_field()
{
	return '<input type="hidden" name="' . PP_CSRF_FIELD . '" value="' . htmlspecialchars(pp_csrf_token(), ENT_QUOTES, 'UTF-8') . '" />';
}

function pp_csrf_valid($token)
{
	if (!is_string($token) || $token === '') {
		return false;
	}
	$expected = pp_csrf_token();
	return hash_equals($expected, $token);
}

function pp_require_csrf()
{
	$token = isset($_POST[PP_CSRF_FIELD]) ? $_POST[PP_CSRF_FIELD] : '';
	if (!pp_csrf_valid(is_string($token) ? $token : '')) {
		http_response_code(403);
		die('Invalid CSRF token.');
	}
}

function pp_csrf_inject_forms($html)
{
	$field = pp_csrf_field();
	return preg_replace_callback('/<form\b[^>]*>/i', function ($match) use ($field) {
		if (!preg_match('/method\s*=\s*([\'"]?)post\1/i', $match[0])) {
			return $match[0];
		}
		return $match[0] . $field;
	}, $html);
}

function pp_client_ip()
{
	return isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : '0.0.0.0';
}

function pp_auth_rate_limited($action, $maxAttempts, $windowSeconds)
{
	global $pixelpost_db_prefix;
	$since = date('Y-m-d H:i:s', time() - (int) $windowSeconds);
	$result = pp_query(
		'SELECT COUNT(*) AS attempts FROM `' . $pixelpost_db_prefix . 'auth_log` WHERE ip = ? AND action = ? AND attempted_at >= ?',
		array(pp_client_ip(), $action, $since)
	);
	if (!$result) {
		return false;
	}
	$row = pp_fetch_assoc($result);
	return isset($row['attempts']) && (int) $row['attempts'] >= (int) $maxAttempts;
}

function pp_auth_record_attempt($action)
{
	global $pixelpost_db_prefix;
	pp_query(
		'INSERT INTO `' . $pixelpost_db_prefix . 'auth_log` (`ip`, `action`, `attempted_at`) VALUES (?, ?, ?)',
		array(pp_client_ip(), $action, date('Y-m-d H:i:s'))
	);
}

function pp_issue_remember_cookie()
{
	global $pixelpost_db_prefix;
	$selector = bin2hex(random_bytes(16));
	$validator = bin2hex(random_bytes(32));
	$expires = time() + PP_REMEMBER_TTL_SECONDS;
	pp_query(
		'UPDATE `' . $pixelpost_db_prefix . 'config` SET remember_selector = ?, remember_validator = ?, remember_expires = ?',
		array($selector, hash('sha256', $validator), date('Y-m-d H:i:s', $expires))
	);
	pp_set_cookie(PP_REMEMBER_COOKIE, $selector . ':' . $validator, $expires, '/admin');
	pp_set_cookie('pp_user', '', time() - 36000, '/admin');
	pp_set_cookie('pp_password', '', time() - 36000, '/admin');
}

function pp_clear_remember_cookie($prefix = null)
{
	global $pixelpost_db_prefix;
	if ($prefix === null || $prefix === '') {
		$prefix = $pixelpost_db_prefix;
	}
	if ($prefix !== null && $prefix !== '') {
		pp_query(
			'UPDATE `' . $prefix . 'config` SET remember_selector = ?, remember_validator = ?, remember_expires = NULL',
			array('', '')
		);
	}
	pp_set_cookie(PP_REMEMBER_COOKIE, '', time() - 36000, '/admin');
	pp_set_cookie('pp_user', '', time() - 36000, '/admin');
	pp_set_cookie('pp_password', '', time() - 36000, '/admin');
}

function pp_try_remember_login($cfgrow)
{
	if (pp_is_admin() || empty($_COOKIE[PP_REMEMBER_COOKIE])) {
		return false;
	}
	$parts = explode(':', (string) $_COOKIE[PP_REMEMBER_COOKIE], 2);
	if (count($parts) !== 2) {
		pp_clear_remember_cookie();
		return false;
	}
	$selector = $parts[0];
	$validator = $parts[1];
	if ($selector === '' || $validator === '' || empty($cfgrow['remember_selector']) || empty($cfgrow['remember_validator'])) {
		pp_clear_remember_cookie();
		return false;
	}
	if (!hash_equals((string) $cfgrow['remember_selector'], $selector)) {
		pp_clear_remember_cookie();
		return false;
	}
	if (empty($cfgrow['remember_expires']) || strtotime($cfgrow['remember_expires']) < time()) {
		pp_clear_remember_cookie();
		return false;
	}
	if (!hash_equals((string) $cfgrow['remember_validator'], hash('sha256', $validator))) {
		pp_clear_remember_cookie();
		return false;
	}
	pp_login_admin(true);
	return true;
}

function pp_store_reset_token()
{
	global $pixelpost_db_prefix;
	$selector = bin2hex(random_bytes(16));
	$validator = bin2hex(random_bytes(32));
	$expires = date('Y-m-d H:i:s', time() + PP_RESET_TTL_SECONDS);
	pp_query(
		'UPDATE `' . $pixelpost_db_prefix . 'config` SET reset_selector = ?, reset_validator = ?, reset_expires = ?',
		array($selector, hash('sha256', $validator), $expires)
	);
	return array($selector, $validator);
}

function pp_reset_token_valid($selector, $validator, $cfgrow)
{
	if ($selector === '' || $validator === '') {
		return false;
	}
	if (empty($cfgrow['reset_selector']) || empty($cfgrow['reset_validator']) || empty($cfgrow['reset_expires'])) {
		return false;
	}
	if (!hash_equals((string) $cfgrow['reset_selector'], (string) $selector)) {
		return false;
	}
	if (strtotime($cfgrow['reset_expires']) < time()) {
		return false;
	}
	return hash_equals((string) $cfgrow['reset_validator'], hash('sha256', (string) $validator));
}

function pp_clear_reset_token()
{
	global $pixelpost_db_prefix;
	pp_query(
		'UPDATE `' . $pixelpost_db_prefix . 'config` SET reset_selector = ?, reset_validator = ?, reset_expires = NULL',
		array('', '')
	);
}

function pp_set_admin_password($password)
{
	global $pixelpost_db_prefix;
	$hash = pp_password_hash($password);
	pp_query(
		'UPDATE `' . $pixelpost_db_prefix . 'config` SET password = ?',
		array($hash)
	);
	pp_clear_reset_token();
	pp_clear_remember_cookie();
	return $hash;
}
