# Legacy API inventory

Checklist of PixelPost 1.7 sites that block PHP 8.4 / 8.6 or the PixelPost 2.0 security work.
Generated for Phase 0. Update this file as sites are removed.

Phase 1 status: `ereg*`, `split()`, `each()`, magic quotes, and curly string offsets were replaced or removed.

Phase 2 status: application and test code no longer call `mysql_*`. Queries go through the PDO helper in `includes/db.php`. The Phase 0 listings below are the original inventory.

Scope: `*.php` and `*.inc` in the application tree.

## mysql_*

- Occurrences: 557
- Files: 31

### `index.php`

- [ ] L175:

```php
$query = mysql_query("SELECT * FROM `".$pixelpost_db_prefix."localization`");
```

- [ ] L176:

```php
$row   = mysql_fetch_array($query,MYSQL_ASSOC);
```

- [ ] L668:

```php
			$thumbs_ahead = mysql_query("SELECT `id`,`headline`,`alt_headline`,`image` FROM `".$pixelpost_db_prefix."pixelpost` WHERE (`datetime` > '$image_datetime') AND (`datetime` <= '$cdate') ORDER BY `datetime` ASC LIMIT 0,$aheadlimit");
```

- [ ] L670:

```php
			while(list($id,$headline,$alt_headline,$image) = mysql_fetch_row($thumbs_ahead))
```

- [ ] L687:

```php
			$thumbs_behind = mysql_query("SELECT `id`,`headline`,`alt_headline`,`image` FROM `".$pixelpost_db_prefix."pixelpost` WHERE (`datetime` < '$image_datetime') AND (`datetime` <= '$cdate') ORDER BY `datetime` DESC LIMIT 0,$behindlimit");
```

- [ ] L689:

```php
			while(list($id,$headline,$alt_headline,$image) = mysql_fetch_row($thumbs_behind)) {
```

- [ ] L715:

```php
	$query = mysql_query("SELECT t1.cat_id,t2.name,t2.alt_name FROM `".$pixelpost_db_prefix."catassoc` AS t1 INNER JOIN `".$pixelpost_db_prefix."categories` t2 ON t1.cat_id = t2.id WHERE t1.image_id = '$image_id' ORDER BY t2.name");
```

- [ ] L721:

```php
	while(list($cat_id,$name,$alt_name) = mysql_fetch_row($query))
```

### `admin/categories.php`

- [ ] L104:

```php
	$query = mysql_query("select * from ".$pixelpost_db_prefix."categories order by name");
```

- [ ] L105:

```php
	while(list($id,$name,$alt_name) = mysql_fetch_row($query))
```

- [ ] L133:

```php
	$query = mysql_query("select * from ".$pixelpost_db_prefix."categories order by name");
```

- [ ] L134:

```php
	while(list($id,$name,$alt_name) = mysql_fetch_row($query))
```

### `admin/index.php`

- [ ] L99:

```php
if($cfgquery = mysql_query("SELECT * FROM `".$pixelpost_db_prefix."config`"))
```

- [ ] L101:

```php
	$cfgrow = mysql_fetch_assoc($cfgquery);
```

### `admin/view_info.php`

- [ ] L34:

```php
  if($cfgquery = mysql_query("select * from ".$pixelpost_db_prefix."config"))	$cfgrow = mysql_fetch_assoc($cfgquery);
```

- [ ] L40:

```php
	$mysql_version = mysql_get_server_info();
```

- [ ] L207:

```php
    $query = mysql_query("select distinct referer from ".$pixelpost_db_prefix."visitors where (referer!='') AND (datetime>'$from_date')");
```

- [ ] L208:

```php
    while(list($nreferer) = mysql_fetch_row($query)) {
```

- [ ] L216:

```php
	    	$value=mysql_real_escape_string($value);
```

### `admin/images_edit.php`

- [ ] L67:

```php
        mysql_query($query) or die(mysql_error());
```

- [ ] L71:

```php
        mysql_query($query2) or die(mysql_error());
```

- [ ] L74:

```php
        mysql_query($query3) or die(mysql_error());
```

- [ ] L215:

```php
                $query = @mysql_query($query);
```

- [ ] L234:

```php
            $query = mysql_query("select datetime + INTERVAL " . $cfgrow['daysafterlastpost'] . " DAY from " . $pixelpost_db_prefix . "pixelpost order by datetime desc limit 1");
```

- [ ] L235:

```php
            $row = mysql_fetch_row($query);
```

- [ ] L247:

```php
                    $query = mysql_query("select exif_info from " . $pixelpost_db_prefix . "pixelpost where id = '" . $getid . "'");
```

- [ ] L248:

```php
                    $exif_image = mysql_fetch_row($query);
```

- [ ] L268:

```php
        $result = mysql_query($query) || ("Error: " . mysql_error());
```

- [ ] L335:

```php
            $result = mysql_query($query_st) || die("Error: " . mysql_error());
```

- [ ] L339:

```php
        $result = mysql_query($query) || ("Error: " . mysql_error() . $admin_lang_imgedit_db_error);
```

- [ ] L361:

```php
        $result = mysql_query($query) || ("Error: " . mysql_error());
```

- [ ] L364:

```php
        $result = mysql_query($query) || ("Error: " . mysql_error());
```

- [ ] L366:

```php
        $result = mysql_query($query) || ("Error: " . mysql_error());
```

- [ ] L493:

```php
        $query = mysql_query("select * from " . $pixelpost_db_prefix . "categories order by name");
```

- [ ] L494:

```php
        while (list($id, $name) = mysql_fetch_row($query))
```

- [ ] L500:

```php
        $query = mysql_query("select distinct tag from " . $pixelpost_db_prefix . "tags WHERE tag NOT LIKE '' order by tag");
```

- [ ] L501:

```php
        while (list($tag) = mysql_fetch_row($query))
```

- [ ] L509:

```php
            $query = mysql_query("select distinct alt_tag from " . $pixelpost_db_prefix . "tags WHERE alt_tag NOT LIKE '' order by alt_tag");
```

- [ ] L510:

```php
            while (list($alt_tag) = mysql_fetch_row($query))
```

- [ ] L517:

```php
        $query = mysql_query("select distinct DATE_FORMAT(datetime, '%Y-%m') as fmonth from " . $pixelpost_db_prefix . "pixelpost order by datetime desc");
```

- [ ] L518:

```php
        while (list($fmonth) = mysql_fetch_row($query))
```

- [ ] L601:

```php
        $query = mysql_query("select * from " . $pixelpost_db_prefix . "categories order by name");
```

- [ ] L603:

```php
        while (list($id, $name) = mysql_fetch_row($query))
```

- [ ] L686:

```php
        $images = mysql_query($query);
```

- [ ] L688:

```php
        while (list($id, $datetime, $headline, $body, $image, $category, $alt_headline) = mysql_fetch_row($images))
```

- [ ] L722:

```php
            $category_list = mysql_query("SELECT t2.name FROM " . $pixelpost_db_prefix . "catassoc t1 INNER JOIN " . $pixelpost_db_prefix . "categories t2 ON t1.cat_id = t2.id WHERE t1.image_id = '$id' ORDER BY t2.name ");
```

- [ ] L724:

```php
            while (list($category_name) = mysql_fetch_row($category_list))
```

- [ ] L787:

```php
		$query = mysql_query("SELECT `cat_id` FROM " . $pixelpost_db_prefix . "catassoc where image_id='$getid'");
```

- [ ] L788:

```php
		while(list($cat_id) = mysql_fetch_row($query))
```

### `admin/install.php`

- [ ] L31:

```php
	if(@mysql_connect($pixelpost_db_host, $pixelpost_db_user, $pixelpost_db_pass)) {
```

- [ ] L33:

```php
		@mysql_select_db($pixelpost_db_pixelpost);
```

### `admin/new_image.php`

- [ ] L42:

```php
            $query = mysql_query("select datetime + INTERVAL " . $cfgrow['daysafterlastpost'] . " DAY from " . $pixelpost_db_prefix . "pixelpost order by datetime desc limit 1");
```

- [ ] L43:

```php
            $row = mysql_fetch_row($query);
```

- [ ] L158:

```php
            $result = mysql_query($query) || die("Error: " . mysql_error() . $admin_lang_ni_db_error);
```

- [ ] L160:

```php
            $theid = mysql_insert_id(); //Gets the id of the last added image to use in the next "insert"
```

- [ ] L173:

```php
                $result = mysql_query($query_st) || die("Error: " . mysql_error());
```

### `admin/view_addons.php`

- [ ] L21:

```php
	$query_ad_s = mysql_query($query_ad_s);
```

- [ ] L22:

```php
	if (mysql_error())
```

- [ ] L31:

```php
	$query_ad_s = mysql_query($query_ad_s);
```

- [ ] L32:

```php
	if (mysql_error())
```

- [ ] L40:

```php
		$query_ad_s = mysql_query($query_ad_s);
```

- [ ] L41:

```php
		while (list($id,$addonfilename,$status)= mysql_fetch_row($query_ad_s))	{
```

### `admin/comments.php`

- [ ] L57:

```php
			$query = mysql_query($query);
```

- [ ] L58:

```php
		$row = mysql_fetch_row($query);
```

- [ ] L72:

```php
			 $banlist = mysql_escape_string($banlist);
```

- [ ] L74:

```php
			 $banlist = mysql_real_escape_string($banlist);
```

- [ ] L77:

```php
		mysql_query($query) ;
```

- [ ] L78:

```php
		if ( mysql_error())
```

- [ ] L79:

```php
			$result .= "$admin_lang_cmnt_error_blacklist".mysql_error()."<br/>";
```

- [ ] L91:

```php
			 $banlist = mysql_escape_string($banlist);
```

- [ ] L93:

```php
			 $banlist = mysql_real_escape_string($banlist);
```

- [ ] L96:

```php
		mysql_query($query) ;
```

- [ ] L97:

```php
		if ( mysql_error())
```

- [ ] L98:

```php
			$result .= "$admin_lang_cmnt_error_banlist".mysql_error()."<br/>";
```

- [ ] L248:

```php
        $images = mysql_query($query);
```

- [ ] L250:

```php
  while( $row = mysql_fetch_assoc($images)) {
```

### `admin/pass_recovery.php`

- [ ] L35:

```php
		if(mysql_query($query))
```

- [ ] L56:

```php
			$dberror = mysql_error();
```

### `admin/options.php`

- [ ] L231:

```php
				$image	= mysql_query("SELECT `image` FROM `{$pixelpost_db_prefix}pixelpost`");
```

- [ ] L236:

```php
				while($row = mysql_fetch_assoc($image))
```

- [ ] L441:

```php
				$query = mysql_query("SELECT * FROM `".$pixelpost_db_prefix."localization`");
```

- [ ] L442:

```php
				$row   = mysql_fetch_array($query,MYSQL_ASSOC);
```

- [ ] L493:

```php
					$query = mysql_query("SELECT `user_supp_lang` FROM `".$pixelpost_db_prefix."localization`");
```

- [ ] L494:

```php
					$row   = mysql_fetch_array($query,MYSQL_ASSOC);
```

- [ ] L516:

```php
					$query = mysql_query("UPDATE `".$pixelpost_db_prefix."localization` SET `user_supp_lang` = '$user_supp_lang_new' WHERE `id` = '1'");
```

- [ ] L534:

```php
			$query = mysql_query("SELECT `user_supp_lang` FROM `".$pixelpost_db_prefix."localization`");
```

- [ ] L535:

```php
			$row   = mysql_fetch_array($query,MYSQL_ASSOC);
```

- [ ] L561:

```php
			$query = mysql_query("UPDATE `".$pixelpost_db_prefix."localization` SET `user_supp_lang` = '$user_supp_lang_new' WHERE `id` = '1'");
```

- [ ] L682:

```php
	if($cfgquery = mysql_query("SELECT * FROM `".$pixelpost_db_prefix."config`"))
```

- [ ] L684:

```php
		$cfgrow = mysql_fetch_assoc($cfgquery);
```

- [ ] L1813:

```php
		$query = mysql_query("SELECT * FROM `".$pixelpost_db_prefix."localization`");
```

- [ ] L1814:

```php
		$row   = mysql_fetch_array($query,MYSQL_ASSOC);
```

- [ ] L1975:

```php
	$result	= mysql_query($query)or die( mysql_error());
```

- [ ] L1976:

```php
	if($row = mysql_fetch_row($result))
```

### `admin/install/install_functions.php`

- [ ] L497:

```php
	if(!@mysql_connect($db_host, $db_user, $db_pass)){
```

- [ ] L499:

```php
		$error[] = "&nbsp;".$lang_db_conn_error."&nbsp;".mysql_error();
```

- [ ] L502:

