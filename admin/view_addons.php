<?php

// SVN file version:
// $Id$

pp_require_admin();

// view = addons

if(isset($_GET['view']) AND $_GET['view'] == "addons") {

// update status of addons
if (pp_is_post() && isset($_POST['turnoff']) && pp_addon_filename_ok($_POST['turnoff'])){
// turn off the addon
	$addon_name = $_POST['turnoff'];

	$query_ad_s = pp_query("update {$pixelpost_db_prefix}addons set status='off' where addon_name=?", array($addon_name));
	if (pp_db_error())
		echo pp_h($admin_lang_failed_addonstatus . $addon_name);
}

// update status of addons
if (pp_is_post() && isset($_POST['turnon']) && pp_addon_filename_ok($_POST['turnon'])){
// trun off the addon
	$addon_name = $_POST['turnon'];
	$query_ad_s = pp_query("update {$pixelpost_db_prefix}addons set status='on' where addon_name=?", array($addon_name));
	if (pp_db_error())
		echo pp_h($admin_lang_failed_addonstatus . $addon_name);
}
    echo "<div id='caption'>
    $admin_lang_addon_title
    </div>";
    //$dir = "../addons/";
    $query_ad_s = "select id,addon_name,status from {$pixelpost_db_prefix}addons ORDER BY `status` DESC ";
		$query_ad_s = pp_query($query_ad_s);
		while (list($id,$addonfilename,$status)= pp_fetch_row($query_ad_s))	{
			if (!pp_addon_filename_ok($addonfilename)) {
				continue;
			}
			if (file_exists(ADDON_DIR.$addonfilename.".php")){
				// check if we can read the file
				if (is_readable(ADDON_DIR.$addonfilename.".php")) {
					include(ADDON_DIR.$addonfilename.".php");
					//build the addon_on & addon_off arrays
					if (!isset($addon_description)) $addon_description="This addon provides no further information. Please have a look into the addon file for what it is meant to be and blame the addon author for that.";
					if (!isset($addon_version)) $addon_version="?";
					if (!isset($addon_name)) $addon_name="no name specified";
					$status = strtoupper($status);
					if ($status=='ON'){
						$addon_on[$addon_name] = array("status" => $status, "addon_description" => $addon_description, "addon_version" => $addon_version, "filename" => $addonfilename);
					}else{
						$addon_off[$addon_name] = array("status" => $status, "addon_description" => $addon_description, "addon_version" => $addon_version, "filename" => $addonfilename);
					}
				}else{
					// we cannot read the file so we cannot include it. Show error messages to the user.
					$addon_error[$addonfilename] = array("status" => $status, "addon_description" => $admin_lang_pp_addon_error, "addon_version" => "?", "filename" => $addonfilename);
				}					
			}
			unset($addon_name);
			unset($addon_description);
			unset($addon_version);
		}
		if (isset($addon_on)) ksort($addon_on);
		if (isset($addon_off)) ksort($addon_off);
		if (isset($addon_error)) ksort($addon_error);
		if ((isset($addon_on)) && (isset($addon_off))) $addon_list = array_merge($addon_on, $addon_off);
		elseif (isset($addon_on)) $addon_list = $addon_on;
		elseif (isset($addon_off)) $addon_list = $addon_off;
		if (!isset($addon_list) || !is_array($addon_list)) $addon_list = array();
		foreach ($addon_list as $addon_name => $addon_details){
			$addon_name_h = pp_h($addon_name);
			$addon_file_h = pp_h($addon_details['filename']);
			$addon_version_h = pp_h($addon_details['addon_version']);
			$addon_status_h = pp_h($addon_details['status']);
			
			if ($addon_details['status']=='ON'){
				echo "<div class='addon_on'>".$addon_name_h." <i>(".$addon_file_h." - version ".$addon_version_h.")";
				$toecho_ad_s = " - status: <form method='post' action='index.php?view=addons' class='addon-toggle' accept-charset='UTF-8'><input type='hidden' name='turnoff' value='".$addon_file_h."' /><button type='submit' class='link-button' title='$admin_lang_addon_off'>".$addon_status_h."</button></form>";
			}else{
				echo "<div class='addon_off'>".$addon_name_h." <i>(".$addon_file_h." - version ".$addon_version_h.")";
				$toecho_ad_s = " - status: <form method='post' action='index.php?view=addons' class='addon-toggle' accept-charset='UTF-8'><input type='hidden' name='turnon' value='".$addon_file_h."' /><button type='submit' class='link-button' title='$admin_lang_addon_on'>".$addon_status_h."</button></form>";
			}
			echo $toecho_ad_s."
			</i></div>";
			if ($addon_details['status']=='ON'){
				echo "<div class='content'>\n";
				echo $addon_details['addon_description'];
				echo "</div><p />";
			}else{
				echo "<br />";
			}
	  }
	  // display error addons
	  if (isset($addon_error)){
  	  foreach ($addon_error as $addon_name => $addon_details)	{
  			echo "<div class='addon_error'><strong>ERROR: </strong>".pp_h($addon_details['filename'])."</div>";
  			echo "<div class='content'>\n";
  			echo $addon_details['addon_description'];
  			echo "</div><p />";
  	  }
	  }
	  
    // done
	} // end addons
?>
