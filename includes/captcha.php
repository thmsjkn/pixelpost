<?php
require_once __DIR__ . '/deny_direct.php';
pp_deny_direct_file(__FILE__);
/**
 * Session-bound image captcha for PixelPost comment forms.
 */

if (defined('PIXELPOST_CAPTCHA')) {
	return;
}
define('PIXELPOST_CAPTCHA', true);

define('PP_CAPTCHA_LENGTH', 5);
define('PP_CAPTCHA_WIDTH', 180);
define('PP_CAPTCHA_HEIGHT', 54);
define('PP_CAPTCHA_FONT', 5);
define('PP_CAPTCHA_START_X', 18);
define('PP_CAPTCHA_START_Y', 18);
define('PP_CAPTCHA_STEP_X', 30);

function pp_captcha_normalize($value)
{
	$value = strtoupper(trim((string) $value));
	return preg_replace('/\s+/', '', $value);
}

function pp_captcha_generate()
{
	$alphabet = '23456789';
	$code = '';
	$max = strlen($alphabet) - 1;
	for ($i = 0; $i < PP_CAPTCHA_LENGTH; $i++) {
		$code .= $alphabet[random_int(0, $max)];
	}
	$_SESSION['pp_captcha_hash'] = hash('sha256', $code);
	$_SESSION['pp_captcha_plain'] = $code;
	$_SESSION['pp_captcha_time'] = time();
	return $code;
}

function pp_captcha_ensure()
{
	if (empty($_SESSION['pp_captcha_hash'])) {
		pp_captcha_generate();
	}
}

function pp_captcha_check($input)
{
	$expected = isset($_SESSION['pp_captcha_hash']) ? (string) $_SESSION['pp_captcha_hash'] : '';
	unset($_SESSION['pp_captcha_hash'], $_SESSION['pp_captcha_plain'], $_SESSION['pp_captcha_time']);
	$normalized = pp_captcha_normalize($input);
	if ($expected === '' || $normalized === '' || strlen($normalized) !== PP_CAPTCHA_LENGTH) {
		return false;
	}
	return hash_equals($expected, hash('sha256', $normalized));
}

function pp_captcha_form_html()
{
	global $lang_captcha_label, $lang_captcha_refresh;
	$label = isset($lang_captcha_label) ? $lang_captcha_label : 'Enter the code shown';
	$refresh = isset($lang_captcha_refresh) ? $lang_captcha_refresh : 'Refresh';
	pp_captcha_ensure();
	$src = 'index.php?x=captcha&amp;t=' . rawurlencode((string) time());
	return '<div class="pp-captcha">'
		. '<img id="pp-captcha" src="' . $src . '" width="' . PP_CAPTCHA_WIDTH . '" height="' . PP_CAPTCHA_HEIGHT . '" alt="' . pp_h($label) . '" /> '
		. '<a href="#" onclick="var i=document.getElementById(\'pp-captcha\'); if(i){ i.src=\'index.php?x=captcha&amp;refresh=1&amp;t=\'+Date.now(); } return false;">' . pp_h($refresh) . '</a><br />'
		. '<input type="text" name="captcha" id="captcha" class="input" value="" maxlength="8" autocomplete="off" /> '
		. '<label for="captcha">' . pp_h($label) . '</label>'
		. '</div>';
}

function pp_captcha_render($code)
{
	$code = pp_captcha_normalize($code);
	$image = imagecreatetruecolor(PP_CAPTCHA_WIDTH, PP_CAPTCHA_HEIGHT);
	$white = imagecolorallocate($image, 255, 255, 255);
	$ink = imagecolorallocate($image, 20, 20, 20);
	imagefilledrectangle($image, 0, 0, PP_CAPTCHA_WIDTH - 1, PP_CAPTCHA_HEIGHT - 1, $white);
	$length = strlen($code);
	for ($i = 0; $i < $length; $i++) {
		imagestring($image, PP_CAPTCHA_FONT, PP_CAPTCHA_START_X + ($i * PP_CAPTCHA_STEP_X), PP_CAPTCHA_START_Y, $code[$i], $ink);
	}
	return $image;
}

function pp_captcha_send_image($refresh = false)
{
	if ($refresh || empty($_SESSION['pp_captcha_hash']) || empty($_SESSION['pp_captcha_plain'])) {
		$code = pp_captcha_generate();
	} else {
		$code = (string) $_SESSION['pp_captcha_plain'];
	}
	if (!headers_sent()) {
		header('Content-Type: image/png');
		header('Cache-Control: no-store, no-cache, must-revalidate');
		header('Pragma: no-cache');
	}
	$image = pp_captcha_render($code);
	imagepng($image);
	imagedestroy($image);
	exit;
}
