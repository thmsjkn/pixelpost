<?php

// SVN file version:
// $Id$

/*

Pixelpost version 1.7.1


Pixelpost www: http://www.pixelpost.org/

Version 1.7.1:
Development Team:
Ramin Mehran, Will Duncan, Joseph Spurling,
Piotr "GeoS" Galas, Dennis Mooibroek, Karin Uhlig, Jay Williams, David Kozikowski

Former members of the Development Team:
Connie Mueller-Goedecke
Version 1.1 to Version 1.3: Linus <http://www.shapestyle.se>

Contact: thecrew (at) pixelpost (dot) org
Copyright 2007 Pixelpost.org <http://www.pixelpost.org>


License: http://www.gnu.org/copyleft/gpl.html

This program is free software; you can redistribute it and/or
modify it under the terms of the GNU General Public License
as published by the Free Software Foundation; either version 2
of the License, or (at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program; if not, write to the Free Software
Foundation, Inc., 59 Temple Place - Suite 330, Boston, MA  02111-1307, USA.

*/

require_once('../includes/php8_compat.php');
require_once('../includes/db.php');
require_once('../includes/auth.php');
require_once('../includes/security.php');
pp_apply_error_reporting();
pp_send_security_headers();
pp_enforce_https();

/**
 * Define constants
 *
 */
define('PHP_SELF', 'index.php');
define('ADDON_DIR', '../addons/');

if(!file_exists('../includes/pixelpost.php'))
{
	header("Location: install.php");
	exit;
}

// variable clean up
if(isset($_GET["loginmessage"]) || !isset($_GET["loginmessage"])  || isset($_POST["loginmessage"])){ $loginmessage = ""; }

// variable saying we are inside admin panel (i.e. to use in addons)
$admin_panel = 1;

pp_session_start();

if (isset($_GET['errors']) && pp_is_admin())
{
	error_reporting(E_ALL ^ E_NOTICE);	
}
elseif(isset($_GET['errorsall']) && pp_is_admin())
{
	error_reporting(E_ALL);
}

require_once("../includes/pixelpost.php");
require_once("../includes/functions.php");

// Pixelpost Version
$version = "Mi4wLjA=";

$pixelpost_prefix_used = $pixelpost_db_prefix;

start_mysql('../includes/pixelpost.php','admin');

/**
 * Added to allow upgrades
 * This will be 0 for clean install, 1.3 for that version, 1.4+ for newer versions...
 *
 */
$installed_version = Get_Pixelpost_Version($pixelpost_db_prefix);

// Changed to allow upgrades
if($cfgquery = pp_query("SELECT * FROM `".$pixelpost_db_prefix."config`"))
{
	$cfgrow = pp_fetch_assoc($cfgquery);
	$upload_dir = $cfgrow['imagepath'];
}
else
{
	header("Location: install.php");
	exit;
}

/**
 * Always include the default language file (English) if it exists.
 *
 */
if(file_exists("../language/admin-lang-english.php"))
{
	require_once("../language/admin-lang-english.php");
}

/**
 * Now replace the contents of the variables with the selected language.
 *
 */
if($cfgrow = sql_array("SELECT * FROM `".$pixelpost_db_prefix."config`"))
{
	if(pp_language_name_ok($cfgrow['admin_langfile']) && file_exists("../language/admin-lang-".$cfgrow['admin_langfile'].".php"))
	{
		$admin_lang_file_name = "admin-lang-".$cfgrow['admin_langfile'];
	}
	else
	{
		if(file_exists("../language/admin-lang-english.php"))
		{
			$admin_lang_file_name = "admin-lang-english";
		}
		else
		{
			echo '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
					 "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
					<html lang="en" xml:lang="en">
					<head><title="Error, missing language file"></head><body>
					<hr/><p style="color:black;font-weight:bold;margin-left:20%;font-family:verdana,arial,sans-serif;">Attention! Take care, that at least the file <br /><br />
					<i style="color:red;font-size:bigger">admin-lang-english.php</i><br />
					<br />sits in the directory <i style="color:red;font-size:bigger">language</i>.<br /><br />
					You can find this file in the Pixelpost-ZIP-File in the directory <i style="color:red;font-size:bigger">language</i>.<br />
					<br />Please upload it to your server!</p><hr/></body></html>';
			exit;
		}
	}
}

require_once("../language/".$admin_lang_file_name.".php");