```php
	if(!@mysql_select_db($db_name)){
```

- [ ] L504:

```php
		$error[] = "&nbsp;".$lang_db_conn_error."&nbsp;".mysql_error();
```

- [ ] L885:

```php
	$query = mysql_query("UPDATE {$prefix}config SET
```

- [ ] L895:

```php
	") or die("Error: ". mysql_error());
```

- [ ] L907:

```php
	$result = mysql_query("SELECT count(`status`) as `total` FROM `{$prefix}addons` WHERE `status` = 'on'");
```

- [ ] L909:

```php
	while($row = mysql_fetch_assoc($result)) {
```

- [ ] L914:

```php
    		mysql_query("ALTER TABLE `{$prefix}addons` ADD `status_backup` VARCHAR(3) NOT NULL DEFAULT 'on'");
```

- [ ] L917:

```php
    		mysql_query("UPDATE `{$prefix}addons` SET `status_backup` = `status`");
```

- [ ] L920:

```php
    		mysql_query("UPDATE `{$prefix}addons` SET `status` = 'off'");
```

- [ ] L945:

```php
    	mysql_query("UPDATE `{$prefix}addons` SET `status` = `status_backup`, `status_backup` = 'res' WHERE `addon_name` = '{$addon_name}'");
```

- [ ] L949:

```php
	$result   = mysql_query("SELECT `addon_name` FROM `{$prefix}addons` where `status_backup` = 'on'");
```

- [ ] L950:

```php
	$num_rows = @mysql_num_rows($result);
```

- [ ] L953:

```php
	mysql_query("ALTER TABLE `{$prefix}addons` DROP `status_backup`");
```

- [ ] L960:

```php
		while($row = mysql_fetch_array($result,MYSQL_ASSOC)) {
```

- [ ] L1029:

```php
	$result = mysql_query("SELECT `password` FROM `{$prefix}config` LIMIT 1")or die("MySQL Error: ". mysql_error());
```

- [ ] L1031:

```php
	if($row = mysql_fetch_array($result,MYSQL_ASSOC)) {
```

- [ ] L1035:

```php
		mysql_query("UPDATE `{$prefix}config` SET `password` = MD5('$adm_pass') LIMIT 1")or die("MySQL Error: ". mysql_error());
```

### `addons/calendar.php`

- [ ] L64:

```php
		$query22 = mysql_query("select cat_id from ".$pixelpost_db_prefix."catassoc where image_id='$showimage'");
```

- [ ] L65:

```php
		while(list($cat_id) = mysql_fetch_row($query22)) {
```

- [ ] L101:

```php
	$query2 = mysql_query("select * from ".$pixelpost_db_prefix."pixelpost where id='$showimage'");
```

- [ ] L102:

```php
	while(list($img_id,$img_datetime) = mysql_fetch_row($query2)) {
```

- [ ] L118:

```php
	$query2 = mysql_query("SELECT a.* FROM ".$pixelpost_db_prefix."pixelpost a, ".$pixelpost_db_prefix."catassoc b WHERE b.cat_id = '" . $_GET["category"] . "' AND a.id = b.image_id AND (a.datetime like '$prev_browsing_month_day%') ORDER BY a.datetime desc limit 1");
```

- [ ] L121:

```php
	$query2 = mysql_query("select * from ".$pixelpost_db_prefix."pixelpost where datetime like '$prev_browsing_month_day%' order by datetime desc limit 1");
```

- [ ] L124:

```php
	while(list($img_id,$img_datetime) = mysql_fetch_row($query2)) {
```

- [ ] L132:

```php
	$query3 = mysql_query("SELECT a.* FROM ".$pixelpost_db_prefix."pixelpost a, ".$pixelpost_db_prefix."catassoc b WHERE b.cat_id = '" . $_GET["category"] . "' AND a.id = b.image_id AND (a.datetime like '$next_browsing_month_day%') ORDER BY a.datetime desc limit 1");
```

- [ ] L135:

```php
	$query3 = mysql_query("select * from ".$pixelpost_db_prefix."pixelpost where datetime like '$next_browsing_month_day%' order by datetime desc limit 1");
```

- [ ] L138:

```php
	while(list($img_id,$img_datetime) = mysql_fetch_row($query3)) {
```

- [ ] L213:

```php
	$query = mysql_query("SELECT a.* FROM ".$pixelpost_db_prefix."pixelpost a, ".$pixelpost_db_prefix."catassoc b WHERE b.cat_id = '" . $_GET["category"] . "' AND a.id = b.image_id AND (a.datetime like '$image_search%') and (a.datetime <= '$cdate') ORDER BY a.datetime");
```

- [ ] L216:

```php
	$query = mysql_query("select * from ".$pixelpost_db_prefix."pixelpost where (datetime like '$image_search%') and (datetime<='$cdate') order by datetime");
```

- [ ] L219:

```php
	while(list($img_id, $img_datetime, $img_headline, $img_body, $img_image) = mysql_fetch_row($query)) {
```

- [ ] L282:

```php
	$query = mysql_query("SELECT a.* FROM ".$pixelpost_db_prefix."pixelpost a, ".$pixelpost_db_prefix."catassoc b WHERE b.cat_id = '" . $_GET["category"] . "' AND a.id = b.image_id AND (a.datetime like '$image_search%') and (a.datetime <= '$cdate') ORDER BY a.datetime");
```

- [ ] L285:

```php
	$query = mysql_query("select * from ".$pixelpost_db_prefix."pixelpost where (datetime like '$image_search%') and (datetime<='$cdate') order by datetime");
```

- [ ] L288:

```php
	while(list($img_id, $img_datetime, $img_headline, $img_body, $img_image) = mysql_fetch_row($query)) {
```

### `addons/admin_ping.php`

- [ ] L68:

```php
	if( !mysql_query( $query))
```

- [ ] L75:

```php
		mysql_query( $query);
```

- [ ] L84:

```php
		if(version_compare(phpversion(),"4.3.0")=="-1")	$pinglist = mysql_escape_string($pinglist);
```

- [ ] L85:

```php
		else	$pinglist = mysql_real_escape_string($pinglist);
```

- [ ] L98:

```php
		mysql_query($query) or die( mysql_error());
```

- [ ] L103:

```php
	$result = mysql_query($query) or die( mysql_error());
```

- [ ] L105:

```php
	if( $row = mysql_fetch_row($result))
```

- [ ] L150:

```php
if( mysql_query( $query))
```

- [ ] L162:

```php
	$result = mysql_query($query) or die( mysql_error());
```

- [ ] L163:

```php
	if( $row = mysql_fetch_row($result))
```

### `addons/paged_archive.php`

- [ ] L79:

```php
	$result_id = mysql_list_fields( $pixelpost_db_pixelpost, $table);
```

- [ ] L81:

```php
	for($t = 0; $t < mysql_num_fields($result_id); $t++)
```

- [ ] L83:

```php
		if (strtolower( $fieldname) == strtolower(mysql_field_name($result_id, $t)))
```

- [ ] L94:

```php
	$result = mysql_query("ALTER TABLE $table ADD `maxpthumb` VARCHAR( 5) DEFAULT '100' NOT NULL ");
```

- [ ] L102:

```php
	$update = mysql_query($query);
```

- [ ] L158:

```php
$photonumb = mysql_query("SELECT count(*) AS count FROM ".$pixelpost_db_prefix."pixelpost WHERE datetime<='$datetime'");
```

- [ ] L159:

```php
$row = mysql_fetch_array($photonumb,MYSQL_ASSOC);
```

- [ ] L189:

```php
if ($language_abr == $default_language_abr)	$query = mysql_query("SELECT * FROM ".$pixelpost_db_prefix."categories ORDER BY name");
```

- [ ] L190:

```php
else	$query = mysql_query("SELECT * FROM ".$pixelpost_db_prefix."categories ORDER BY alt_name");
```

- [ ] L192:

```php
while(list($id, $name, $alt_name) = mysql_fetch_row($query))
```

- [ ] L200:

```php
	$count = mysql_query($queryr);
```

- [ ] L201:

```php
	$count = mysql_fetch_array($count,MYSQL_ASSOC);
```

- [ ] L232:

```php
	$query = mysql_query($query);
```

- [ ] L233:

```php
	while(list($thedate) = mysql_fetch_row($query))
```

- [ ] L236:

```php
		$count = mysql_query($query2);
```

- [ ] L237:

```php
		$count = mysql_fetch_array($count,MYSQL_ASSOC);
```

- [ ] L271:

```php
	$query = mysql_query("SELECT DISTINCT DATE_FORMAT(datetime, '%Y-%m') FROM ".$pixelpost_db_prefix."pixelpost ORDER BY datetime desc");
```

- [ ] L273:

```php
	while(list($thedate) = mysql_fetch_row($query))
```

- [ ] L276:

```php
		$count = mysql_query($query3);
```

- [ ] L277:

```php
		$count = mysql_fetch_array($count,MYSQL_ASSOC);
```

- [ ] L365:

```php
	$query = mysql_query($query);
```

- [ ] L374:

```php
		while(list($id,$title,$alt_title,$name,$date,$coms) = mysql_fetch_row($query))
```

- [ ] L390:

```php
		while(list($id,$title,$name) = mysql_fetch_row($query))
```

- [ ] L422:

```php
  	if ($language_abr == $default_language_abr)	$tag_selection = "AND (t2.tag = '" . mysql_real_escape_string($_GET['tag']) . "')";
```

- [ ] L423:

```php
	  else	$tag_selection = "AND (t2.alt_tag = '" . mysql_real_escape_string($_GET['tag']) . "')";
```

- [ ] L433:

```php
		$archivedate_start = mysql_real_escape_string($_GET['archivedate']) ."-01 00:00:00";
```

- [ ] L434:

```php
		$archivedate_end = mysql_real_escape_string($_GET['archivedate']) ."-31 23:59:59";
```

- [ ] L436:

```php
		$monthname = mysql_real_escape_string($_GET['monthname']);
```

- [ ] L446:

```php
	$photonumb = mysql_query($queryr);
```

- [ ] L447:

```php
	$row = mysql_fetch_array($photonumb,MYSQL_ASSOC);
```

- [ ] L472:

```php
			$Archive_pages_Links .= "<a href='index.php?x=browse&amp;tag=".mysql_real_escape_string($_GET['tag'])."&amp;pagenum=$temp'>$lang_previous</a> ";
```

- [ ] L505:

```php
				$Archive_pages_Links .= "<span class=\"archive_page_number\"><a href='index.php?x=browse&amp;tag=".mysql_real_escape_string($_GET['tag'])."&amp;pagenum=$pagecounter'>$pagecounter</a></span> ";
```

- [ ] L507:

```php
				$Archive_pages_Links .= "<span class=\"archive_active_page_number\"><a href='index.php?x=browse&amp;tag=".mysql_real_escape_string($_GET['tag'])."&amp;pagenum=$pagecounter'>$pagecounter</a></span> ";
```

- [ ] L520:

```php
			$archivedate=mysql_real_escape_string($_GET['archivedate']);
```

- [ ] L551:

```php
			$Archive_pages_Links .= "<a href='index.php?x=browse&amp;tag=".mysql_real_escape_string($_GET['tag'])."&amp;pagenum=$temp'>$lang_next</a>";
```

- [ ] L556:

```php
			$archivedate=mysql_real_escape_string($_GET['archivedate']);
```

- [ ] L567:

```php
			$query = mysql_query("SELECT name FROM ".$pixelpost_db_prefix."categories WHERE id='$cat_id' ORDER BY name");
```

- [ ] L568:

```php
			$images_category_or_date = mysql_fetch_array($query,MYSQL_ASSOC);
```

- [ ] L573:

```php
			$query = mysql_query("SELECT alt_name FROM ".$pixelpost_db_prefix."categories WHERE id='$cat_id' ORDER BY alt_name");
```

- [ ] L574:

```php
			$images_category_or_date = mysql_fetch_array($query,MYSQL_ASSOC);
```

- [ ] L580:

```php
		if (isset($_GET['tag']))	$images_category_or_date = mysql_real_escape_string($_GET['tag']);
```

- [ ] L582:

```php
			$images_category_or_date = mysql_real_escape_string($_GET['monthname']);
```

- [ ] L608:

```php
$query = mysql_query("SELECT * FROM ".$pixelpost_db_prefix."categories ORDER BY name");
```

- [ ] L610:

```php
while(list($id,$name,$alt_name) = mysql_fetch_row($query))
```

- [ ] L620:

```php
	$count = mysql_query($queryr);
```

- [ ] L621:

```php
	$count = mysql_fetch_array($count,MYSQL_ASSOC);
```

- [ ] L658:

```php
$tag_max = mysql_query($queryr);
```

- [ ] L659:

