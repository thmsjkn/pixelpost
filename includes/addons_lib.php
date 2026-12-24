<?php
require_once __DIR__ . '/deny_direct.php';
pp_deny_direct_file(__FILE__);
// SVN file version:
// $Id$

$query_ad_s = "SELECT * FROM {$pixelpost_db_prefix}addons WHERE status='on' AND (type = 'normal' OR type='admin')";
//basically frontpage addons have been sucked in already at the beginning.
$query_ad_s = pp_query($query_ad_s);
$addon_dir = "addons/";
while (list($id,$filename,$status)= pp_fetch_row($query_ad_s))
{
	if (file_exists($addon_dir.$filename.".php")){
		include_once($addon_dir.$filename.".php");
	}
}
?>