/**
 * Check if the language files for the public part exist
 *
 */
if(pp_language_name_ok($cfgrow['langfile']) && file_exists("../language/lang-".$cfgrow['langfile'].".php"))
{
	require_once("../language/lang-".$cfgrow['langfile'].".php");
}
else
{
	echo '<b>$admin_lang_error :</b><br />$admin_start_1 <b>"lang-' .$cfgrow['langfile'] .'.php"</b> $admin_start_2';
	exit;
}

/************************ BEGINNING OF LOGIN STUFF ************************/

pp_try_remember_login($cfgrow);

if(pp_is_post() AND isset($_POST['x']) AND $_POST['x'] == "logout")
{
	pp_require_csrf();
	pp_logout_admin();
	header("Location:index.php");
	exit;
}

// forgot password and reset-token handling
include_once('pass_recovery.php');

if(isset($_GET['x'],$_POST['user'],$_POST['password']) AND $_GET['x'] == "login")
{
	pp_require_csrf();
	if (pp_auth_rate_limited('login', PP_LOGIN_MAX_ATTEMPTS, PP_LOGIN_WINDOW_SECONDS))
	{
		$loginmessage = "$admin_lang_login_rate_limited <br /><br />";
	}
	elseif(($cfgrow['admin'] === $_POST['user']) AND pp_password_verify($_POST['password'], $cfgrow['password']))
	{
		unset($login);
		pp_login_admin(isset($_POST['remember']) AND $_POST['remember'] == 'on');
		header("Location:index.php");
		exit;
	}
	else
	{
		pp_auth_record_attempt('login');
		$loginmessage = "$admin_start_userpw <br /><a href='#' onclick=\"flip('askforpass'); return false;\">$admin_start_pw_forgot</a><br /><br />";
	}
}

if(!pp_is_admin())
{
	$login = "true";
}
elseif(version_compare((string) $installed_version, '2.0.0', '<'))
{
	header("Location: install.php");
	exit;
}
elseif($_SERVER['REQUEST_METHOD'] === 'POST')
{
	pp_require_csrf();
}

/************************ END OF LOGIN STUFF ************************/

//------------- addons in admin panel begins
// refresh the addons table
//$dir = "../addons/";
refresh_addons_table(ADDON_DIR);

$addon_admin_functions = array(0 => array('function_name' => '','workspace' => '','menu_name' => '','submenu_name' => ''));
create_admin_addon_array();

if($cfgrow['crop']=="12c" && pp_is_admin())
{
	require("../includes/12cropimageinc.php");
}
//------------- addons in admin panel ends


// anti "image autodelete" security solution (i.e. after image update there is ?view=images&x=update&imageid=302 in URL;
// when you hit this adres directly image will be erased)
if(isset($_GET['x']) AND $_GET['x'] == "update" && !isset($_POST['comments_settings']))
{
		header("Location: index.php?view=images");
		die();
}

// Prevent misuse of HTML in the title
$cfgrow['sitetitle'] = htmlspecialchars($cfgrow['sitetitle'],ENT_NOQUOTES);
$admin_html_lang = pp_admin_html_lang(isset($cfgrow['admin_langfile']) ? $cfgrow['admin_langfile'] : 'english');
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="<?php echo pp_h($admin_html_lang); ?>" xml:lang="<?php echo pp_h($admin_html_lang); ?>">
<head>
<title><?php echo $cfgrow['sitetitle'];?> <?php echo $admin_start_browser_title;?></title>
<meta http-equiv="content-type" content="text/html; charset=UTF-8" />
<meta name="robots" content="noindex" />
<meta http-equiv="cache-control" content="no-cache" />
<meta http-equiv="pragma" content="no-cache" />
<link rel="stylesheet" type="text/css" href="admin_index.css" />
<script src="script.js" type="text/javascript"></script>
<script type="text/javascript">
function confirmDeleteImg()
{
var agree=confirm("<?php echo $admin_lang_imgedit_js_del_im;?>");
if (agree) return true ;
else return false ;
}

function confirmDeleteComment()
{
var agree2=confirm("<?php echo $admin_lang_cmnt_js_del_comm;?>");
if (agree2) return true ;
else  return false ;
}
var installed_ver = <?php echo $installed_version;?>;
</script>