```php
$tag_max = mysql_fetch_row($tag_max);
```

- [ ] L674:

```php
$tags = mysql_query($queryr);
```

- [ ] L676:

```php
while(list($rank, $tag, $cnt)  = mysql_fetch_array($tags,MYSQL_NUM))
```

- [ ] L715:

```php
$tags = mysql_query($queryr);
```

- [ ] L721:

```php
if (@mysql_num_rows($tags)>0)
```

- [ ] L723:

```php
	while(list($tag)  = mysql_fetch_array($tags,MYSQL_BOTH))
```

- [ ] L754:

```php
$result = mysql_query($query);
```

- [ ] L755:

```php
$start = mysql_fetch_row($result);
```

- [ ] L777:

```php
			$cym = @mysql_fetch_array($result,MYSQL_NUM);
```

### `addons/copy_folder.php`

- [ ] L40:

```php
	$folder = mysql_real_escape_string($_POST['folder_path']);
```

- [ ] L45:

```php
	$catid = mysql_query($query);
```

- [ ] L46:

```php
	$catid = mysql_fetch_array($catid,MYSQL_ASSOC);
```

- [ ] L105:

```php
				$result = mysql_query($query);
```

- [ ] L106:

```php
				if (mysql_error())
```

- [ ] L108:

```php
					$Errors .= "Failed to insert $oldfile to db: ".mysql_error() ."<br/>";
```

- [ ] L113:

```php
				$theid = mysql_insert_id(); //Gets the id of the last added image to use in the next "insert"
```

- [ ] L119:

```php
						$query  ="INSERT INTO ".$pixelpost_db_prefix."catassoc(id,cat_id,image_id) VALUES(NULL,'".mysql_real_escape_string($val)."','$theid')";
```

- [ ] L120:

```php
						$result = mysql_query($query);
```

- [ ] L121:

```php
						if (mysql_error())
```

- [ ] L123:

```php
							$Errors .= "Insert categories to db error: ".mysql_error() ."<br/>";
```

- [ ] L132:

```php
				mysql_query("update ".$pixelpost_db_prefix."pixelpost set exif_info='$exif_info_db' where id='$theid'");
```

- [ ] L133:

```php
				if (mysql_error())
```

- [ ] L135:

```php
					$Errors .= "Insert EXIF information to db error: ".mysql_error() ."<br/>";
```

- [ ] L183:

```php
  $query = mysql_query("select * from ".$pixelpost_db_prefix."categories order by id asc LIMIT 0,1");
```

- [ ] L184:

```php
  list($firstid,$firstname) = mysql_fetch_row($query);
```

- [ ] L191:

```php
  $query = mysql_query("select id, name from ".$pixelpost_db_prefix."categories  order by name");
```

- [ ] L193:

```php
	while(list($id,$name) = mysql_fetch_row($query))
```

### `addons/admin_update_exif.php`

- [ ] L42:

```php
  $sql = mysql_query($query) or die("db error");
```

- [ ] L43:

```php
  while($row = mysql_fetch_array($sql,MYSQL_ASSOC))
```

- [ ] L47:

```php
		mysql_query("update ".$pixelpost_db_prefix."pixelpost set exif_info='$exif_info_db' where id='$id'");
```

- [ ] L57:

```php
	mysql_query("update ".$pixelpost_db_prefix."pixelpost set exif_info=NULL");
```

### `addons/advanced_stat.php`

- [ ] L46:

```php
	if( !mysql_query($query))	create_stat_table($pixelpost_db_prefix);
```

- [ ] L50:

```php
		$countall = mysql_query($query);
```

- [ ] L51:

```php
		$countall = mysql_fetch_array($countall,MYSQL_ASSOC);
```

- [ ] L56:

```php
		$mostvisitors = mysql_query($query);
```

- [ ] L57:

```php
		while(list($count,$referer,$ip) = mysql_fetch_row($mostvisitors))
```

- [ ] L67:

```php
		$query = mysql_query($query);
```

- [ ] L69:

```php
    while(list($month) = mysql_fetch_row($query))
```

- [ ] L116:

```php
if( mysql_query($query))
```

- [ ] L118:

```php
	$visitorz = mysql_query("SELECT sum(visitors) as count FROM ".$pixelpost_db_prefix."stats");
```

- [ ] L119:

```php
	$visitorz = mysql_fetch_array($visitorz,MYSQL_ASSOC);
```

- [ ] L177:

```php
	if (!mysql_query( $query))	$somestates .= "<br/>Error occured in creating table: ".mysql_error();
```

- [ ] L182:

```php
	if(!mysql_query($insert_query))
```

- [ ] L184:

```php
		echo "failed to insert information up to now!".mysql_error();
```

- [ ] L185:

```php
		mysql_query(" drop TABLE '{$pixelpost_db_prefix}stats' ");
```

- [ ] L196:

```php
	$countall = mysql_query($query);
```

- [ ] L197:

```php
	$countall = mysql_fetch_array($countall,MYSQL_ASSOC);
```

- [ ] L213:

```php
	$mostvisitors = mysql_query($query);
```

- [ ] L216:

```php
	while(list($count,$referer,$ip) = mysql_fetch_row($mostvisitors))
```

- [ ] L237:

```php
	$mostips = mysql_query($query);
```

- [ ] L240:

```php
	while(list($count,$ip) = mysql_fetch_row($mostips))
```

- [ ] L262:

```php
	if(!mysql_query($query))	$message = mysql_error();
```

- [ ] L274:

```php
	if(!mysql_query($query))	$message = mysql_error();
```

- [ ] L283:

```php
	$query = mysql_query($query);
```

- [ ] L284:

```php
	$monthexist = mysql_fetch_row($query);
```

- [ ] L290:

```php
		$row = mysql_fetch_array($query);
```

- [ ] L292:

```php
		if(mysql_query($updatequery))
```

- [ ] L302:

```php
		if(mysql_query($insert_query))	$message = "ok";//Month ".$thismonth." is added!";
```

- [ ] L315:

```php
	$countall = mysql_query($query);
```

- [ ] L316:

```php
	$countall = mysql_fetch_array($countall,MYSQL_ASSOC);
```

- [ ] L331:

```php
	$mostvisitors = mysql_query($query);
```

- [ ] L334:

```php
	while(list($count,$referer,$ip) = mysql_fetch_row($mostvisitors))
```

- [ ] L356:

```php
	$mostips = mysql_query($query);
```

- [ ] L358:

```php
	while(list($count,$ip) = mysql_fetch_row($mostips))
```

- [ ] L383:

```php
	if (mysql_query($query))
```

- [ ] L385:

```php
		$row = mysql_fetch_array($query,MYSQL_ASSOC);
```

- [ ] L388:

```php
		if(mysql_query($updatequery))	$message = "Month ".$thismonth." is updated!";
```

- [ ] L396:

```php
		if(mysql_query($insert_query))	$message = "Month ".$thismonth." is added!";
```

### `addons/_akismet/front_akismet_comment.php`

- [ ] L16:

```php
      	mysql_query($query);
```

- [ ] L48:

```php
     mysql_query($query);
```

### `addons/_akismet/admin_akismet_comment.php`

- [ ] L79:

```php
	$query = mysql_query("select count(*) as count from ".$pixelpost_db_prefix."comments  WHERE publish='spm' ");
```

- [ ] L80:

```php
	$akismet_count = mysql_fetch_array($query,MYSQL_ASSOC);
```

- [ ] L103:

```php
	$result = mysql_query($query);
```

- [ ] L120:

```php
 		$query = mysql_query("select count(*) as count from ".$pixelpost_db_prefix."comments  WHERE publish='spm' ");
```

- [ ] L121:

```php
		$akismet_count = mysql_fetch_array($query,MYSQL_ASSOC);
```

- [ ] L190:

```php
  $result_id = mysql_list_fields( $pixelpost_db_pixelpost, $table );
```

- [ ] L193:

```php
  for ($t = 0; $t < mysql_num_fields($result_id); $t++) {
```

- [ ] L194:

```php
    if (strtolower( $fieldname) == strtolower(mysql_field_name($result_id, $t))) {
```

- [ ] L203:

```php
  $result = mysql_query("ALTER TABLE $table ADD `akismet_key` VARCHAR( 50 ) DEFAULT '' NOT NULL	");
```

- [ ] L206:

```php
if(!mysql_query("SELECT akismet_keep from ".$pixelpost_db_prefix."config")) mysql_query("ALTER TABLE ".$pixelpost_db_prefix."config ADD `akismet_keep` INT DEFAULT '7' NOT NULL ") or die ('<span style="color:red"><b>Error: '. mysql_error());
```

- [ ] L225:

```php
  	$newakismet_key = mysql_real_escape_string($_POST['newakismet_key']);
```

- [ ] L229:

```php
	    $update = mysql_query($query );
```

- [ ] L235:

```php
	  if ($update = mysql_query($query )) $addon_description .= "<font color='#006600'>&quot;Days to keep&quot; succesfully saved.</font>";
```

- [ ] L236:

```php
  	else $addon_description .= '<span style="color:red"><b>Saving &quot;Days to keep&quot; to database failed!</b></span><br />Error: '. mysql_error();
```

- [ ] L295:

```php
      $result = mysql_query($query);
```

- [ ] L297:

```php
      if ( !mysql_num_rows($result) ) 
```

- [ ] L302:

```php
      $row = mysql_fetch_assoc($result);
```

- [ ] L314:

```php
      mysql_query($query);  
```

- [ ] L331:

```php
      $result = mysql_query($query);
```

- [ ] L332:

```php
      if ( !mysql_num_rows($result) ) {// it was deleted
```

- [ ] L336:

```php
      $row = mysql_fetch_assoc($result);
```

- [ ] L347:

```php
      mysql_query($query);
```

### `addons/_defensio/front_defensio.php`

- [ ] L34:

```php
$result = mysql_query("SELECT `status` FROM `{$pixelpost_db_prefix}addons` WHERE `addon_name` LIKE '%akismet%' and `type`='front'") or die(mysql_error());
```

- [ ] L35:

```php
$akismet = mysql_fetch_array($result);
```

- [ ] L60:

```php
    $result = mysql_query($query) or die(mysql_error());
```

- [ ] L61:

```php
    while ($row = mysql_fetch_array($result))
```

- [ ] L89:

```php
    $result = mysql_query($query) or die(mysql_error());
```

- [ ] L90:

```php
    if (mysql_num_rows($result)==1){
```

- [ ] L92:

```php
		while ($row = mysql_fetch_array($result))
```

- [ ] L158:

```php
                mysql_query($query);
```

- [ ] L164:

```php
                    mysql_query($query);
```

- [ ] L166:

```php
                    if (mysql_query($query))
```

- [ ] L169:

```php
                        $result = mysql_query($query) or die(mysql_error());
```

- [ ] L181:

```php
                mysql_query($query);
```

- [ ] L189:

```php
        mysql_query($query);
```

### `addons/_defensio/admin_defensio.php`

- [ ] L34:

```php
$result = mysql_query("SELECT `status` FROM `{$pixelpost_db_prefix}addons` WHERE `addon_name` LIKE '%akismet%' and `type`='front'") or die(mysql_error());
```

- [ ] L35:

```php
$akismet = mysql_fetch_array($result);
```

- [ ] L78:

```php
if (mysql_query($query))
```

- [ ] L82:

```php
    if (!mysql_query($query))
```

- [ ] L86:

```php
$result = mysql_query("SELECT * FROM `{$pixelpost_db_prefix}defensio` LIMIT 1") or die(mysql_error());
```

- [ ] L87:

```php
$defensio_conf = mysql_fetch_array($result);
```

- [ ] L128:

```php
    $result = mysql_query($query) or die(mysql_error());
```

- [ ] L129:

```php
    while ($row = mysql_fetch_array($result))
```

- [ ] L142:

```php
    $result = mysql_query($query) or die(mysql_error());
```

- [ ] L143:

```php
    while ($row = mysql_fetch_array($result))
```

- [ ] L155:

```php
    $result = mysql_query($query);
```

- [ ] L175:

```php
    $result = mysql_query($query) or die(mysql_error());
```

- [ ] L180:

```php
    $result = mysql_query($query) or die(mysql_error());
```

- [ ] L192:

```php
    $result = mysql_query($query) or die(mysql_error());
```

- [ ] L200:

```php
    $result = mysql_query($query) or die(mysql_error());
```

- [ ] L208:

```php
    $result = mysql_query($query) or die(mysql_error());
```

- [ ] L236:

```php
        $result = mysql_query("select count(*) as count from `" . $pixelpost_db_prefix . "comments` WHERE `publish`='dfn' AND `spaminess` < '" . $defensio_conf['threshold'] . "'") or die(mysql_error());
```

