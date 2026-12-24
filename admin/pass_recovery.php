<?php

// SVN file version:
// $Id$

function pp_recovery_page($message)
{
	global $admin_lang_pw_title, $admin_lang_pw_back;
	echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\"
  \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">
	<html>
	<head><title>$admin_lang_pw_title</title>
	<meta http-equiv=\"Content-Type\" content=\"text/html;charset=utf-8\" /></head>
	<body>
	<p style=\"border:solid 2px;padding:5px;color:red;font-weight:bold;font-size:11px;margin-left:auto;margin-right:auto;margin-top:10%;font-family:verdana,arial,sans-serif;text-align:center;\">";
	echo $message;
	echo "<br /><a href='index.php'>$admin_lang_pw_back</a></p></body></html>";
	exit;
}

// forgot password?
if(isset($_GET['x']) && $_GET['x']=='passreminder')
{
	pp_require_csrf();

	if (pp_auth_rate_limited('recovery', PP_RECOVERY_MAX_ATTEMPTS, PP_RECOVERY_WINDOW_SECONDS))
	{
		pp_recovery_page("<span class=\"confirm\">$admin_lang_login_rate_limited</span><br />");
	}

	pp_auth_record_attempt('recovery');

	if ($cfgrow['admin']!= $_POST['user'])
	{
		pp_recovery_page("<span class=\"confirm\">$admin_lang_pw_wronguser</span><br />");
	}
	if ($cfgrow['email']== "")
	{
		pp_recovery_page("<span class=\"confirm\">$admin_lang_pw_noemail</span><br />");
	}

	if (strtolower($cfgrow['email'])==strtolower($_POST['reminderemail']))
	{
		list($selector, $validator) = pp_store_reset_token();
		$reset_url = rtrim($cfgrow['siteurl'], '/') . '/admin/index.php?x=passreset&s=' . rawurlencode($selector) . '&v=' . rawurlencode($validator);

		$subject = "$admin_lang_pw_subject";
		$body  = "$admin_lang_pw_text_1 \n\n";
		$body .= "$admin_lang_pw_usertext ".$cfgrow['admin']." \n";
		$body .= "$admin_lang_pw_mailtext ".$cfgrow['email']." \n\n";
		$body .= "$admin_lang_pw_reset_link $reset_url";
		$body .= "\n\n$admin_lang_pw_text_7".$cfgrow['siteurl']."admin $admin_lang_pw_reset_expire";

		$headers = "Content-type: text/plain; charset=UTF-8\n";
		$headers .= "$admin_lang_pw_text_2 <".$cfgrow['email'].">\n";

		$recipient_email = $cfgrow['email'];
		if (mail($recipient_email,$subject,$body,$headers))
		{
			pp_recovery_page("$admin_lang_pw_reset_sent" .$cfgrow['email']);
		}
		pp_recovery_page("$admin_lang_pw_text_4");
	}

	pp_recovery_page("<span class=\"confirm\">$admin_lang_pw_notsent</span><br />");
}

if(isset($_GET['x']) && $_GET['x']=='passreset')
{
	$selector = isset($_GET['s']) ? (string) $_GET['s'] : (isset($_POST['s']) ? (string) $_POST['s'] : '');
	$validator = isset($_GET['v']) ? (string) $_GET['v'] : (isset($_POST['v']) ? (string) $_POST['v'] : '');

	if ($_SERVER['REQUEST_METHOD'] === 'POST')
	{
		pp_require_csrf();
		if (!pp_reset_token_valid($selector, $validator, $cfgrow))
		{
			pp_recovery_page("<span class=\"confirm\">$admin_lang_pw_reset_invalid</span><br />");
		}
		$new_pass = isset($_POST['newadminpass']) ? (string) $_POST['newadminpass'] : '';
		$new_pass_re = isset($_POST['newadminpass_re']) ? (string) $_POST['newadminpass_re'] : '';
		if ($new_pass === '' || $new_pass !== $new_pass_re || strlen($new_pass) < 6)
		{
			pp_recovery_page("<span class=\"confirm\">$admin_lang_pw_reset_mismatch</span><br />");
		}
		pp_set_admin_password($new_pass);
		pp_logout_admin();
		pp_recovery_page("<span class=\"confirm\">$admin_lang_pw_reset_done</span><br />");
	}

	if (!pp_reset_token_valid($selector, $validator, $cfgrow))
	{
		pp_recovery_page("<span class=\"confirm\">$admin_lang_pw_reset_invalid</span><br />");
	}

	echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\"
  \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">
	<html>
	<head><title>$admin_lang_pw_title</title>
	<meta http-equiv=\"Content-Type\" content=\"text/html;charset=utf-8\" /></head>
	<body>
	<p style=\"margin-left:auto;margin-right:auto;margin-top:10%;font-family:verdana,arial,sans-serif;text-align:center;\">
	$admin_lang_pw_reset_intro<br /><br />
	<form method=\"post\" action=\"index.php?x=passreset\" accept-charset=\"UTF-8\">
	" . pp_csrf_field() . "
	<input type=\"hidden\" name=\"s\" value=\"" . htmlspecialchars($selector, ENT_QUOTES, 'UTF-8') . "\" />
	<input type=\"hidden\" name=\"v\" value=\"" . htmlspecialchars($validator, ENT_QUOTES, 'UTF-8') . "\" />
	$admin_lang_optn_pss<br /><input type=\"password\" name=\"newadminpass\" /><br /><br />
	$admin_lang_optn_pss_re<br /><input type=\"password\" name=\"newadminpass_re\" /><br /><br />
	<input type=\"submit\" value=\"$admin_lang_pw_reset_submit\" />
	</form>
	<br /><a href='index.php'>$admin_lang_pw_back</a></p></body></html>";
	exit;
}
