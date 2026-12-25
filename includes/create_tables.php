<?php
require_once __DIR__ . '/deny_direct.php';
pp_deny_direct_file(__FILE__);
// SVN file version:
// $Id$

if(!defined('PP_INSTALL')) {
	header("Location: ../index.php");
	exit;
}

require_once __DIR__ . '/auth.php';

$prefix = preg_replace('/[^A-Za-z0-9_]/', '', (string) $pixelpost_db_prefix);

/**
 * Install helpers. Table and column names are sanitized before they are
 * interpolated, because SHOW statements cannot bind identifiers.
 */
function pp_install_ident($name)
{
	return preg_replace('/[^A-Za-z0-9_]/', '', (string) $name);
}

function pp_install_like($name)
{
	return str_replace(array('\\', '%', '_'), array('\\\\', '\\%', '\\_'), pp_install_ident($name));
}

function pp_install_has_row($sql)
{
	$result = pp_query($sql);
	if (!$result) {
		return false;
	}
	$row = pp_fetch_row($result);
	return $row ? true : false;
}

function pp_install_table_exists($table)
{
	$table = pp_install_ident($table);
	$like = pp_install_like($table);
	return pp_install_has_row("SHOW TABLES LIKE '{$like}'");
}

function pp_install_column_exists($table, $column)
{
	$table = pp_install_ident($table);
	$column = pp_install_ident($column);
	$like = pp_install_like($column);
	return pp_install_has_row("SHOW COLUMNS FROM `{$table}` LIKE '{$like}'");
}

function pp_install_index_exists($table, $index)
{
	$table = pp_install_ident($table);
	$index = pp_install_ident($index);
	return pp_install_has_row("SHOW INDEX FROM `{$table}` WHERE `Key_name` = '{$index}'");
}

function pp_install_add_column($table, $column, $definition)
{
	$table = pp_install_ident($table);
	$column = pp_install_ident($column);
	if (!pp_install_column_exists($table, $column)) {
		pp_query("ALTER TABLE `{$table}` ADD `{$column}` {$definition}") or die("MySQL Error: ". pp_db_error());
	}
}

function pp_install_drop_column($table, $column)
{
	$table = pp_install_ident($table);
	$column = pp_install_ident($column);
	if (pp_install_column_exists($table, $column)) {
		pp_query("ALTER TABLE `{$table}` DROP `{$column}`") or die("MySQL Error: ". pp_db_error());
	}
}

/**
 * Tags are stored as VARCHAR so a primary key stays inside the 255-byte
 * text-index limit used by MySQL with utf8mb4. Prefixes of 63 characters
 * keep the composite key inside the older 767-byte InnoDB limit.
 */
function pp_install_ensure_tags_table($prefix)
{
	$prefix = pp_install_ident($prefix);
	$table = $prefix.'tags';

	pp_query("CREATE TABLE IF NOT EXISTS `{$table}` (
				 `img_id` INT NOT NULL,
				 `tag` VARCHAR(191) NOT NULL DEFAULT '',
				 `alt_tag` VARCHAR(191) NOT NULL DEFAULT '',
				 PRIMARY KEY (`img_id`, `tag`(63), `alt_tag`(63))
				) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci") or die("MySQL Error: ". pp_db_error());

	if (!pp_install_index_exists($table, 'PRIMARY')) {
		pp_query("UPDATE `{$table}` SET `tag` = LEFT(`tag`, 191), `alt_tag` = LEFT(`alt_tag`, 191)") or die("MySQL Error: ". pp_db_error());
		pp_query("ALTER TABLE `{$table}` MODIFY `tag` VARCHAR(191) NOT NULL DEFAULT '', MODIFY `alt_tag` VARCHAR(191) NOT NULL DEFAULT ''") or die("MySQL Error: ". pp_db_error());
		pp_query("ALTER TABLE `{$table}` ADD PRIMARY KEY (`img_id`, `tag`(63), `alt_tag`(63))") or die("MySQL Error: ". pp_db_error());
	}
}

/**
 * Visitor lookups use prefix indexes that fit a 767-byte InnoDB key.
 * A failed ALTER used to be ignored, so a later install step also repairs them.
 */
function pp_install_ensure_visitors_indexes($prefix)
{
	$prefix = pp_install_ident($prefix);
	$table = $prefix.'visitors';

	if (!pp_install_table_exists($table)) {
		return;
	}
	if (!pp_install_index_exists($table, 'datetime')) {
		pp_query("ALTER TABLE `{$table}` ADD INDEX `datetime` (`datetime`)") or die("MySQL Error: ". pp_db_error());
	}
	if (!pp_install_index_exists($table, 'referer')) {
		pp_query("ALTER TABLE `{$table}` ADD INDEX `referer` (`referer`(191))") or die("MySQL Error: ". pp_db_error());
	}
	if (!pp_install_index_exists($table, 'ip')) {
		pp_query("ALTER TABLE `{$table}` ADD INDEX `ip` (`ip`(45))") or die("MySQL Error: ". pp_db_error());
	}
}