- [ ] L237:

```php
        $defensio_count_smaller_threshold = mysql_fetch_array($result);
```

- [ ] L238:

```php
        $result = mysql_query("select count(*) as count from `" . $pixelpost_db_prefix . "comments` WHERE `publish`='dfn' AND `spaminess` >= '" . $defensio_conf['threshold'] . "'") or die(mysql_error());
```

- [ ] L239:

```php
        $defensio_count_larger_threshold = mysql_fetch_array($result);
```

- [ ] L285:

```php
        $result = mysql_query($query);
```

- [ ] L329:

```php
        $result = mysql_query($query) or die(mysql_error());
```

- [ ] L330:

```php
        while ($row = mysql_fetch_array($result))
```

- [ ] L373:

```php
    $result = mysql_query("SELECT * FROM `{$pixelpost_db_prefix}defensio` LIMIT 1") or die(mysql_error());
```

- [ ] L374:

```php
    $defensio_conf = mysql_fetch_array($result);
```

- [ ] L399:

```php
        $v['key'] = mysql_real_escape_string(trim($_POST['new_key']));
```

- [ ] L418:

```php
        $result = mysql_query($query) or die(mysql_error());
```

- [ ] L471:

```php
    $result = mysql_query($query) or die(mysql_error());
```

- [ ] L472:

```php
    $count = mysql_fetch_array($result);
```

- [ ] L658:

```php
            $result = mysql_query($query);
```

- [ ] L659:

```php
            if (mysql_num_rows($result))
```

- [ ] L661:

```php
                $row = mysql_fetch_assoc($result);
```

- [ ] L674:

```php
                    mysql_query($query);
```

- [ ] L718:

```php
            $result = mysql_query($query) or die(mysql_error());
```

- [ ] L719:

```php
            if (mysql_num_rows($result))
```

- [ ] L721:

```php
                $row = mysql_fetch_assoc($result);
```

- [ ] L734:

```php
                    mysql_query($query);
```

- [ ] L850:

```php
        mysql_query("UPDATE " . $pixelpost_db_prefix . "defensio SET defensio_stats='" . $defensio_stats . "', defensio_stats_updated_at='" . $defensio_stats_updated_at . "'");
```

- [ ] L858:

```php
        mysql_query("UPDATE " . $pixelpost_db_prefix . "defensio SET defensio_stats_updated_at='" . $defensio_stats_updated_at . "'");
```

- [ ] L988:

```php
                mysql_query($query);
```

- [ ] L993:

```php
                    mysql_query($query);
```

- [ ] L995:

```php
                    if (mysql_query($query))
```

- [ ] L998:

```php
                        $result = mysql_query($query) or die(mysql_error());
```

- [ ] L1004:

```php
                    $result = mysql_query($query) or die(mysql_error());
```

- [ ] L1005:

```php
                    while ($row = mysql_fetch_array($result))
```

- [ ] L1017:

```php
                    mysql_query($query);
```

- [ ] L1024:

```php
                mysql_query($query);
```

- [ ] L1032:

```php
        mysql_query($query);
```

### `includes/create_tables.php`

- [ ] L16:

```php
	mysql_query("CREATE TABLE IF NOT EXISTS `{$prefix}config` (
```

- [ ] L32:

```php
				 `dateformat` VARCHAR(30) NOT NULL DEFAULT '')")or die("MySQL Error: ". mysql_error());
```

- [ ] L37:

```php
	mysql_query("CREATE TABLE IF NOT EXISTS `{$prefix}categories` (
```

- [ ] L40:

```php
				 KEY id (`id`))")or die("MySQL Error: ". mysql_error());
```

- [ ] L42:

```php
	mysql_query("INSERT INTO `{$prefix}categories` VALUES (0, 'default')")or die("MySQL Error: ". mysql_error());
```

- [ ] L47:

```php
	mysql_query("CREATE TABLE IF NOT EXISTS `{$prefix}pixelpost` (
```

- [ ] L54:

```php
				 KEY id (`id`))")or die("MySQL Error: ". mysql_error());
```

- [ ] L59:

```php
	mysql_query("CREATE TABLE IF NOT EXISTS {$prefix}comments (
```

- [ ] L67:

```php
				 KEY id (`id`))")or die("MySQL Error: ". mysql_error());
```

- [ ] L72:

```php
	mysql_query("CREATE TABLE IF NOT EXISTS {$prefix}visitors (
```

- [ ] L80:

```php
				 PRIMARY KEY (`id`))")or die("MySQL Error: ". mysql_error());
```

- [ ] L85:

```php
	mysql_query("CREATE TABLE IF NOT EXISTS {$prefix}banlist (
```

- [ ] L91:

```php
				 PRIMARY KEY (`id`))")or die("MySQL Error: ". mysql_error());
```

- [ ] L93:

```php
	mysql_query("INSERT INTO `{$prefix}banlist` VALUES ( NULL,'','','tramadol\n-online\nadipex\nadvicer\nambien\nbllogspot\ncarisoprodol\ncasino\ncasinos\nbaccarrat\ncialis\ncwas\ncyclen\ncyclobenzaprine\nday-trading\ndiscreetordering\ndutyfree\nduty-free\nfioricet\nfreenet-shopping\nincest\nlevitra\nmacinstruct\nmeridia\nonline-gambling\npaxil\nphentermine\nplatinum-celebs\npoker-chip\npoze\nprescription\nsoma\nslot-machine\ntaboo\nteen\ntramadol\ntrim-spa\nultram\nviagra\nxanax\nbooker\nzolus\nchatroom\npoker\ncasino\ntexas\nholdem','2')")or die("MySQL Error: ". mysql_error());
```

- [ ] L115:

```php
	$query = mysql_query("INSERT INTO `{$prefix}config`
```

- [ ] L120:

```php
	")or die("MySQL Error: ". mysql_error());
```

- [ ] L137:

```php
	mysql_query("CREATE TABLE IF NOT EXISTS `{$prefix}version` (
```

- [ ] L142:

```php
				 KEY `version` (`version`))")or die("MySQL Error: ". mysql_error());
```

- [ ] L144:

```php
	mysql_query("INSERT INTO `{$prefix}version` (`version`) VALUES ('1.4')")or die("MySQL Error: ". mysql_error());
```

- [ ] L149:

```php
	mysql_query("CREATE TABLE IF NOT EXISTS `{$prefix}catassoc` (
```

- [ ] L155:

```php
				 KEY image_id (`image_id`))")or die("MySQL Error: ". mysql_error());
```

- [ ] L163:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `timezone` FLOAT DEFAULT '".$tz."' NOT NULL")or die("MySQL Error: ". mysql_error());
```

- [ ] L166:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `catgluestart` VARCHAR(5) DEFAULT '[' NOT NULL")or die("MySQL Error: ". mysql_error());
```

- [ ] L169:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `catglueend` VARCHAR(5) DEFAULT ']' NOT NULL")or die("MySQL Error: ". mysql_error());
```

- [ ] L172:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `htmlemailnote` CHAR(3) DEFAULT 'yes'")or die("MySQL Error: ". mysql_error());
```

- [ ] L175:

```php
	mysql_query("ALTER TABLE `{$prefix}comments` ADD `email` VARCHAR(100)")or die("MySQL Error: ". mysql_error());
```

- [ ] L178:

```php
	mysql_query("ALTER TABLE `{$prefix}comments` MODIFY  `name` VARCHAR(30)")or die("MySQL Error: ". mysql_error());
```

- [ ] L181:

```php
	mysql_query("ALTER TABLE `{$prefix}comments` MODIFY  `url` VARCHAR(70)")or die("MySQL Error: ". mysql_error());
```

- [ ] L184:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST")or die("MySQL Error: ". mysql_error());
```

- [ ] L187:

```php
	mysql_query("ALTER TABLE `{$prefix}categories` DROP INDEX `id`, ADD PRIMARY KEY (`id`)");
```

- [ ] L190:

```php
	mysql_query("ALTER TABLE `{$prefix}comments` DROP INDEX `id`, ADD PRIMARY KEY (`id`), ADD INDEX (`parent_id`)");
```

- [ ] L193:

```php
	mysql_query("ALTER TABLE `{$prefix}pixelpost` DROP INDEX `id`, ADD PRIMARY KEY (`id`), ADD INDEX (`datetime`)");
```

- [ ] L196:

```php
	mysql_query("ALTER TABLE `{$prefix}visitors` ADD INDEX (`datetime`), ADD INDEX (`referer`), ADD INDEX (`ip`)");
```

- [ ] L199:

```php
	$result    = mysql_query("SELECT `id`, `category` FROM {$prefix}pixelpost")or die("MySQL Error: ". mysql_error());
