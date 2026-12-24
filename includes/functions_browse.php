<?php
require_once __DIR__ . '/deny_direct.php';
pp_deny_direct_file(__FILE__);
// SVN file version:
// $Id$

if(isset($_GET['x']) && $_GET['x'] == "browse")
{
	$thumb_output = "";
	$where = "";
	
	$headline_selection = pp_sql_headline_column($language_abr, $default_language_abr);
	$sort_by = pp_sql_order_column($cfgrow['display_sort_by']);
	$display_order = ($cfgrow['display_order']=='default') ? 'DESC' : 'ASC';
	$display_order = pp_sql_order_direction($display_order);
	
	$pp_cat = 0;
	if(isset($_GET['category']) && is_numeric($_GET['category']) && (int) $_GET['category'] > 0)
	{
		$pp_cat = (int) $_GET['category'];
	}
	
	if($pp_cat > 0)
	{
		// Modified from Mark Lewin's hack for multiple categories
		$query = pp_query(
		"SELECT 1,t2.id,{$headline_selection},image,datetime FROM  {$pixelpost_db_prefix}catassoc as t1
			INNER JOIN {$pixelpost_db_prefix}pixelpost t2 on t2.id = t1.image_id
		WHERE t1.cat_id = ? AND (datetime<=?)
		ORDER BY ".$sort_by." ".$display_order
		, array($pp_cat, $cdate));
		
		$lookingfor = 1;
	}
	elseif(isset($_GET['archivedate']) && pp_eregi("^[0-9]{4}-[0-9]{2}$", $_GET['archivedate']))
	{
		$query = pp_query("SELECT 1,id,{$headline_selection},image, datetime FROM ".$pixelpost_db_prefix."pixelpost WHERE (datetime<=?) AND (DATE_FORMAT(datetime, '%Y-%m')=?) ORDER BY ".$sort_by." ".$display_order, array($cdate, $_GET['archivedate']));
		$lookingfor = 1;
	}
	elseif(isset($_POST['category']) && is_array($_POST['category']))
	{
		$lookingfor = 0;
		$params = array($cdate);
		$placeholders = array();

		foreach( $_POST['category'] as $cat)
		{
			$placeholders[] = "t1.cat_id=?";
			$params[] = (int) $cat;
			$lookingfor++;
		}

		$where = $placeholders ? '('.implode(' OR ', $placeholders).')' : '0';
		$querystr = "SELECT COUNT(t1.id), t2.id,{$headline_selection},image,datetime
									FROM {$pixelpost_db_prefix}catassoc AS t1
									INNER JOIN {$pixelpost_db_prefix}pixelpost t2 ON t2.id = t1.image_id
									WHERE (datetime<=?) AND
									$where
									GROUP BY t2.id
									ORDER BY ".$sort_by." ".$display_order;
		$query = pp_query($querystr, $params);
	}
	elseif(isset($_GET['tag']) && is_string($_GET['tag']) && preg_match('/^[a-zA-Z0-9_ \\-\\pL ]+$/u', $_GET['tag']))
	{
		$lookingfor = 1;
		$default_language_abr = strtolower($PP_supp_lang[$cfgrow['langfile']][0]);
		$tag_column = pp_sql_tag_column($language_abr, $default_language_abr);

		$querystr = "SELECT 1, t1.id,t1.{$headline_selection},t1.image, t1.datetime
		FROM {$pixelpost_db_prefix}pixelpost AS t1, {$pixelpost_db_prefix}tags AS t2
		WHERE (t1.datetime<=?)
		$where
		AND (t1.id = t2.img_id)
		AND (t2.`{$tag_column}` = ?)
		GROUP BY t1.id
		ORDER BY t1.".$sort_by." ".$display_order;
		$query = pp_query($querystr, array($cdate, $_GET['tag']));
	}
	else
	{
		$lookingfor = 1;
 		$query = pp_query("SELECT 1,id,{$headline_selection},image,datetime FROM ".$pixelpost_db_prefix."pixelpost WHERE (datetime<=?) ORDER BY ".$sort_by." ".$display_order, array($cdate));
	}


	while(list($count,$id,$title,$name,$datetime) = pp_fetch_row($query))
	{
		if( $count != $lookingfor) continue;   // Major hack for the browse filters.

		$title = pullout($title);
		$title = htmlspecialchars($title,ENT_QUOTES);
		$thumbnail = ltrim($cfgrow['thumbnailpath'], "./")."thumb_".$name;
		$thumbnail_extra = getimagesize($thumbnail);
		$local_width = $thumbnail_extra['0'];
		$local_height = $thumbnail_extra['1'];
		$thumb_output .= "<a href=\"$showprefix$id\"><img src=\"$thumbnail\" alt=\"$title\" title=\"$title\" width=\"$local_width\" height=\"$local_height\" class=\"thumbnails\" /></a>";
	}

  $tpl = pp_ereg_replace("<THUMBNAILS>",$thumb_output,$tpl);
}

// build browse menu
if (!isset($pp_cat)) {
	$pp_cat = 0;
}
$browse_filter_active = (isset($_GET['tag']) && $_GET['tag'] !== '') || (isset($_GET['archivedate']) && $_GET['archivedate'] !== '');
$all_selected = ($pp_cat === 0 && !$browse_filter_active) ? " selected=\"selected\"" : "";
$browse_select = "<select name='browse' onchange='self.location.href=this.options[this.selectedIndex].value;'><option value=''>$lang_browse_select_category</option><option value='index.php?x=browse&amp;category='$all_selected>$lang_browse_all</option>";
$query = pp_query("SELECT * FROM ".$pixelpost_db_prefix."categories ORDER BY name");

while(list($id,$name, $alt_name) = pp_fetch_row($query))
{
	if ($language_abr == $default_language_abr)
	{
  	$name = pullout($name);
	}
	else
	{
  	$name = pullout($alt_name);
  }
	$cat_selected = ($pp_cat === (int) $id) ? " selected=\"selected\"" : "";
	$browse_select .= "<option value='index.php?x=browse&amp;category=$id'$cat_selected>$name</option>";
}
$browse_select .= "</select>";
$tpl = pp_ereg_replace("<BROWSE_CATEGORIES>",$browse_select,$tpl);

$browse_order_by = ($language_abr == $default_language_abr) ? 'name' : 'alt_name';

// build browse checkboxes
$checkboxes = "<form method='post' action='index.php?x=browse'>";
$query = pp_query("SELECT * FROM ".$pixelpost_db_prefix."categories ORDER BY ".$browse_order_by);

while(list($id,$name,$alt_name) = pp_fetch_row($query))
{
	if ($language_abr == $default_language_abr)
	{
  	$name = pullout($name);
	}
	else
	{
  	$name = pullout($alt_name);
  }

	$checkbox_checked = "";

	if(isset($category)&&is_array($category)&& in_array($id,$category))	$checkbox_checked = "checked";

	$checkboxes .= "<input type='checkbox' name='category[]' value='$id' $checkbox_checked />$name&nbsp;&nbsp;&nbsp;\n";
}

$checkboxes .= "<input type='submit' value='Filter' /></form>";
$tpl = pp_ereg_replace("<BROWSE_CHECKBOXLIST>",$checkboxes,$tpl);

?>