function Create13Tables($prefix) {

	global $lang_created, $lang_create_config, $lang_create_cat, $lang_create_pixelpost;
	global $lang_create_comments, $lang_create_visitors, $lang_create_banlist;

	// Config table
	pp_query("CREATE TABLE IF NOT EXISTS `{$prefix}config` (
				 `admin` VARCHAR(20) NOT NULL DEFAULT '',
				 `password` VARCHAR(255) NOT NULL DEFAULT '',
				 `email` VARCHAR(90) NOT NULL DEFAULT '',
				 `commentemail` VARCHAR(3) NOT NULL DEFAULT '',
				 `template` VARCHAR(150) NOT NULL DEFAULT '',
				 `imagepath` VARCHAR(150) NOT NULL DEFAULT '',
				 `siteurl` VARCHAR(100) NOT NULL DEFAULT '',
				 `sitetitle` VARCHAR(100) NOT NULL DEFAULT '',
				 `langfile` VARCHAR(100) NOT NULL DEFAULT '',
				 `calendar` VARCHAR(30) NOT NULL DEFAULT '',
				 `crop` VARCHAR(3) NOT NULL DEFAULT '',
				 `thumbwidth` INT(11) NOT NULL,
				 `thumbheight` INT(11) NOT NULL,
				 `thumbnumber` INT(11) NOT NULL,
				 `compression` INT(11) NOT NULL,
				 `dateformat` VARCHAR(30) NOT NULL DEFAULT '') DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci")or die("MySQL Error: ". pp_db_error());
	
	$create_status[$lang_create_config] = $lang_created;

	// Categories Table
	pp_query("CREATE TABLE IF NOT EXISTS `{$prefix}categories` (
				 `id` INT(11) NOT NULL auto_increment,
				 `name` VARCHAR(100) NOT NULL DEFAULT '',
				 KEY id (`id`)) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci")or die("MySQL Error: ". pp_db_error());

	pp_query("INSERT INTO `{$prefix}categories` VALUES (0, 'default')")or die("MySQL Error: ". pp_db_error());
	
	$create_status[$lang_create_cat] = $lang_created;

	// Pixelpost table
	pp_query("CREATE TABLE IF NOT EXISTS `{$prefix}pixelpost` (
				 `id` INT(11) NOT NULL auto_increment,
				 `datetime` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00',
				 `headline` VARCHAR(150) NOT NULL DEFAULT '',
				 `body` TEXT NOT NULL,
				 `image` TEXT NOT NULL,
				 `category` VARCHAR(150) NOT NULL DEFAULT '',
				 KEY id (`id`)) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci")or die("MySQL Error: ". pp_db_error());
	
	$create_status[$lang_create_pixelpost] = $lang_created;

	// Comments table
	pp_query("CREATE TABLE IF NOT EXISTS {$prefix}comments (
				 `id` INT(11) NOT NULL auto_increment,
				 `parent_id` INT(11) NOT NULL DEFAULT '0',
				 `datetime` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00',
				 `ip` VARCHAR(20) NOT NULL DEFAULT '',
				 `message` TEXT NOT NULL,
				 `name` VARCHAR(20) NOT NULL DEFAULT '',
				 `url` VARCHAR(40) NOT NULL DEFAULT '',
				 KEY id (`id`)) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci")or die("MySQL Error: ". pp_db_error());
	
	$create_status[$lang_create_comments] = $lang_created;

	// Visitors table
	pp_query("CREATE TABLE IF NOT EXISTS {$prefix}visitors (
				 `id` INT(11) NOT NULL auto_increment,
				 `datetime` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00',
				 `host` VARCHAR(100) NOT NULL DEFAULT '',
				 `referer` VARCHAR(255) NOT NULL DEFAULT '',
				 `ua` VARCHAR(255) NOT NULL DEFAULT '',
				 `ip` VARCHAR(255) NOT NULL DEFAULT '',
				 `ruri` VARCHAR(150) NOT NULL DEFAULT '',
				 PRIMARY KEY (`id`)) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci")or die("MySQL Error: ". pp_db_error());
	
	$create_status[$lang_create_visitors] = $lang_created;
	
	// Visitors table
	pp_query("CREATE TABLE IF NOT EXISTS {$prefix}banlist (
				 `id` INT(11) NOT NULL auto_increment,
				 `moderation_list` MEDIUMTEXT NOT NULL default '',
				 `blacklist` MEDIUMTEXT NOT NULL default '',
				 `ref_ban_list` MEDIUMTEXT NOT NULL default '',
				 `acceptable_num_links` INT(3) NOT NULL default '2',
				 PRIMARY KEY (`id`)) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci")or die("MySQL Error: ". pp_db_error());
				 
	pp_query("INSERT INTO `{$prefix}banlist` VALUES ( NULL,'','','tramadol\n-online\nadipex\nadvicer\nambien\nbllogspot\ncarisoprodol\ncasino\ncasinos\nbaccarrat\ncialis\ncwas\ncyclen\ncyclobenzaprine\nday-trading\ndiscreetordering\ndutyfree\nduty-free\nfioricet\nfreenet-shopping\nincest\nlevitra\nmacinstruct\nmeridia\nonline-gambling\npaxil\nphentermine\nplatinum-celebs\npoker-chip\npoze\nprescription\nsoma\nslot-machine\ntaboo\nteen\ntramadol\ntrim-spa\nultram\nviagra\nxanax\nbooker\nzolus\nchatroom\npoker\ncasino\ntexas\nholdem','2')")or die("MySQL Error: ". pp_db_error());
	
	$create_status[$lang_create_banlist] = $lang_created;	  
	
	return $create_status;
}