```

- [ ] L200:

```php
	while($row = mysql_fetch_array($result,MYSQL_NUM)){
```

- [ ] L202:

```php
		mysql_query("INSERT INTO `{$prefix}catassoc` VALUES (0, '{$row[1]}', '{$row[0]}')")or die("MySQL Error: ". mysql_error());
```

- [ ] L216:

```php
	mysql_query("INSERT INTO `{$prefix}version` (`version`) VALUES ('1.41')")or die("MySQL Error: ". mysql_error());
```

- [ ] L234:

```php
		mysql_query("ALTER TABLE `{$prefix}config` ADD `moderate_comments` VARCHAR(3) DEFAULT 'no' NOT NULL ")or die("MySQL Error: ". mysql_error());
```

- [ ] L237:

```php
		mysql_query("ALTER TABLE `{$prefix}comments` ADD `publish` VARCHAR(3) DEFAULT 'yes' NOT NULL ")or die("MySQL Error: ". mysql_error());
```

- [ ] L241:

```php
	mysql_query("CREATE TABLE `{$prefix}addons` (
```

- [ ] L246:

```php
				 PRIMARY KEY (`id`))")or die("MySQL Error: ". mysql_error());
```

- [ ] L254:

```php
	mysql_query("INSERT INTO `{$prefix}version` (`version`) VALUES ('1.49931')")or die("MySQL Error: ". mysql_error());
```

- [ ] L268:

```php
		mysql_query("ALTER TABLE `{$prefix}config` DROP `clean_url`")or die("MySQL Error: ". mysql_error());
```

- [ ] L271:

```php
		mysql_query("ALTER TABLE `{$prefix}pixelpost` DROP `clean_url`")or die("MySQL Error: ". mysql_error());
```

- [ ] L274:

```php
		mysql_query("INSERT INTO `{$prefix}version` (`version`) VALUES ('1.4995')")or die("MySQL Error: ". mysql_error());
```

- [ ] L291:

```php
		mysql_query("ALTER TABLE `{$prefix}config` ADD `timestamp` VARCHAR(4) DEFAULT 'yes' NOT NULL ")or die("MySQL Error: ". mysql_error());
```

- [ ] L294:

```php
		mysql_query("INSERT INTO `{$prefix}version` (`version`) VALUES ('1.4995')")or die("MySQL Error: ". mysql_error());
```

- [ ] L315:

```php
		mysql_query("ALTER TABLE `{$prefix}config` ADD `moderate_comments` VARCHAR(3) DEFAULT 'no' NOT NULL ")or die("MySQL Error: ". mysql_error());
```

- [ ] L318:

```php
		mysql_query("ALTER TABLE {$prefix}comments ADD `publish` VARCHAR(3) DEFAULT 'yes' NOT NULL")or die("MySQL Error: ". mysql_error());
```

- [ ] L324:

```php
		mysql_query("CREATE TABLE `{$prefix}addons` (
```

- [ ] L329:

```php
					 PRIMARY KEY (`id`))")or die("MySQL Error: ". mysql_error());
```

- [ ] L340:

```php
		mysql_query("ALTER TABLE `{$prefix}config` ADD `timestamp` VARCHAR(4) DEFAULT 'yes' NOT NULL")or die("MySQL Error: ". mysql_error());
```

- [ ] L346:

```php
		mysql_query("ALTER TABLE `{$prefix}config` ADD `visitorbooking` VARCHAR(4) DEFAULT 'yes' NOT NULL")or die("MySQL Error: ". mysql_error());
```

- [ ] L349:

```php
		mysql_query("INSERT INTO `{$prefix}version` (`version`) VALUES (".$newversion.")")or die("MySQL Error: ". mysql_error());
```

- [ ] L366:

```php
		mysql_query("ALTER TABLE `{$prefix}config` DROP `clean_url`")or die("MySQL Error: ". mysql_error());
```

- [ ] L369:

```php
		mysql_query("ALTER TABLE `{$prefix}pixelpost` DROP `clean_url`")or die("MySQL Error: ". mysql_error());
```

- [ ] L372:

```php
		mysql_query("INSERT INTO `{$prefix}version` (`version`) VALUES ('1.5')")or die("MySQL Error: ". mysql_error());
```

- [ ] L384:

```php
	mysql_query("CREATE TABLE `{$prefix}tags` (
```

- [ ] L387:

```php
				 `alt_tag` TINYTEXT NOT NULL)")or die("MySQL Error: ". mysql_error());
```

- [ ] L390:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `altlangfile` VARCHAR(100) DEFAULT 'Off' NOT NULL")or die("MySQL Error: ". mysql_error());
```

- [ ] L392:

```php
	mysql_query("ALTER TABLE `{$prefix}pixelpost` ADD `alt_headline` VARCHAR(150) DEFAULT '' NOT NULL,ADD `alt_body` TEXT")or die("MySQL Error: ". mysql_error());
```

- [ ] L394:

```php
	mysql_query("ALTER TABLE {$prefix}categories ADD `alt_name` VARCHAR(100) DEFAULT 'DEFAULT' NOT NULL")or die("MySQL Error: ". mysql_error());
```

- [ ] L397:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `markdown` VARCHAR(1) DEFAULT 'f' NOT NULL")or die("MySQL Error: ". mysql_error());
```

- [ ] L400:

```php
	mysql_query("ALTER TABLE {$prefix}tags ADD PRIMARY KEY (`img_id` , `tag` (128), `alt_tag` (128)) ")or die("MySQL Error: ". mysql_error());
```

- [ ] L403:

```php
	mysql_query("ALTER TABLE `{$prefix}config` DROP `moderate_comments`")or die("MySQL Error: ". mysql_error());
```

- [ ] L406:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `global_comments` ENUM('A', 'M', 'F') NOT NULL DEFAULT 'A'")or die("MySQL Error: ". mysql_error());
```

- [ ] L409:

```php
	mysql_query("ALTER TABLE `{$prefix}pixelpost` ADD `comments` ENUM('A', 'M', 'F') NOT NULL DEFAULT 'A'")or die("MySQL Error: ". mysql_error());
```

- [ ] L412:

```php
	mysql_query("ALTER TABLE `{$prefix}config` DROP `markdown`;")or die("MySQL Error: ". mysql_error());
```

- [ ] L415:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `markdown` ENUM('F', 'T') NOT NULL DEFAULT 'F'")or die("MySQL Error: ". mysql_error());
```

- [ ] L418:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `exif` ENUM('F', 'T') NOT NULL DEFAULT 'T'")or die("MySQL Error: ". mysql_error());
```

- [ ] L421:

```php
	mysql_query("ALTER TABLE `{$prefix}pixelpost` ADD `exif_info` TEXT NULL DEFAULT NULL")or die("MySQL Error: ". mysql_error());
```

- [ ] L424:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `token` ENUM('F', 'T') NOT NULL DEFAULT 'F'")or die("MySQL Error: ". mysql_error());
```

- [ ] L427:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `token_time` VARCHAR(2) NOT NULL DEFAULT '5'")or die("MySQL Error: ". mysql_error());
```

- [ ] L430:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `comment_dsbl` ENUM('F', 'T') NOT NULL DEFAULT 'F'")or die("MySQL Error: ". mysql_error());
```

- [ ] L433:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `comment_timebetween` VARCHAR(3) NOT NULL DEFAULT '30'")or die("MySQL Error: ". mysql_error());
```

- [ ] L436:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `rsstype` ENUM('F', 'T', 'O' ,'N') NOT NULL DEFAULT 'T'")or die("MySQL Error: ". mysql_error());
```

- [ ] L439:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `feeditems` VARCHAR(3) NOT NULL DEFAULT '10'")or die("MySQL Error: ". mysql_error());
```

- [ ] L442:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `max_uri_comments` VARCHAR(3) NOT NULL DEFAULT '5'")or die("MySQL Error: ". mysql_error());
```

- [ ] L445:

```php
	mysql_query("INSERT INTO `{$prefix}version` (`version`) VALUES ('".$newversion."')")or die("MySQL Error: ". mysql_error());
```

- [ ] L457:

```php
	mysql_query("ALTER TABLE `{$prefix}config` DROP `rsstype`");
```

- [ ] L460:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `rsstype` ENUM('F', 'T', 'O' ,'N') NOT NULL DEFAULT 'T'")or die("MySQL Error: ". mysql_error());
```

- [ ] L463:

```php
	mysql_query("INSERT INTO `{$prefix}version` (version) VALUES ($newversion)")or die("MySQL Error: ". mysql_error());
```

- [ ] L479:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `admin_langfile` VARCHAR(100) NOT NULL DEFAULT 'english'")or die("MySQL Error: ". mysql_error());
```

- [ ] L482:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `thumbnailpath` VARCHAR(150) NOT NULL DEFAULT '../thumbnails/' AFTER `imagepath`")or die("MySQL Error: ". mysql_error());
```

- [ ] L485:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `subtitle` VARCHAR(100) NOT NULL DEFAULT 'Authentic photoblog flavour' AFTER `sitetitle`")or die("MySQL Error: ". mysql_error());
```

- [ ] L488:

```php
	mysql_query("ALTER TABLE `{$prefix}config` DROP `rsstype`");
```

- [ ] L491:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `rsstype` ENUM('F', 'FO', 'T', 'O', 'N') NOT NULL DEFAULT 'T' AFTER `max_uri_comments`")or die("MySQL Error: ". mysql_error());
```

- [ ] L494:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `feed_discovery` ENUM('RA', 'R', 'A', 'E', 'N') NOT NULL DEFAULT 'RA' AFTER `rsstype`")or die("MySQL Error: ". mysql_error());
```

- [ ] L497:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `feed_title` VARCHAR(100) NOT NULL DEFAULT 'Pixelpost' AFTER `feed_discovery`")or die("MySQL Error: ". mysql_error());
```

- [ ] L500:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `feed_description` VARCHAR(100) NOT NULL DEFAULT 'Authentic photoblog flavour' AFTER `feed_title`")or die("MySQL Error: ". mysql_error());
```

- [ ] L503:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `feed_copyright` VARCHAR(100) NOT NULL DEFAULT 'Copyright 2007 yoursite.com, All Rights Reserved' AFTER `feed_description`")or die("MySQL Error: ". mysql_error());
```

- [ ] L506:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `allow_comment_feed`  ENUM('Y', 'N') NOT NULL DEFAULT 'Y' AFTER `feed_copyright`")or die("MySQL Error: ". mysql_error());
```

- [ ] L509:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `feed_external` VARCHAR(150) NOT NULL DEFAULT '' AFTER `allow_comment_feed`")or die("MySQL Error: ". mysql_error());
```

- [ ] L512:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `feed_external_type` ENUM('ER', 'EA') NOT NULL DEFAULT 'ER' AFTER `feed_external`")or die("MySQL Error: ". mysql_error());
```

- [ ] L515:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `display_order` ENUM('default', 'reversed') NOT NULL DEFAULT 'default'")or die("MySQL Error: ". mysql_error());
```

- [ ] L518:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `thumb_sharpening` VARCHAR(1) DEFAULT '0'")or die("MySQL Error: ". mysql_error());
```

- [ ] L521:

```php
	mysql_query("ALTER TABLE `{$prefix}config` ADD `display_sort_by` VARCHAR(150) NOT NULL DEFAULT 'datetime' AFTER `display_order`")or die("MySQL Error: ". mysql_error());
```

- [ ] L524:

```php
	mysql_query("ALTER TABLE `{$prefix}config` DROP `comment_dsbl`")or die("MySQL Error: ". mysql_error());
```

- [ ] L527:

```php
	mysql_query("UPDATE `{$prefix}config` SET `thumbnailpath` = '../thumbnails/'")or die("MySQL Error: ". mysql_error());
```

- [ ] L530:

```php
	mysql_query("INSERT INTO `{$prefix}version` (version) VALUES ($newversion)")or die("MySQL Error: ". mysql_error());
```

- [ ] L548:

```php
	mysql_query("INSERT INTO `{$prefix}version` (version) VALUES ($newversion)")or die("MySQL Error: ". mysql_error());
```

- [ ] L565:

```php
	mysql_query("
```

- [ ] L571:

```php
	") or die("MySQL Error: ". mysql_error());
```

- [ ] L574:

```php
	mysql_query("INSERT INTO `".$pixelpost_db_prefix."localization` (`pp_supp_lang`) VALUE ('$pp_supp_lang')") or die("MySQL Error: ". mysql_error());
```

- [ ] L595:

```php
	mysql_query("UPDATE `".$pixelpost_db_prefix."localization` SET `user_supp_lang` = '$user_supp_lang'") or die("MySQL Error: ". mysql_error());
```

- [ ] L596:

```php
	mysql_query("ALTER TABLE `".$pixelpost_db_prefix."config` ADD `feed_enclosure` ENUM('Y', 'N') NOT NULL DEFAULT 'Y' AFTER `feed_external_type`") or die("MySQL Error: ". mysql_error());
```

- [ ] L597:

```php
	mysql_query("ALTER TABLE `".$pixelpost_db_prefix."config` ADD `daysafterlastpost` VARCHAR( 3 ) NOT NULL DEFAULT '1'") or die("MySQL Error: ". mysql_error());
```

- [ ] L600:

```php
	mysql_query("INSERT INTO `{$prefix}version` (version) VALUES ($newversion)")or die("MySQL Error: ". mysql_error());
```

### `includes/12cropimageinc.php`

- [ ] L39:

```php
mysql_error();
```

- [ ] L61:

```php
$cfgquery   = mysql_query("SELECT * FROM `".$pixelpost_db_prefix."config`");
```

- [ ] L62:

```php
$cfgrow     = mysql_fetch_array($cfgquery,MYSQL_ASSOC);
```

- [ ] L92:

```php
    $cfgquery = mysql_query("SELECT * FROM `".$pixelpost_db_prefix."config`");
```

- [ ] L93:

```php
    $cfgrow   = mysql_fetch_array($cfgquery,MYSQL_ASSOC);
```

- [ ] L150:

```php
    $cfgquery = mysql_query("SELECT * FROM `".$pixelpost_db_prefix."config`");
```

- [ ] L151:

```php
    $cfgrow = mysql_fetch_array($cfgquery,MYSQL_ASSOC);
```

### `includes/functions_comments.php`

- [ ] L186:

```php
			mysql_query($query) or die("MySQL error " . mysql_errno() . ": " . mysql_error());
```

### `includes/functions.php`

- [ ] L209:

```php
	$query = mysql_query("SELECT `version` FROM `{$prefix}version` ORDER BY `version` DESC LIMIT 1");
```

- [ ] L212:

```php
		if($row = mysql_fetch_array($query,MYSQL_NUM))
```

- [ ] L219:

```php
	$query = @mysql_query("SELECT COUNT(admin) FROM `{$prefix}config`");
```

- [ ] L222:

```php
		if($row = mysql_fetch_array($query,MYSQL_NUM))
```

- [ ] L240:

```php
	$cquery = mysql_query("SELECT `datetime`, `message`, `name`, `url`, `email` FROM `".$pixelpost_db_prefix."comments` WHERE `parent_id` = '".$imageid."' AND `publish` = 'yes' ORDER BY `id` ASC");
```

- [ ] L242:

```php
	while(list($comment_datetime, $comment_message, $comment_name, $comment_url, $comment_email) = mysql_fetch_row($cquery))
```

- [ ] L315:

```php
	$cfgquery = mysql_query("SELECT * FROM `".$pixelpost_db_prefix."config`");
```

- [ ] L316:

```php
	$cfgrow   = mysql_fetch_array($cfgquery,MYSQL_ASSOC);
```

- [ ] L564:

```php
	$result = mysql_query($query) || die(mysql_error());
```

- [ ] L569:

```php
	$query = mysql_query($str) or die( mysql_error());
```

- [ ] L570:

```php
	$row = mysql_fetch_array($query,MYSQL_BOTH);
```

- [ ] L632:

```php
		$query = mysql_query("INSERT INTO `$str`(`id`,`datetime`,`host`,`referer`,`ua`,`ip`,`ruri`) VALUES (NULL,'$datetime','$host','$referer','$ua','$ip','$ruri')");
```

- [ ] L653:

```php
		show_splash("Connect DB Error: ". mysql_error()." Cause #1",$dir);
```

- [ ] L656:

```php
	if(!mysql_connect($pixelpost_db_host, $pixelpost_db_user, $pixelpost_db_pass))
```

- [ ] L665:

```php
			show_splash("Connect DB Error: ". mysql_error()." Cause #2",$dir);
```

- [ ] L669:

```php
	if(!mysql_select_db($pixelpost_db_pixelpost))
```

- [ ] L678:

```php
			show_splash("Select DB Error: ". mysql_error()." Cause #2",$dir);
```

- [ ] L740:

```php
	$query = mysql_query("SELECT * FROM `".$pixelpost_db_prefix."categories` ORDER BY `id` ASC LIMIT 0,1");
```

- [ ] L741:

```php
	list($firstid,$firstname) = mysql_fetch_row($query);
```

- [ ] L749:

```php
	$query = mysql_query("SELECT t1.id, `name`, `alt_name`, `image_id` FROM `".$pixelpost_db_prefix."categories` AS t1 LEFT JOIN `".$pixelpost_db_prefix."catassoc` t2 ON t2.cat_id = t1.id AND t2.image_id = '$getid' ORDER BY t1.name");
```

- [ ] L750:

```php
	while(list($id,$name) = mysql_fetch_row($query))
```

- [ ] L755:

```php
		$query = mysql_query("SELECT t1.id, `name`, `alt_name`, `image_id` FROM `".$pixelpost_db_prefix."categories` AS t1 LEFT JOIN `".$pixelpost_db_prefix."catassoc` t2 ON t2.cat_id = t1.id AND t2.image_id = '$getid' ORDER BY t1.name");
```

- [ ] L756:

```php
		while(list($id,$name,$alt_name,$image_id) = mysql_fetch_row($query))
```

- [ ] L813:

```php
	$query = mysql_query("SELECT * FROM `".$pixelpost_db_prefix."addons` LIMIT 1");
```

- [ ] L864:

```php
										mysql_query($query);
```

- [ ] L865:

```php
										if(mysql_error()){ echo 'Failed to insert addon: ' .$filename .'.php'; }
```

- [ ] L898:

```php
						mysql_query( $query);
```

- [ ] L899:

```php
						if(mysql_error()){ echo 'Failed to insert addon: ' .$filename .'.php'; }
```

- [ ] L916:

```php
	$query = mysql_query("SELECT * FROM `".$pixelpost_db_prefix."addons` LIMIT 1");
```

- [ ] L919:

```php
		$query = mysql_query("SELECT `id`, `addon_name` FROM `".$pixelpost_db_prefix."addons`");
```

- [ ] L920:

```php
		while(@list($id, $addon_name) = mysql_fetch_row($query))
```

- [ ] L924:

```php
				mysql_query("DELETE FROM `".$pixelpost_db_prefix."addons` WHERE `id` = '$id'");
```

- [ ] L925:

```php
				if(mysql_error()){ echo 'Failed to delete the addon_name: '.$addon_name; }
```

- [ ] L939:

```php
	$query = mysql_query($query);
```

- [ ] L940:

```php
	while (list($id)= mysql_fetch_row($query))
```

- [ ] L955:

```php
	$query = mysql_query("SELECT `id` FROM `{$pixelpost_db_prefix}".$table_name."` LIMIT 1");
```

- [ ] L979:

```php
		$result_id = mysql_list_fields($pixelpost_db_pixelpost, $table);
```

- [ ] L981:

```php
		for($t = 0; $t < mysql_num_fields($result_id); $t++)
```

- [ ] L983:

```php
			$msql_fname = mysql_field_name($result_id, $t);
```

- [ ] L1108:

```php
		$addons = mysql_query("SELECT * FROM `{$pixelpost_db_prefix}addons` WHERE `status` = 'on' AND `type` = 'admin' ORDER BY `id` ASC");  
```

- [ ] L1110:

```php
		while(list($id, $filename, $status, $addon_type) = mysql_fetch_row($addons))
```

- [ ] L1125:

```php
	$query = mysql_query("SELECT * FROM `{$pixelpost_db_prefix}addons` WHERE `status` = 'on' AND `type` = 'front'");
```

- [ ] L1127:

```php
	while(list($id, $filename, $status, $addon_type) = mysql_fetch_row($query))
```

- [ ] L1264:

```php
				$banlist = mysql_escape_string($banlist);
```

- [ ] L1268:

```php
				$banlist = mysql_real_escape_string($banlist);
```

- [ ] L1272:

```php
			mysql_query($query) ;
```

- [ ] L1273:

```php
			if(mysql_error()){ $result .= "$admin_lang_spam_err_2".mysql_error()."<br/>"; }
```

- [ ] L1283:

```php
				$banlist = mysql_escape_string($banlist);
```

- [ ] L1287:

```php
				$banlist = mysql_real_escape_string($banlist);
```

- [ ] L1291:

```php
			mysql_query($query) ;
```

- [ ] L1292:

```php
			if(mysql_error()){ $result .= "$admin_lang_spam_err_3".mysql_error()."<br/>"; }
```

- [ ] L1302:

```php
				$banlist = mysql_escape_string($banlist);
```

- [ ] L1306:

```php
				$banlist = mysql_real_escape_string($banlist);
```

- [ ] L1310:

```php
			mysql_query($query) ;
```

- [ ] L1311:

```php
			if(mysql_error()){ $result .= "$admin_lang_spam_err_4 ".mysql_error()."<br/>"; }
```

- [ ] L1319:

```php
			mysql_query($query) ;
```

- [ ] L1320:

```php
			if(mysql_error()){ $result .= "$admin_lang_spam_err_5 ".mysql_error()."<br/>"; }
```

- [ ] L1367:

```php
	$query = mysql_query("SELECT `moderation_list` FROM `{$pixelpost_db_prefix}banlist` LIMIT 1")or die(mysql_error());
```

- [ ] L1369:

```php
	if($row = mysql_fetch_row($query)){ $banlist = $row[0]; }
```

- [ ] L1396:

```php
	$query = mysql_query("SELECT `blacklist` FROM `{$pixelpost_db_prefix}banlist` LIMIT 1")or die( mysql_error());
```

- [ ] L1398:

```php
	if($row = mysql_fetch_row($query)){ $banlist = $row[0]; }
```

- [ ] L1425:

```php
	$query = mysql_query("SELECT `ref_ban_list` FROM `{$pixelpost_db_prefix}banlist` LIMIT 1") or die( mysql_error());
```

- [ ] L1427:

```php
	if($row = mysql_fetch_row($query)){ $banlist = $row[0]; }
```

- [ ] L1455:

```php
	$query = mysql_query("SELECT `".$field."` FROM `{$pixelpost_db_prefix}banlist` LIMIT 1");
```

- [ ] L1456:

```php
	$bad_keys = mysql_fetch_array($query,MYSQL_ASSOC);
```

- [ ] L1602:

```php
		mysql_query($query);
```

- [ ] L1604:

```php
		if(mysql_error())
```

- [ ] L1606:

```php
			$additional_msg = $admin_lang_spam_err_6.'&nbsp;'.mysql_error().'<br />';
```

- [ ] L1656:

```php
		mysql_query($query);
```

- [ ] L1657:

```php
		if(mysql_error())
```

- [ ] L1659:

```php
			$additional_msg = $admin_lang_spam_err_7.'&nbsp;'.mysql_error().'<br />';
```

- [ ] L1708:

```php
		mysql_query($query);
```

- [ ] L1709:

```php
		if(mysql_error())
```

- [ ] L1711:

```php
			$additional_msg = $admin_lang_spam_err_8.'&nbsp;'.mysql_error().'<br />';
```

- [ ] L1763:

```php
		$sql_tag = mysql_query("INSERT INTO `".$pixelpost_db_prefix."tags` (img_id, ".$alt."tag) VALUES ".implode(",", $query_val)."");
```

- [ ] L1773:

```php
	$query = mysql_query("SELECT `".$alt."tag` FROM `".$pixelpost_db_prefix."tags` WHERE `img_id` = ".$id." AND `".$alt."tag` NOT LIKE '' ORDER BY `".$alt."tag` ASC");
```

- [ ] L1775:

```php
	while(list($tag) = mysql_fetch_row($query))
```

- [ ] L1787:

```php
	mysql_query("DELETE FROM `".$pixelpost_db_prefix."tags` WHERE `img_id` = ".$id." AND `".$alt."tag` NOT LIKE ''");
```

### `includes/functions_browse.php`

- [ ] L27:

```php
		$query = mysql_query(
```

- [ ] L39:

```php
		$query = mysql_query("SELECT 1,id,{$headline_selection},image, datetime FROM ".$pixelpost_db_prefix."pixelpost WHERE (datetime<='$cdate') $where ORDER BY ".$cfgrow['display_sort_by']." ".$display_order);
```

- [ ] L62:

```php
		$query = mysql_query($querystr);
```

- [ ] L86:

```php
		$query = mysql_query($querystr);
```

- [ ] L91:

```php
 		$query = mysql_query("SELECT 1,id,{$headline_selection},image,datetime FROM ".$pixelpost_db_prefix."pixelpost WHERE (datetime<='$cdate') ORDER BY ".$cfgrow['display_sort_by']." ".$display_order);
```

- [ ] L95:

```php
	while(list($count,$id,$title,$name,$datetime) = mysql_fetch_row($query))
```

- [ ] L113:

```php
$query = mysql_query("SELECT * FROM ".$pixelpost_db_prefix."categories ORDER BY name");
```

- [ ] L115:

```php
while(list($id,$name, $alt_name) = mysql_fetch_row($query))
```

- [ ] L134:

```php
$query = mysql_query("SELECT * FROM ".$pixelpost_db_prefix."categories ORDER BY ".$browse_order_by);
```

- [ ] L136:

```php
while(list($id,$name,$alt_name) = mysql_fetch_row($query))
```

### `includes/12cropimageincscripts.php`

- [ ] L35:

```php
mysql_error();
```

- [ ] L39:

```php
$cfgquery = mysql_query("SELECT * FROM `".$pixelpost_db_prefix."config`");
```

- [ ] L40:

```php
$cfgrow   = mysql_fetch_array($cfgquery,MYSQL_ASSOC);
```

### `includes/functions_feeds.php`

- [ ] L53:

```php
    $query = mysql_query("SELECT `id`,`datetime`,`headline`,`body`,`image`,`alt_headline`,`alt_body` FROM `".$pixelpost_db_prefix."pixelpost` WHERE (`datetime`<='$cdate') ORDER BY `datetime` DESC LIMIT ".$feeditems);
```

- [ ] L55:

```php
    while(list($id,$datetime,$headline,$body,$image,$alt_headline,$alt_body) = mysql_fetch_row($query))
```

- [ ] L177:

```php
	$query = mysql_query("
```

- [ ] L193:

```php
	while($row = mysql_fetch_array($query,MYSQL_BOTH))
```

- [ ] L291:

```php
    $query = mysql_query("SELECT `id`,`datetime`,`headline`,`body`,`image`,`alt_headline`,`alt_body` FROM `".$pixelpost_db_prefix."pixelpost` WHERE (`datetime`<='$cdate') ORDER BY `datetime` DESC LIMIT ".$feeditems);
```

- [ ] L293:

```php
    while (list($id,$datetime,$headline,$body,$image,$alt_headline,$alt_body) = mysql_fetch_row($query))
```

- [ ] L428:

```php
	$query = mysql_query("
```

- [ ] L444:

```php
	while($row = mysql_fetch_array($query,MYSQL_BOTH))
```

### `includes/addons_lib.php`

- [ ] L8:

```php
$query_ad_s = mysql_query($query_ad_s);
```

- [ ] L10:

```php
while (list($id,$filename,$status)= mysql_fetch_row($query_ad_s))
```

### `includes/functions_exif.php`

- [ ] L50:

```php
 	$exif_info = mysql_real_escape_string($exif_info);
```


## ereg*

- Occurrences: 161
- Files: 15

### `index.php`

- [ ] L112:

```php
if(isset($_GET['x'])){ $_GET['x'] = eregi_replace('[^a-z0-9_-]', '', $_GET['x']); }
```

- [ ] L266:

```php
	if (!ereg("^[A-Za-z]+([0-9]+)?$", $language_full)) {
```

- [ ] L342:

```php
    	if(eregi("[.]",$_GET['x'])) { die("Come on! forget about it..."); }
```

- [ ] L371:

```php
		if (eregi("[.]",$_GET['x'])) { die("Come on! forget about it..."); }
```

- [ ] L708:

```php
			$tpl  =  ereg_replace("<IMAGE_THUMBNAIL_ROW>",$thumbnail_row,$tpl);
```

- [ ] L709:

```php
			$tpl  =  ereg_replace("<IMAGE_THUMBNAIL_ROW_REV>",$thumbnail_row_reverse,$tpl);
```

- [ ] L733:

```php
	$tpl = ereg_replace("<SITE_TITLE>",$pixelpost_site_title,$tpl);
```

- [ ] L734:

```php
	$tpl = ereg_replace("<SUB_TITLE>",$pixelpost_sub_title,$tpl);
```

- [ ] L735:

```php
	$tpl = ereg_replace("<SITE_URL>",$cfgrow['siteurl'],$tpl);
```

- [ ] L736:

```php
	$tpl = ereg_replace("<IMAGE_CATEGORY>",$image_categoryword." ".$image_category_all,$tpl);
```

- [ ] L739:

```php
	$tpl = ereg_replace("<IMAGE_CATEGORY_PAGED>",$image_categoryword." ".$image_category_all_paged,$tpl);
```

- [ ] L740:

```php
	$tpl = ereg_replace("<IMAGE_DATE_YEAR_FULL>",$image_date_year_full,$tpl);
```

- [ ] L741:

```php
	$tpl = ereg_replace("<IMAGE_DATE_YEAR>",$image_date_year,$tpl);
```

- [ ] L742:

```php
	$tpl = ereg_replace("<IMAGE_DATE_MONTH>",$image_date_month,$tpl);
```

- [ ] L743:

```php
	$tpl = ereg_replace("<IMAGE_DATE_DAY>",$image_date_day,$tpl);
```

- [ ] L744:

```php
	$tpl = ereg_replace("<IMAGE_THUMBNAIL>",$image_thumbnail,$tpl);
```

- [ ] L747:

```php
	$tpl = ereg_replace("<IMAGE_THUMBNAIL_NO_LINK>",$image_thumbnail_no_link,$tpl);
```

- [ ] L748:

```php
	$tpl = ereg_replace("<IMAGE_DATE>",$image_date,$tpl);
```

- [ ] L749:

```php
	$tpl = ereg_replace("<IMAGE_TIME>",$image_time,$tpl);
```

- [ ] L750:

```php
	$tpl = ereg_replace("<IMAGE_NAME>",$image_name,$tpl);
```

- [ ] L751:

```php
	$tpl = ereg_replace("<IMAGE_TITLE>",$image_title,$tpl);
```

- [ ] L752:

```php
	$tpl = ereg_replace("<IMAGE_DATETIME>",$image_datetime_formatted,$tpl);
```

- [ ] L753:

```php
	$tpl = ereg_replace("<IMAGE_NOTES>",$image_notes,$tpl);
```

- [ ] L759:

```php
	$tpl = ereg_replace("<IMAGE_NOTES_CLEAN>",$image_notes_clean,$tpl);
```

- [ ] L761:

```php
	$tpl = ereg_replace("<IMAGE_ID>",$image_id,$tpl);
```

- [ ] L762:

```php
	$tpl = ereg_replace("<IMAGE_PERMALINK>",$image_permalink,$tpl);
```

- [ ] L763:

```php
	$tpl = ereg_replace("<IMAGE_PREVIOUS_LINK>",$image_previous_link,$tpl);
```

- [ ] L764:

```php
	$tpl = ereg_replace("<IMAGE_PREVIOUS_THUMBNAIL>",$image_previous_thumbnail,$tpl);
```

- [ ] L765:

```php
	$tpl = ereg_replace("<IMAGE_PREVIOUS_ID>",$image_previous_id,$tpl);
```

- [ ] L766:

```php
	$tpl = ereg_replace("<IMAGE_PREVIOUS_TITLE>",$image_previous_title,$tpl);
```

- [ ] L767:

```php
	$tpl = ereg_replace("<IMAGE_NEXT_LINK>",$image_next_link,$tpl);
```

- [ ] L768:

```php
	$tpl = ereg_replace("<IMAGE_NEXT_ID>",$image_next_id,$tpl);
```

- [ ] L769:

```php
	$tpl = ereg_replace("<IMAGE_NEXT_TITLE>",$image_next_title,$tpl);
```

- [ ] L770:

```php
	$tpl = ereg_replace("<IMAGE_NEXT_THUMBNAIL>",$image_next_thumbnail,$tpl);
```

- [ ] L772:

```php
	$tpl = ereg_replace("<IMAGE_LAST_LINK>",$last_image_link,$tpl);
```

- [ ] L773:

```php
	$tpl = ereg_replace("<IMAGE_LAST_THUMBNAIL>",$last_image_thumbnail,$tpl);
```

- [ ] L774:

```php
	$tpl = ereg_replace("<IMAGE_LAST_ID>",$last_image_id,$tpl);
```

- [ ] L775:

```php
	$tpl = ereg_replace("<IMAGE_LAST_TITLE>",$last_image_title,$tpl);
```

- [ ] L776:

```php
	$tpl = ereg_replace("<IMAGE_FIRST_LINK>",$first_image_link,$tpl);
```

- [ ] L777:

```php
	$tpl = ereg_replace("<IMAGE_FIRST_ID>",$first_image_id,$tpl);
```

- [ ] L778:

```php
	$tpl = ereg_replace("<IMAGE_FIRST_TITLE>",$first_image_title,$tpl);
```

- [ ] L779:

```php
	$tpl = ereg_replace("<IMAGE_FIRST_THUMBNAIL>",$first_image_thumbnail,$tpl);
```

- [ ] L841:

```php
 	$tpl = ereg_replace("<VINFO_NAME>",$vinfo_name,$tpl);
```

- [ ] L842:

```php
 	$tpl = ereg_replace("<VINFO_URL>",$vinfo_url,$tpl);
```

- [ ] L843:

```php
 	$tpl = ereg_replace("<VINFO_EMAIL>",$vinfo_email,$tpl);
```

- [ ] L847:

```php
 		$tpl = ereg_replace("<TOKEN>","<input type='hidden' name='token' value='".$_SESSION['token']."' />",$tpl);
```

- [ ] L851:

```php
 		$tpl = ereg_replace("<TOKEN>",null,$tpl);
```

- [ ] L864:

```php
	$tpl = ereg_replace("<IMAGE_COMMENTS>",$image_comments,$tpl);
```

- [ ] L874:

```php
$tpl = ereg_replace("<SITE_TITLE>",$pixelpost_site_title,$tpl);
```

- [ ] L875:

```php
$tpl = ereg_replace("<SUB_TITLE>",$pixelpost_sub_title,$tpl);
```

- [ ] L896:

```php
$tpl = ereg_replace("<SITE_BROWSELINK>","./".PHP_SELF."?x=browse",$tpl);
```

- [ ] L897:

```php
$tpl = ereg_replace("<SITE_BROWSELINK_PAGED>","./".PHP_SELF."?x=browse&amp;pagenum=1",$tpl);
```

- [ ] L902:

```php
	$tpl = ereg_replace("<SITE_VISITORNUMBER>",$pixelpost_visitors,$tpl);
```

- [ ] L903:

```php
	$tpl = ereg_replace("<IMAGE_COMMENTS_NUMBER>",$image_comments_number,$tpl);
```

- [ ] L904:

```php
	$tpl = ereg_replace("<LATEST_COMMENT_ID>",$latest_comment,$tpl);
```

- [ ] L905:

```php
	$tpl = ereg_replace("<LATEST_COMMENT_NAME>",$latest_comment_name,$tpl);
```

- [ ] L909:

```php
		$tpl = ereg_replace("<IMAGE_COMMENT_TEXT>",$lang_comment_plural,$tpl);
```

- [ ] L913:

```php
		$tpl = ereg_replace("<IMAGE_COMMENT_TEXT>",$lang_comment_single,$tpl);
```

- [ ] L918:

```php
		$tpl = ereg_replace("<COMMENT_POPUP>","<a href='".PHP_SELF."?showimage=$image_id' onclick=\"alert('$lang_comment_popup_disabled');\">$lang_comment_popup</a>",$tpl);
```

- [ ] L922:

```php
		$tpl = ereg_replace("<COMMENT_POPUP>","<a href='".PHP_SELF."?showimage=$image_id' onclick=\"window.open('".PHP_SELF."?popup=comment&amp;showimage=$image_id','Comments','width=480,height=540,scrollbars=yes,resizable=yes');\">$lang_comment_popup</a>",$tpl);
```

- [ ] L927:

```php
$tpl = ereg_replace("<SITE_URL>",$cfgrow['siteurl'],$tpl);
```

- [ ] L928:

```php
$tpl = ereg_replace("<SITE_PHOTONUMBER>",$pixelpost_photonumb,$tpl);
```

### `admin/view_info.php`

- [ ] L87:

```php
    //$guess_path = eregi_replace("admin","",$guess_path);
```

- [ ] L94:

```php
    $work_path = eregi_replace("images/","",$cfgrow['imagepath']);
```

### `admin/options.php`

- [ ] L415:

```php
			$language = eregi_replace('[^a-zA-Z_]+','',$language);
```

- [ ] L418:

```php
			$abbreviation  = eregi_replace('[^A-Z]+','',$abbreviation);
```

- [ ] L1797:

```php
			$language = eregi_replace('[^a-zA-Z_]+','',$language);
```

- [ ] L1804:

```php
			$abbreviation  = eregi_replace('[^A-Z]+','',$abbreviation);
```

### `admin/install/install_functions.php`

- [ ] L45:

```php
	$lang = eregi_replace('[^a-zA-Z]+','',$_POST['language']);
```

- [ ] L55:

```php
if(isset($_POST['language'])) { $lang = eregi_replace('[^a-zA-Z]+','',$_POST['language']); }
```

- [ ] L158:

```php
				$file = ereg_replace("install-lang-","",$file);
```

- [ ] L159:

```php
				$file = ereg_replace(".php","",$file);
```

- [ ] L184:

```php
				$file = ereg_replace("admin-lang-","",$file);
```

- [ ] L185:

```php
				$file = ereg_replace(".php","",$file);
```

- [ ] L186:

```php
				$file = ereg_replace("_"," ",$file);
```

- [ ] L277:

```php
	$var = ereg_replace($salt1, "", $var);
```

- [ ] L278:

```php
	$var = ereg_replace($salt2, "", $var);
```

- [ ] L352:

```php
	$gd_version       = ereg_replace('[[:alpha:][:space:]()]+', '', $gd_array['GD Version']);
```

- [ ] L963:

```php
			$addon = ereg_replace("_"," ",$addon);
```

### `addons/calendar.php`

- [ ] L86:

```php
$tpl = ereg_replace("<SITE_CALENDAR>"," ",$tpl);
```

- [ ] L236:

```php
	$tpl = ereg_replace("<SITE_CALENDAR>",$cal_vz,$tpl);
```

- [ ] L313:

```php
	$tpl = ereg_replace("<SITE_CALENDAR>",$cal_hz,$tpl);
```

### `addons/paged_archive.php`

- [ ] L172:

```php
if(isset($_GET['archivedate']) && eregi("^[0-9]{4}-[0-9]{2}$", $_GET['archivedate']))	$paged_arch_archdate_flag = 1;
```

### `addons/copy_folder.php`

- [ ] L25:

```php
$copyfolderpath = ereg_replace("/images","",$cfgrow['imagepath']);
```

- [ ] L42:

```php
	$folder = ereg_replace("//","/",$folder);
```

### `addons/advanced_stat.php`

- [ ] L122:

```php
	$tpl = ereg_replace("<ADVNCD_SITE_VISITORNUMBER>",$str,$tpl);
```

### `addons/_defensio/admin_defensio.php`

- [ ] L102:

```php
$tpl = ereg_replace("<DEFENSIO_WIDGET>", $defensio_widget, $tpl);
```

### `includes/functions_comments.php`

- [ ] L59:

```php
	if (eregi("\r",$parent_id) || eregi("\n",$parent_id)){
```

- [ ] L83:

```php
	if(eregi("\r",$url) || eregi("\n",$url))	die("No intrusion! ?? :(");
```

- [ ] L127:

```php
	if (eregi("\r",$name) || eregi("\n",$name))	die("No intrusion! ?? :(");
```

- [ ] L132:

```php
	if (eregi("\r",$parent_name) || eregi("\n",$parent_name))	die("No intrusion! ?? :(");
```

- [ ] L138:

```php
	if (eregi("\r",$email) || eregi("\n",$email))	die("No intrusion! ?? :(");
```

- [ ] L156:

```php
	if (eregi("Content-Transfer-Encoding", $_POST['parent_name'] . $_POST['email'] . $_POST['url'] . $_POST['name'] . $_POST['message'] . $_POST['parent_id']))	die("SPAM Injection Error :(");
```

- [ ] L157:

```php
	if (eregi ("MIME-Version", $_POST['parent_name'] . $_POST['email'] . $_POST['url'] . $_POST['name'] . $_POST['message'] . $_POST['parent_id']))	die("SPAM Injection Error :(");
```

- [ ] L158:

```php
	if (eregi ("Content-Type", $_POST['parent_name'] . $_POST['email'] . $_POST['url'] . $_POST['name'] . $_POST['message'] . $_POST['parent_id']))	die("SPAM Injection Error :(");
```

- [ ] L270:

```php
	$comment_redirect_url = (strlen($_SERVER['HTTP_REFERER']) > 0 && eregi($cfgrow['siteurl'],$_SERVER['HTTP_REFERER']) && eregi("popup=comment",$_SERVER['HTTP_REFERER'])) ? $_SERVER['HTTP_REFERER'] : $link_to_comment;
```

### `includes/functions.php`

- [ ] L692:

```php
		$splash = ereg_replace("<ERROR_MESSAGE>",$extra_message,$splash);
```

### `includes/functions_browse.php`

- [ ] L36:

```php
	elseif(isset($_GET['archivedate']) && eregi("^[0-9]{4}-[0-9]{2}$", $_GET['archivedate']))
```

- [ ] L64:

```php
	elseif(isset($_GET['tag']) && eregi("[a-zA-Z 0-9_]+",$_GET['tag']))
```

- [ ] L108:

```php
  $tpl = ereg_replace("<THUMBNAILS>",$thumb_output,$tpl);
```

- [ ] L128:

```php
$tpl = ereg_replace("<BROWSE_CATEGORIES>",$browse_select,$tpl);
```

- [ ] L155:

```php
$tpl = ereg_replace("<BROWSE_CHECKBOXLIST>",$checkboxes,$tpl);
```

### `includes/functions_feeds.php`

- [ ] L66:

```php
            $body = ereg_replace("\n","\n&lt;br /&gt;",$body);
```

- [ ] L87:

```php
                $body = ereg_replace("\n","\n&lt;br /&gt;",$body);
```

- [ ] L95:

```php
                $body = ereg_replace("\n","\n&lt;br /&gt;",$body);
```

- [ ] L213:

```php
		$comment_message   = ereg_replace("\n","\n&lt;br /&gt;",$comment_message);
```

- [ ] L304:

```php
            $body = ereg_replace("\n","\n<br />",$body);
```

- [ ] L325:

```php
                $body = ereg_replace("\n","\n<br />",$body);
```

- [ ] L333:

```php
                $body = ereg_replace("\n","\n<br />",$body);
```

- [ ] L465:

```php
		$comment_message    = ereg_replace("\n","\n<br />",$comment_message);
```

- [ ] L515:

```php
$tpl = ereg_replace('<ATOM_AUTODETECT_LINK>', $atom_auto, $tpl);
```

- [ ] L517:

```php
$tpl = ereg_replace('<SITE_ATOM_LINK>', '<a href="./index.php?x=atom">ATOM feed</a>', $tpl);
```

- [ ] L525:

```php
$tpl = ereg_replace('<COMMENT_ATOM_AUTODETECT_LINK>', $comment_atom_auto, $tpl);
```

- [ ] L527:

```php
$tpl = ereg_replace('<SITE_COMMENT_ATOM_LINK>', '<a href="./index.php?x=comment_atom">ATOM Comment feed</a>', $tpl);
```

- [ ] L535:

```php
$tpl = ereg_replace('<RSS_AUTODETECT_LINK>', $rss_auto, $tpl);
```

- [ ] L537:

```php
$tpl = ereg_replace('<SITE_RSS_LINK>', '<a href="./index.php?x=rss">RSS 2.0</a>', $tpl);
```

- [ ] L545:

```php
$tpl = ereg_replace('<COMMENT_RSS_AUTODETECT_LINK>', $comment_rss_auto, $tpl);
```

- [ ] L547:

```php
$tpl = ereg_replace('<SITE_COMMENT_RSS_LINK>','<a href="./index.php?x=comment_rss">Comment RSS</a>', $tpl);
```

- [ ] L580:

```php
$tpl = ereg_replace('<FEED_AUTO_DISCOVERY>', $feed_auto_discovery, $tpl);
```

### `includes/functions_exif.php`

- [ ] L134:

```php
    	$tpl = ereg_replace("<EXIF_EXPOSURE_TIME>",$exposure,$tpl);
```

- [ ] L139:

```php
    	$tpl = ereg_replace("<EXIF_EXPOSURE_TIME>",$exposure,$tpl);
```

- [ ] L143:

```php
    $tpl = ereg_replace("<LANG_EXPOSURE_TIME>",$langexposure,$tpl);
```

- [ ] L148:

```php
    	$tpl = ereg_replace("<EXIF_APERTURE>",$aperture,$tpl);
```

- [ ] L153:

```php
    	$tpl = ereg_replace("<EXIF_APERTURE>",$aperture,$tpl);
```

- [ ] L157:

```php
    $tpl = ereg_replace("<LANG_APERTURE>",$langaperture,$tpl);
```

- [ ] L161:

```php
    	$tpl = ereg_replace("<EXIF_CAPTURE_DATE>",$capture_date,$tpl);
```

- [ ] L166:

```php
    	$tpl = ereg_replace("<EXIF_CAPTURE_DATE>",$capture_date,$tpl);
```

- [ ] L170:

```php
    $tpl = ereg_replace("<LANG_CAPTURE_DATE>",$langcapture_date,$tpl);
```

- [ ] L174:

```php
    	$tpl = ereg_replace("<EXIF_FOCAL_LENGTH>",$focal,$tpl);
```

- [ ] L179:

```php
    	$tpl = ereg_replace("<EXIF_FOCAL_LENGTH>",$focal,$tpl);
```

- [ ] L183:

```php
    $tpl = ereg_replace("<LANG_FOCAL_LENGTH>",$langfocal,$tpl);
```

- [ ] L187:

```php
    	$tpl = ereg_replace("<EXIF_CAMERA_MAKE>",$info_camera_manu,$tpl);
```

- [ ] L192:

```php
    	$tpl = ereg_replace("<EXIF_CAMERA_MAKE>",$info_camera_manu,$tpl);
```

- [ ] L195:

```php
    $tpl = ereg_replace("<LANG_CAMERA_MAKE>",$langcamera_manu,$tpl);
```

- [ ] L199:

```php
    	$tpl = ereg_replace("<EXIF_CAMERA_MODEL>",$info_camera_model,$tpl);
```

- [ ] L204:

```php
    	$tpl = ereg_replace("<EXIF_CAMERA_MODEL>",$info_camera_model,$tpl);
```

- [ ] L207:

```php
    $tpl = ereg_replace("<LANG_CAMERA_MODEL>",$langcamera_model,$tpl);
```

- [ ] L211:

```php
    	$tpl = ereg_replace("<EXIF_ISO>",$iso,$tpl);
```

- [ ] L217:

```php
    	$tpl = ereg_replace("<EXIF_ISO>",$iso,$tpl);
```

- [ ] L221:

```php
    $tpl = ereg_replace("<LANG_ISO>",$langiso,$tpl);
```

- [ ] L224:

```php
   	$tpl = ereg_replace("<EXIF_FLASH>",$flash,$tpl);
```

- [ ] L231:

```php
	$tpl = ereg_replace("<EXIF_EXPOSURE_TIME>",NULL,$tpl);
```

- [ ] L232:

```php
	$tpl = ereg_replace("<LANG_EXPOSURE_TIME>",NULL,$tpl);
```

- [ ] L233:

```php
	$tpl = ereg_replace("<EXIF_APERTURE>",NULL,$tpl);
```

- [ ] L234:

```php
	$tpl = ereg_replace("<LANG_APERTURE>",NULL,$tpl);
```

- [ ] L235:

```php
	$tpl = ereg_replace("<EXIF_CAPTURE_DATE>",NULL,$tpl);
```

- [ ] L236:

```php
	$tpl = ereg_replace("<LANG_CAPTURE_DATE>",NULL,$tpl);
```

- [ ] L237:

```php
	$tpl = ereg_replace("<EXIF_FOCAL_LENGTH>",NULL,$tpl);
```

- [ ] L238:

```php
	$tpl = ereg_replace("<LANG_FOCAL_LENGTH>",NULL,$tpl);
```

- [ ] L239:

```php
	$tpl = ereg_replace("<EXIF_CAMERA_MAKE>",NULL,$tpl);
```

- [ ] L240:

```php
	$tpl = ereg_replace("<LANG_CAMERA_MAKE>",NULL,$tpl);
```

- [ ] L241:

```php
	$tpl = ereg_replace("<EXIF_CAMERA_MODEL>",NULL,$tpl);
```

- [ ] L242:

```php
	$tpl = ereg_replace("<LANG_CAMERA_MODEL>",NULL,$tpl);
```

- [ ] L243:

```php
	$tpl = ereg_replace("<EXIF_ISO>",NULL,$tpl);
```

- [ ] L244:

```php
	$tpl = ereg_replace("<LANG_ISO>",NULL,$tpl);
```

- [ ] L245:

```php
	$tpl = ereg_replace("<EXIF_FLASH>",NULL,$tpl);
```

### `includes/exifer1_5/exif.php`

- [ ] L619:

```php
		if(eregi("NIKON",$make)) {
```

- [ ] L623:

```php
		} else if(eregi("OLYMPUS",$make)) {
```

- [ ] L627:

```php
		} else if(eregi("Canon",$make)) {
```

- [ ] L631:

```php
		} else if(eregi("FUJIFILM",$make)) {
```

- [ ] L635:

```php
		} else if(eregi("SANYO",$make)) {
```


## each()

- Occurrences: 16
- Files: 3

### `addons/copy_folder.php`

- [ ] L224:

```php
	while (list ($arr_key, $arr_val) = each ($sort_values))
```

### `addons/_defensio/libraries/Snoopy.class.php`

- [ ] L186:

```php
						while(list(,$frameurl) = each($frameurls))
```

- [ ] L246:

```php
					while(list(,$frameurl) = each($frameurls))
```

- [ ] L344:

```php
						while(list(,$frameurl) = each($frameurls))
```

- [ ] L411:

```php
					while(list(,$frameurl) = each($frameurls))
```

- [ ] L632:

```php
		while(list($key,$val) = each($links[2]))
```

- [ ] L638:

```php
		while(list($key,$val) = each($links[3]))
```

- [ ] L824:

```php
			while(list($headerKey,$headerVal) = each($this->rawheaders))
```

- [ ] L988:

```php
			while(list($headerKey,$headerVal) = each($this->rawheaders))
```

- [ ] L1205:

```php
				while(list($key,$val) = each($formvars)) {
```

- [ ] L1207:

```php
						while (list($cur_key, $cur_val) = each($val)) {
```

- [ ] L1219:

```php
				while(list($key,$val) = each($formvars)) {
```

- [ ] L1221:

```php
						while (list($cur_key, $cur_val) = each($val)) {
```

- [ ] L1234:

```php
				while (list($field_name, $file_names) = each($formfiles)) {
```

- [ ] L1236:

```php
					while (list(, $file_name) = each($file_names)) {
```

### `includes/functions.php`

- [ ] L44:

```php
		while(list($k,$v) = each($in))
```


## curly offset

- Occurrences: 3
- Files: 2

### `includes/functions.php`

- [ ] L129:

```php
	if($path{strlen($path)-1} == '/')
```

### `includes/markdown.php`

- [ ] L1406:

```php
		switch ($token{0}) {
```

- [ ] L1408:

```php
				return $this->hashPart("&#". ord($token{1}). ";");
```


## split()

- Occurrences: 10
- Files: 6

### `index.php`

- [ ] L839:

```php
 	if(isset($_COOKIE['visitorinfo'])){ list($vinfo_name,$vinfo_url,$vinfo_email) = split("%",$_COOKIE['visitorinfo']); }
```

### `admin/view_info.php`

- [ ] L212:

```php
    $referer = split("!",$referer);
```

- [ ] L222:

```php
    $ref_biglist = split("!",$ref_biglist);
```

### `admin/images_edit.php`

- [ ] L257:

```php
                            list($exifyear, $exifmonth, $exifday, $exifhour, $exifmin, $exifsec) = split('[: ]', $exposuredatetime);
```

### `admin/new_image.php`

- [ ] L116:

```php
                            list($exifyear, $exifmonth, $exifday, $exifhour, $exifmin, $exifsec) = split('[: ]', $exposuredatetime);
```

### `addons/copy_folder.php`

- [ ] L246:

```php
			list($exifyear,$exifmonth,$exifday,$exifhour,$exifmin, $exifsec) = split('[: ]', $capture_date);
```

### `includes/functions.php`

- [ ] L707:

```php
	$vals = split("/",$exifvalue);
```

- [ ] L1371:

```php
	$moderation_ban_list_array         = split("[\n|\r]", $banlist);
```

- [ ] L1400:

```php
	$blacklist_array		 = split("[\n|\r]", $banlist);
```

- [ ] L1429:

```php
	$ref_ban_list_array         = split("[\n|\r]", $banlist);
```


## get_magic_quotes_gpc()

- Occurrences: 1
- Files: 1

### `includes/functions.php`

- [ ] L39:

```php
if(get_magic_quotes_gpc())
```