<?php
if($cfgrow['crop'] == "12c" AND !isset($_GET['view']) AND isset($_GET['x']) AND $_GET['x'] == 'save'  OR  $cfgrow['crop'] == "12c" AND isset($_GET['view']) AND $_GET['view'] == "images" AND isset($_GET['id']))
{
	require_once("../includes/12cropimageincscripts.php");
}
eval_addon_admin_workspace_menu('admin_html_head');
?>

</head>
<body>
<div id="wrapper">

<?php
if(isset($login) && $login == "true")
{
    ob_start();
    ?>
	<div id="header">
<a href="index.php"><?php echo $admin_start_admin_1;?></a>&nbsp;<?php echo $admin_start_admin_2;?> <a href="../" title="<?php echo $admin_start_pp_tit;?>"><?php echo $cfgrow['sitetitle']; ?></a>
</div>
    <div id="caption">
   <?php echo $admin_start_welcome;?>
    </div>
    <div class='jcaption'>
   <?php echo $admin_start_cookie; ?>
    </div>
    <div class="content">
    <form method="post" action="<?php echo PHP_SELF; ?>?x=login" accept-charset="UTF-8">
    <?php echo pp_csrf_field(); ?>
    <label for="admin-user"><?php echo $admin_start_username;?></label> <br />
    <input type="text" name="user" id="admin-user" class="input" /><br /><br />
    <label for="admin-password"><?php echo $admin_start_pw;?></label> <br />
    <input type="password" name="password" id="admin-password" class="input" /><br /><br />
    <label for="admin-remember"><?php echo $admin_start_remember;?></label>
    <input type="checkbox" name="remember" id="admin-remember" class="input" /><br /><br />
    <input type="submit" value="Login" /><br /><br />
    <?php echo $loginmessage; ?>
    </form>
    <div id='askforpass'><script type='text/javascript'>flip('askforpass');</script>
    <hr />
    <?php echo $admin_start_pw_recover;?>
    <form method='post' action='?x=passreminder' accept-charset='UTF-8'>
    <?php echo pp_csrf_field(); ?>
    <label for="recover-user"><?php echo $admin_start_username;?></label><br /> <input type="text" name="user" id="recover-user" class="input" /><br /><br />
    <label for="recover-email"><?php echo $admin_start_email;?></label><br /> <input type='text' name='reminderemail' id="recover-email" value='<?php echo $admin_start_email_button;?>' />
    <input type='submit' value='<?php echo $admin_start_pw_button;?>' />
    </form></div>
    </div></div>
	 </body></html>
    <?php
    echo ob_get_clean();
    exit();
}

ob_start();
?>

<div id="header">
<a href="index.php"><?php echo $admin_start_admin_1;?></a>&nbsp;<?php echo $admin_start_admin_2;?> <a href="../" title="<?php echo $admin_start_pp_tit;?>"><?php echo $cfgrow['sitetitle']; ?></a>
</div>

<div id="navigation">
<a href="<?php echo PHP_SELF; ?>"><?php echo $admin_lang_new_image; ?></a>
<a href="<?php echo PHP_SELF; ?>?view=images"><?php echo $admin_lang_images ?></a>
<a href="<?php echo PHP_SELF; ?>?view=categories"><?php echo $admin_lang_categories ?></a>
<a href="<?php echo PHP_SELF; ?>?view=comments"><?php echo $admin_lang_comments ?></a>
<a href="<?php echo PHP_SELF; ?>?view=options"><?php echo $admin_lang_options ?></a>
<a href="<?php echo PHP_SELF; ?>?view=info"><?php echo $admin_lang_general_info ?></a>
<a href="<?php echo PHP_SELF; ?>?view=addons"><?php echo $admin_lang_addons ?></a>
<?php eval_addon_admin_workspace_menu('admin_main_menu'); ?>
<form method="post" action="<?php echo PHP_SELF; ?>" class="logout-form" accept-charset="UTF-8">
<input type="hidden" name="x" value="logout" />
<button type="submit"><?php echo $admin_lang_logout ?></button>
</form>
</div>

<?php
// new image
require_once('new_image.php');

// view = addons
require_once('view_addons.php');

// options
require_once('options.php');

// view=images
require_once('images_edit.php');

// view=comments
require_once('comments.php');

// view=info
require_once('view_info.php');


// view=categories
require_once('categories.php');

eval_addon_admin_workspace_menu('admin_main_menu_contents');

?>
</div>
</body></html>
<?php
echo pp_csrf_inject_forms(ob_get_clean());