/**
 * This is v1.3 of the config except the password is now MD5
 *
 */
function Set_Configuration($prefix) {	

	global $data, $lang_populated, $lang_create_populate;
	
	$site_url    = get_env('/');
	
	$images_path = "../images/";
	
	$admin     = $data['admin_username'];
	$password  = pp_password_hash(decode($data['admin_password1']));
	
	$query = pp_query("INSERT INTO `{$prefix}config`
	
	(`admin` , `password`       ,  `email`  , `commentemail`  , `template`  ,  `imagepath`     ,   `siteurl`   ,  `sitetitle`  ,  `langfile`  ,   `calendar`    ,  `crop`  ,  `thumbwidth`  ,  `thumbheight`  ,  `thumbnumber`  ,  `compression`  ,    `dateformat`   )VALUES
	(?, ?,    ''     ,      'no'       , 'simple'    , ?   ,  ?  ,  'Pixelpost'  ,   'english'  ,  'No Calendar'  ,  'yes'   ,     '100'      ,      '75'       ,       '5'       ,      '75'       ,    'Y-m-d H:i:s'  )
	
	", array($admin, $password, $images_path, $site_url)) or die("MySQL Error: ". pp_db_error());
	
	$create_status[$lang_create_populate] = $lang_populated;
	
	return $create_status;
}

/**
 * Upgrade the database from 1.3 schema to the 1.4 schema
 *
 */
function UpgradeTo14($prefix) {

	global $lang_created, $lang_create_version, $lang_create_catassoc;

	// Version 1.4
	// Make future upgrade scripts easier by adding a version table
	pp_query("CREATE TABLE IF NOT EXISTS `{$prefix}version` (
				 `id` INT(10) unsigned NOT NULL auto_increment,
				 `upgrade_date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
				 `version` VARCHAR(16) NOT NULL DEFAULT '0',
				 PRIMARY KEY  (`id`),
				 KEY `version` (`version`)) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci")or die("MySQL Error: ". pp_db_error());

	pp_query("INSERT INTO `{$prefix}version` (`version`) VALUES ('1.4')")or die("MySQL Error: ". pp_db_error());
	
	$create_status[$lang_create_version] = $lang_created;

	// Multiple Categories support
	pp_query("CREATE TABLE IF NOT EXISTS `{$prefix}catassoc` (
				 `id` INT(11) NOT NULL auto_increment,
				 `cat_id` INT(11) NOT NULL DEFAULT '0',
				 `image_id` INT(11) NOT NULL DEFAULT '0',
				 PRIMARY KEY  (id),
				 KEY cat_id (`cat_id`),
				 KEY image_id (`image_id`)) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci")or die("MySQL Error: ". pp_db_error());
	
	$create_status[$lang_create_catassoc] = $lang_created;


	$tz = date("Z")/3600; // set the default timezone value equal to the server timezone
	
	// Timezone support added
	pp_query("ALTER TABLE `{$prefix}config` ADD `timezone` FLOAT DEFAULT '".$tz."' NOT NULL")or die("MySQL Error: ". pp_db_error());
	
	// Custom category added
	pp_query("ALTER TABLE `{$prefix}config` ADD `catgluestart` VARCHAR(5) DEFAULT '[' NOT NULL")or die("MySQL Error: ". pp_db_error());
	
	// Custom category added
	pp_query("ALTER TABLE `{$prefix}config` ADD `catglueend` VARCHAR(5) DEFAULT ']' NOT NULL")or die("MySQL Error: ". pp_db_error());
	
	// HTML comment email notification added
	pp_query("ALTER TABLE `{$prefix}config` ADD `htmlemailnote` CHAR(3) DEFAULT 'yes'")or die("MySQL Error: ". pp_db_error());
	
	// Email VARCHAR extended
	pp_query("ALTER TABLE `{$prefix}comments` ADD `email` VARCHAR(100)")or die("MySQL Error: ". pp_db_error());
	
	// Name VARCHAR extended
	pp_query("ALTER TABLE `{$prefix}comments` MODIFY  `name` VARCHAR(30)")or die("MySQL Error: ". pp_db_error());
	
	// URL VARCHAR extended
	pp_query("ALTER TABLE `{$prefix}comments` MODIFY  `url` VARCHAR(70)")or die("MySQL Error: ". pp_db_error());
	
	// ID table added
	pp_query("ALTER TABLE `{$prefix}config` ADD `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST")or die("MySQL Error: ". pp_db_error());
	
	// Add index
	pp_query("ALTER TABLE `{$prefix}categories` DROP INDEX `id`, ADD PRIMARY KEY (`id`)");
	
	// Add index
	pp_query("ALTER TABLE `{$prefix}comments` DROP INDEX `id`, ADD PRIMARY KEY (`id`), ADD INDEX (`parent_id`)");
	
	// Add index
	pp_query("ALTER TABLE `{$prefix}pixelpost` DROP INDEX `id`, ADD PRIMARY KEY (`id`), ADD INDEX (`datetime`)");
	
	// Add index
	pp_install_ensure_visitors_indexes($prefix);
	
	// Move any existing categories into the new category association table
	$result    = pp_query("SELECT `id`, `category` FROM {$prefix}pixelpost")or die("MySQL Error: ". pp_db_error());
	while($row = pp_fetch_array($result,MYSQL_NUM)){
	
		pp_query("INSERT INTO `{$prefix}catassoc` VALUES (0, '{$row[1]}', '{$row[0]}')")or die("MySQL Error: ". pp_db_error());
	}
	
	return $create_status;
}

/**
 * Upgrade the version table from the 1.4 to the 1.41
 *
 */
function UpgradeTo141($prefix) {

	global $lang_updated, $lang_create_update_to;
	
	pp_query("INSERT INTO `{$prefix}version` (`version`) VALUES ('1.41')")or die("MySQL Error: ". pp_db_error());
	
	$create_status[$lang_create_update_to." 1.41"] = $lang_updated;
	
	return $create_status;
}

/**
 * Upgrade the version table to 1.499 (means 1.5alpha)
 *
 */
function UpgradeTo1501($prefix) {

	global $lang_created, $lang_create_addons;
	
	if(!is_field_exists('moderate_comments','config')) {
	
		// Add moterate_comments
		pp_query("ALTER TABLE `{$prefix}config` ADD `moderate_comments` VARCHAR(3) DEFAULT 'no' NOT NULL ")or die("MySQL Error: ". pp_db_error());

		// Add publish
		pp_query("ALTER TABLE `{$prefix}comments` ADD `publish` VARCHAR(3) DEFAULT 'yes' NOT NULL ")or die("MySQL Error: ". pp_db_error());
	}

	// Create addons table
	pp_query("CREATE TABLE `{$prefix}addons` (
				 `id` INT(11) NOT NULL auto_increment,
				 `addon_name` VARCHAR(66) NOT NULL DEFAULT '',
				 `status` VARCHAR(3) NOT NULL DEFAULT 'on',
				 `type` VARCHAR(15) NOT NULL DEFAULT 'normal',
				 PRIMARY KEY (`id`)) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci")or die("MySQL Error: ". pp_db_error());
				 
	$create_status[$lang_create_addons] = $lang_created;

	// Populate the addons table
	refresh_addons_table('../addons');
	
	// Update version
	pp_query("INSERT INTO `{$prefix}version` (`version`) VALUES ('1.49931')")or die("MySQL Error: ". pp_db_error());
	
	return $create_status;
}

function UpgradeTo15011($prefix) {

	global $lang_updated, $lang_create_update_to;

	$create_status[null] = null;

	if(is_field_exists ('clean_url','config')) {
	
		// del clean_url field from config table
		pp_query("ALTER TABLE `{$prefix}config` DROP `clean_url`")or die("MySQL Error: ". pp_db_error());

		// del clean_url field from pixelpost table
		pp_query("ALTER TABLE `{$prefix}pixelpost` DROP `clean_url`")or die("MySQL Error: ". pp_db_error());

		// update version
		pp_query("INSERT INTO `{$prefix}version` (`version`) VALUES ('1.4995')")or die("MySQL Error: ". pp_db_error());
		
		$create_status[$lang_create_update_to." 1.5 &alpha;"] = $lang_updated;
	}
	
	return $create_status;
}

function UpgradeTo15012($prefix) {

	global $lang_updated, $lang_create_update_to;

	$create_status[null] = null;

	if(!is_field_exists('timestamp','config')) {
	
		// add timestamp
		pp_query("ALTER TABLE `{$prefix}config` ADD `timestamp` VARCHAR(4) DEFAULT 'yes' NOT NULL ")or die("MySQL Error: ". pp_db_error());

		// update version
		pp_query("INSERT INTO `{$prefix}version` (`version`) VALUES ('1.4995')")or die("MySQL Error: ". pp_db_error());
		
		$create_status[$lang_create_update_to." 1.5 &alpha;"] = $lang_updated;
	}
	
	return $create_status;
}

/**
 * Upgrade the version table to 1.5beta
 *
 */
function UpgradeTo15beta($prefix,$newversion) {
	
	global $lang_created, $lang_updated, $lang_create_update_to, $lang_create_addons;

	$create_status[null] = null;

	if(!is_field_exists('moderate_comments','config')) {
	
		// add moterate_comments field to config table
		pp_query("ALTER TABLE `{$prefix}config` ADD `moderate_comments` VARCHAR(3) DEFAULT 'no' NOT NULL ")or die("MySQL Error: ". pp_db_error());

		// add publish field to comments table
		pp_query("ALTER TABLE {$prefix}comments ADD `publish` VARCHAR(3) DEFAULT 'yes' NOT NULL")or die("MySQL Error: ". pp_db_error());
	}

	// Create addons table if necessary
	if(!is_table_created('addons')) {
	
		pp_query("CREATE TABLE `{$prefix}addons` (
					 `id` INT(11) NOT NULL auto_increment,
					 `addon_name` VARCHAR(66) NOT NULL DEFAULT '',		
					 `status` VARCHAR(3) NOT NULL DEFAULT 'on',		
					 `type` VARCHAR(15) NOT NULL DEFAULT 'normal',
					 PRIMARY KEY (`id`)) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci")or die("MySQL Error: ". pp_db_error());
		
		refresh_addons_table('../addons/');
		
		$create_status[$lang_create_addons] = $lang_created;
		
	}

	if(!is_field_exists('timestamp','config')) {
	
		// Timestamp
		pp_query("ALTER TABLE `{$prefix}config` ADD `timestamp` VARCHAR(4) DEFAULT 'yes' NOT NULL")or die("MySQL Error: ". pp_db_error());
	}
	
	if(!is_field_exists('visitorbooking','config')) {
	
		// Visitor booking ON/OFF switch
		pp_query("ALTER TABLE `{$prefix}config` ADD `visitorbooking` VARCHAR(4) DEFAULT 'yes' NOT NULL")or die("MySQL Error: ". pp_db_error());

		// Update version
		pp_query("INSERT INTO `{$prefix}version` (`version`) VALUES (".$newversion.")")or die("MySQL Error: ". pp_db_error());
		
		$create_status[$lang_create_update_to."&nbsp;".$newversion." &beta;"] = $lang_updated;
	}
	
	return $create_status;
}

function UpgradeTo15final($prefix,$newversion) {

	global $lang_updated, $lang_create_update_to;
	
	$create_status[null] = null;
	
	if(is_field_exists('clean_url','config')) {
	
		// Delete clean_url field from config table
		pp_query("ALTER TABLE `{$prefix}config` DROP `clean_url`")or die("MySQL Error: ". pp_db_error());

		// Delete clean_url field from pixelpost table
		pp_query("ALTER TABLE `{$prefix}pixelpost` DROP `clean_url`")or die("MySQL Error: ". pp_db_error());

		// Update version
		pp_query("INSERT INTO `{$prefix}version` (`version`) VALUES ('1.5')")or die("MySQL Error: ". pp_db_error());
		
		$create_status[$lang_create_update_to."&nbsp;".$newversion." final"] = $lang_updated;
	}
	
	return $create_status;
}

function UpgradeTo16beta($prefix, $newversion) {
	
	global $lang_updated, $lang_create_update_to;

	pp_install_ensure_tags_table($prefix);

	// Add alternative language
	pp_install_add_column($prefix.'config', 'altlangfile', "VARCHAR(100) DEFAULT 'Off' NOT NULL");
	
	pp_install_add_column($prefix.'pixelpost', 'alt_headline', "VARCHAR(150) DEFAULT '' NOT NULL");
	pp_install_add_column($prefix.'pixelpost', 'alt_body', "TEXT");
	
	pp_install_add_column($prefix.'categories', 'alt_name', "VARCHAR(100) DEFAULT 'DEFAULT' NOT NULL");

	// Add markdown. A retry after the later ENUM conversion keeps that column.
	if (!pp_install_column_exists($prefix.'config', 'markdown')) {
		pp_install_add_column($prefix.'config', 'markdown', "VARCHAR(1) DEFAULT 'f' NOT NULL");
	}

	// Drop moderate comments
	pp_install_drop_column($prefix.'config', 'moderate_comments');

	// Add global comment settings
	pp_install_add_column($prefix.'config', 'global_comments', "ENUM('A', 'M', 'F') NOT NULL DEFAULT 'A'");
	
	// Add picture based comment disable
	pp_install_add_column($prefix.'pixelpost', 'comments', "ENUM('A', 'M', 'F') NOT NULL DEFAULT 'A'");

	// Convert markdown to the later ENUM, unless a retry already did that.
	$markdown = pp_query("SHOW COLUMNS FROM `{$prefix}config` LIKE 'markdown'");
	$markdown_row = $markdown ? pp_fetch_assoc($markdown) : false;
	$markdown_type = '';
	if (is_array($markdown_row)) {
		$markdown_type = strtolower((string) ($markdown_row['Type'] ?? $markdown_row['type'] ?? ''));
	}
	if ($markdown_type !== '' && strpos($markdown_type, 'enum') === false) {
		pp_install_drop_column($prefix.'config', 'markdown');
		pp_install_add_column($prefix.'config', 'markdown', "ENUM('F', 'T') NOT NULL DEFAULT 'F'");
	}

	// Add exif
	pp_install_add_column($prefix.'config', 'exif', "ENUM('F', 'T') NOT NULL DEFAULT 'T'");

	// Add picture based exif
	pp_install_add_column($prefix.'pixelpost', 'exif_info', "TEXT NULL DEFAULT NULL");

	// Add token field
	pp_install_add_column($prefix.'config', 'token', "ENUM('F', 'T') NOT NULL DEFAULT 'T'");

	// Add token time
	pp_install_add_column($prefix.'config', 'token_time', "VARCHAR(2) NOT NULL DEFAULT '5'");

	// Add comment dsbl
	pp_install_add_column($prefix.'config', 'comment_dsbl', "ENUM('F', 'T') NOT NULL DEFAULT 'F'");

	// Add comment time between
	pp_install_add_column($prefix.'config', 'comment_timebetween', "VARCHAR(3) NOT NULL DEFAULT '30'");

	// Add rss type
	pp_install_add_column($prefix.'config', 'rsstype', "ENUM('F', 'T', 'O' ,'N') NOT NULL DEFAULT 'T'");

	// Add feed items
	pp_install_add_column($prefix.'config', 'feeditems', "VARCHAR(3) NOT NULL DEFAULT '10'");

	// no_uri_comments
	pp_install_add_column($prefix.'config', 'max_uri_comments', "VARCHAR(3) NOT NULL DEFAULT '5'");

	// Update version
	pp_query("INSERT INTO `{$prefix}version` (`version`) VALUES ('".$newversion."')")or die("MySQL Error: ". pp_db_error());

	$create_status[$lang_create_update_to."&nbsp;".$newversion." &beta;"] = $lang_updated;
	
	return $create_status;
}

function UpgradeTo16final($prefix, $newversion) {

	global $lang_updated, $lang_create_update_to;
	
	// Drop rss type
	pp_query("ALTER TABLE `{$prefix}config` DROP `rsstype`");
	
	// Add rsst ype field
	pp_query("ALTER TABLE `{$prefix}config` ADD `rsstype` ENUM('F', 'T', 'O' ,'N') NOT NULL DEFAULT 'T'")or die("MySQL Error: ". pp_db_error());

	// Update version
	pp_query("INSERT INTO `{$prefix}version` (version) VALUES ($newversion)")or die("MySQL Error: ". pp_db_error());

	$create_status[$lang_create_update_to."&nbsp;".$newversion." final"] = $lang_updated;
	
	return $create_status;
}

function UpgradeTo17($prefix, $newversion) {

	global $lang_updated, $lang_create_update_to;
	
	$create_status[null] = null;
	
	if(!is_field_exists('thumbnailpath','config')) {
	
	// Add admin langfile
	pp_query("ALTER TABLE `{$prefix}config` ADD `admin_langfile` VARCHAR(100) NOT NULL DEFAULT 'english'")or die("MySQL Error: ". pp_db_error());
	
	// Add thumbnail path
	pp_query("ALTER TABLE `{$prefix}config` ADD `thumbnailpath` VARCHAR(150) NOT NULL DEFAULT '../thumbnails/' AFTER `imagepath`")or die("MySQL Error: ". pp_db_error());
	
	// Add sub title
	pp_query("ALTER TABLE `{$prefix}config` ADD `subtitle` VARCHAR(100) NOT NULL DEFAULT 'Authentic photoblog flavour' AFTER `sitetitle`")or die("MySQL Error: ". pp_db_error());
	
	// Drop rss type field
	pp_query("ALTER TABLE `{$prefix}config` DROP `rsstype`");
	
	// Add rss type field
	pp_query("ALTER TABLE `{$prefix}config` ADD `rsstype` ENUM('F', 'FO', 'T', 'O', 'N') NOT NULL DEFAULT 'T' AFTER `max_uri_comments`")or die("MySQL Error: ". pp_db_error());
	
	// Add feed discovery
	pp_query("ALTER TABLE `{$prefix}config` ADD `feed_discovery` ENUM('RA', 'R', 'A', 'E', 'N') NOT NULL DEFAULT 'RA' AFTER `rsstype`")or die("MySQL Error: ". pp_db_error());
	
	// Add feed title
	pp_query("ALTER TABLE `{$prefix}config` ADD `feed_title` VARCHAR(100) NOT NULL DEFAULT 'Pixelpost' AFTER `feed_discovery`")or die("MySQL Error: ". pp_db_error());
	
	// Add feed description
	pp_query("ALTER TABLE `{$prefix}config` ADD `feed_description` VARCHAR(100) NOT NULL DEFAULT 'Authentic photoblog flavour' AFTER `feed_title`")or die("MySQL Error: ". pp_db_error());
	
	// Add feed copyright
	pp_query("ALTER TABLE `{$prefix}config` ADD `feed_copyright` VARCHAR(100) NOT NULL DEFAULT 'Copyright 2007 yoursite.com, All Rights Reserved' AFTER `feed_description`")or die("MySQL Error: ". pp_db_error());
	
	// Add allow comment feed
	pp_query("ALTER TABLE `{$prefix}config` ADD `allow_comment_feed`  ENUM('Y', 'N') NOT NULL DEFAULT 'Y' AFTER `feed_copyright`")or die("MySQL Error: ". pp_db_error());
	
	// Add external feed
	pp_query("ALTER TABLE `{$prefix}config` ADD `feed_external` VARCHAR(150) NOT NULL DEFAULT '' AFTER `allow_comment_feed`")or die("MySQL Error: ". pp_db_error());
	
	// Add external feed type
	pp_query("ALTER TABLE `{$prefix}config` ADD `feed_external_type` ENUM('ER', 'EA') NOT NULL DEFAULT 'ER' AFTER `feed_external`")or die("MySQL Error: ". pp_db_error());
	
	// Add display order
	pp_query("ALTER TABLE `{$prefix}config` ADD `display_order` ENUM('default', 'reversed') NOT NULL DEFAULT 'default'")or die("MySQL Error: ". pp_db_error());
		
	// Add admin thumb sharpening
	pp_query("ALTER TABLE `{$prefix}config` ADD `thumb_sharpening` VARCHAR(1) DEFAULT '0'")or die("MySQL Error: ". pp_db_error());
	
	// Add display sort by
	pp_query("ALTER TABLE `{$prefix}config` ADD `display_sort_by` VARCHAR(150) NOT NULL DEFAULT 'datetime' AFTER `display_order`")or die("MySQL Error: ". pp_db_error());
		
	// Dorop comment_dsbl
	pp_query("ALTER TABLE `{$prefix}config` DROP `comment_dsbl`")or die("MySQL Error: ". pp_db_error());
	
	// Update thumbnail path
	pp_query("UPDATE `{$prefix}config` SET `thumbnailpath` = '../thumbnails/'")or die("MySQL Error: ". pp_db_error());
	
	// Update version
	pp_query("INSERT INTO `{$prefix}version` (version) VALUES ($newversion)")or die("MySQL Error: ". pp_db_error());
	
	$create_status[$lang_create_update_to."&nbsp;".$newversion] = $lang_updated;
	
	}
	
	return $create_status;
}
function UpgradeTo171($prefix, $newversion) {

	global $lang_updated, $lang_create_update_to;
	
	deactivateAddons($prefix);
	activatePxlpstAddons($prefix);
	
	$create_status[null] = null;

	// 1.7.2 front and admin language selection reads this table.
	pp_query("
		CREATE TABLE IF NOT EXISTS `{$prefix}localization` (
	  	`id` int(11) NOT NULL auto_increment,
	  	`pp_supp_lang` text,
	  	`user_supp_lang` text,
	  	PRIMARY KEY  (`id`)) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
	") or die("MySQL Error: ". pp_db_error());
	$existing = pp_query("SELECT COUNT(*) FROM `{$prefix}localization`");
	$count = 0;
	if ($existing && ($row = pp_fetch_row($existing))) {
		$count = (int) $row[0];
	}
	if ($count === 0) {
		$pp_supp_lang = serialize(array('english'=>array('EN','English')));
		pp_query("INSERT INTO `{$prefix}localization` (`pp_supp_lang`) VALUE (?)", array($pp_supp_lang)) or die("MySQL Error: ". pp_db_error());
		$user_supp_lang = serialize(array(
						  'dutch'=>array('NL','Nederlands'),
						  'french'=>array('FR','Français'),
						  'german'=>array('DE','Deutsch'),
						  'italian'=>array('IT','Italiano'),
						  'norwegian'=>array('NO','Norsk'),
						  'persian'=>array('FA','Farsi'),
						  'polish'=>array('PL','Polskiego'),
						  'portuguese'=>array('PT','Português'),
						  'simplified_chinese'=>array('ZH','Chinese'),
						  'spanish'=>array('ES','Español'),
						  'swedish'=>array('SV','Svenska'),
						  'danish'=>array('DA','Dansk'),
						  'japanese'=>array('JA','Japanese'),
						  'hungarian'=>array('HU','Magyar'),
						  'romanian'=>array('RO','Romana'),
						  'russian'=>array('RU','Russian'),
						  'czech'=>array('CS','Česky')
						 ));
		pp_query("UPDATE `{$prefix}localization` SET `user_supp_lang` = ?", array($user_supp_lang)) or die("MySQL Error: ". pp_db_error());
	}

	pp_query("ALTER TABLE `{$prefix}config` MODIFY `password` VARCHAR(255) NOT NULL DEFAULT ''") or die("MySQL Error: ". pp_db_error());
	pp_query("ALTER TABLE `{$prefix}config` ADD `remember_selector` VARCHAR(32) NOT NULL DEFAULT ''") or die("MySQL Error: ". pp_db_error());
	pp_query("ALTER TABLE `{$prefix}config` ADD `remember_validator` VARCHAR(64) NOT NULL DEFAULT ''") or die("MySQL Error: ". pp_db_error());
	pp_query("ALTER TABLE `{$prefix}config` ADD `remember_expires` DATETIME NULL DEFAULT NULL") or die("MySQL Error: ". pp_db_error());
	pp_query("ALTER TABLE `{$prefix}config` ADD `reset_selector` VARCHAR(32) NOT NULL DEFAULT ''") or die("MySQL Error: ". pp_db_error());
	pp_query("ALTER TABLE `{$prefix}config` ADD `reset_validator` VARCHAR(64) NOT NULL DEFAULT ''") or die("MySQL Error: ". pp_db_error());
	pp_query("ALTER TABLE `{$prefix}config` ADD `reset_expires` DATETIME NULL DEFAULT NULL") or die("MySQL Error: ". pp_db_error());
	pp_query("UPDATE `{$prefix}config` SET `token` = 'T'") or die("MySQL Error: ". pp_db_error());
	pp_ensure_config_option_columns($prefix);
	pp_query("
		CREATE TABLE IF NOT EXISTS `{$prefix}auth_log` (
			`id` INT(11) NOT NULL auto_increment,
			`ip` VARCHAR(45) NOT NULL DEFAULT '',
			`action` VARCHAR(20) NOT NULL DEFAULT '',
			`attempted_at` DATETIME NOT NULL,
			PRIMARY KEY (`id`),
			KEY `ip_action` (`ip`, `action`, `attempted_at`)
		) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
	") or die("MySQL Error: ". pp_db_error());
	
	// Update version
	pp_query("INSERT INTO `{$prefix}version` (version) VALUES ($newversion)")or die("MySQL Error: ". pp_db_error());
	
	$create_status[$lang_create_update_to."&nbsp;".$newversion] = $lang_updated;
	
	return $create_status;
}


function UpgradeTo18($prefix, $newversion) {

	global $lang_updated, $lang_create_update_to;
	
	deactivateAddons($prefix);
	activatePxlpstAddons($prefix);
	
	$create_status[null] = null;

	pp_query("
		CREATE TABLE IF NOT EXISTS `{$prefix}localization` (
	  	`id` int(11) NOT NULL auto_increment,
	  	`pp_supp_lang` text,
	  	`user_supp_lang` text,
	  	PRIMARY KEY  (`id`)) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
	") or die("MySQL Error: ". pp_db_error());
	$pp_supp_lang = array('english'=>array('EN','English'));
	$pp_supp_lang = serialize($pp_supp_lang);
	pp_query("INSERT INTO `{$prefix}localization` (`pp_supp_lang`) VALUE (?)", array($pp_supp_lang)) or die("MySQL Error: ". pp_db_error());
	$user_supp_lang = array('dutch'=>array('NL','Nederlands'),
						  'french'=>array('FR','Français'),
						  'german'=>array('DE','Deutsch'),
						  'italian'=>array('IT','Italiano'),
						  'norwegian'=>array('NO','Norsk'),
						  'persian'=>array('FA','Farsi'),
						  'polish'=>array('PL','Polskiego'),
						  'portuguese'=>array('PT','Português'),
						  'simplified_chinese'=>array('ZH','Chinese'),//CN
						  'spanish'=>array('ES','Español'),
						  'swedish'=>array('SV','Svenska'),//SE
						  'danish'=>array('DA','Dansk'),//DK
						  'japanese'=>array('JA','Japanese'),//JP
						  'hungarian'=>array('HU','Magyar'),
						  'romanian'=>array('RO','Romana'),
						  'russian'=>array('RU','Russian'),
						  'czech'=>array('CS','Česky')
						 );

	$user_supp_lang = serialize($user_supp_lang);
	pp_query("UPDATE `{$prefix}localization` SET `user_supp_lang` = ?", array($user_supp_lang)) or die("MySQL Error: ". pp_db_error());
	pp_ensure_config_option_columns($prefix);

	// Update version
	pp_query("INSERT INTO `{$prefix}version` (version) VALUES ($newversion)")or die("MySQL Error: ". pp_db_error());
	
	$create_status[$lang_create_update_to."&nbsp;".$newversion] = $lang_updated;
	
	return $create_status;
}

/**
 * Record PixelPost 2.0.0. The version column must keep the patch number,
 * which a FLOAT column cannot store.
 */
function UpgradeTo200($prefix, $newversion)
{
	global $lang_updated, $lang_create_update_to;

	$create_status = array();
	$prefix = preg_replace('/[^A-Za-z0-9_]/', '', (string) $prefix);

	pp_install_ensure_tags_table($prefix);
	pp_install_ensure_visitors_indexes($prefix);

	pp_query("ALTER TABLE `{$prefix}version` MODIFY `version` VARCHAR(16) NOT NULL DEFAULT '0'") or die("MySQL Error: ". pp_db_error());
	pp_query("INSERT INTO `{$prefix}version` (`version`) VALUES (?)", array((string) $newversion)) or die("MySQL Error: ". pp_db_error());

	$create_status[$lang_create_update_to."&nbsp;".$newversion] = $lang_updated;

	return $create_status;
}
?>