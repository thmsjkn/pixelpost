<?php
require_once __DIR__ . '/deny_direct.php';
pp_deny_direct_file(__FILE__);
/**
 * PDO database layer for PixelPost 2.0.
 */

if (defined('PIXELPOST_DB')) {
	return;
}
define('PIXELPOST_DB', true);

if (!defined('MYSQL_ASSOC')) {
	define('MYSQL_ASSOC', PDO::FETCH_ASSOC);
}
if (!defined('MYSQL_NUM')) {
	define('MYSQL_NUM', PDO::FETCH_NUM);
}
if (!defined('MYSQL_BOTH')) {
	define('MYSQL_BOTH', PDO::FETCH_BOTH);
}

/**
 * @return PDO|null
 */
function pp_db()
{
	if (isset($GLOBALS['pp_pdo']) && $GLOBALS['pp_pdo'] instanceof PDO) {
		return $GLOBALS['pp_pdo'];
	}
	return null;
}

function pp_db_error()
{
	if (!empty($GLOBALS['pp_db_error'])) {
		return $GLOBALS['pp_db_error'];
	}
	$pdo = pp_db();
	if ($pdo) {
		$info = $pdo->errorInfo();
		if (!empty($info[2])) {
			return $info[2];
		}
	}
	return '';
}

function pp_db_errno()
{
	$pdo = pp_db();
	if (!$pdo) {
		return 0;
	}
	$info = $pdo->errorInfo();
	return isset($info[1]) ? (int) $info[1] : 0;
}

function pp_db_connect($host, $database, $user, $password)
{
	$GLOBALS['pp_db_error'] = '';
	try {
		$dsn = 'mysql:host=' . $host . ';dbname=' . $database . ';charset=utf8mb4';
		$pdo = new PDO($dsn, $user, $password, [
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_BOTH,
			PDO::ATTR_EMULATE_PREPARES => true,
		]);
		$pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
		$GLOBALS['pp_pdo'] = $pdo;
		return true;
	} catch (PDOException $e) {
		$GLOBALS['pp_pdo'] = null;
		$GLOBALS['pp_db_error'] = $e->getMessage();
		return false;
	}
}

function pp_db_connect_server($host, $user, $password)
{
	$GLOBALS['pp_db_error'] = '';
	try {
		$dsn = 'mysql:host=' . $host . ';charset=utf8mb4';
		$pdo = new PDO($dsn, $user, $password, [
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_BOTH,
			PDO::ATTR_EMULATE_PREPARES => true,
		]);
		$pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
		$GLOBALS['pp_pdo'] = $pdo;
		return true;
	} catch (PDOException $e) {
		$GLOBALS['pp_pdo'] = null;
		$GLOBALS['pp_db_error'] = $e->getMessage();
		return false;
	}
}

function pp_db_select($database)
{
	$pdo = pp_db();
	if (!$pdo) {
		return false;
	}
	try {
		$pdo->exec('USE `' . str_replace('`', '', $database) . '`');
		return true;
	} catch (PDOException $e) {
		$GLOBALS['pp_db_error'] = $e->getMessage();
		return false;
	}
}

/**
 * @param array<int|string, mixed> $params
 * @return PDOStatement|false
 */
function pp_query($sql, $params = [])
{
	$pdo = pp_db();
	if (!$pdo) {
		$GLOBALS['pp_db_error'] = 'No database connection';
		return false;
	}

	try {
		if ($params === []) {
			$result = $pdo->query($sql);
		} else {
			$stmt = $pdo->prepare($sql);
			$stmt->execute(array_values($params));
			$result = $stmt;
		}
		$GLOBALS['pp_db_error'] = '';
		return $result;
	} catch (PDOException $e) {
		$GLOBALS['pp_db_error'] = $e->getMessage();
		return false;
	}
}

function pp_fetch_array($result, $mode = PDO::FETCH_BOTH)
{
	if (!$result instanceof PDOStatement) {
		return false;
	}
	$row = $result->fetch($mode);
	return $row === false ? false : $row;
}

function pp_fetch_assoc($result)
{
	return pp_fetch_array($result, PDO::FETCH_ASSOC);
}

function pp_fetch_row($result)
{
	return pp_fetch_array($result, PDO::FETCH_NUM);
}

function pp_num_rows($result)
{
	if (!$result instanceof PDOStatement) {
		return 0;
	}
	return $result->rowCount();
}

function pp_insert_id()
{
	$pdo = pp_db();
	if (!$pdo) {
		return 0;
	}
	return $pdo->lastInsertId();
}

function pp_server_info()
{
	$pdo = pp_db();
	if (!$pdo) {
		return '';
	}
	return (string) $pdo->getAttribute(PDO::ATTR_SERVER_VERSION);
}

function pp_list_fields($database, $table)
{
	$database = str_replace('`', '', $database);
	$table = str_replace('`', '', $table);
	return pp_query('SELECT * FROM `' . $database . '`.`' . $table . '` LIMIT 0');
}

function pp_num_fields($result)
{
	if (!$result instanceof PDOStatement) {
		return 0;
	}
	return $result->columnCount();
}

function pp_field_name($result, $offset)
{
	if (!$result instanceof PDOStatement) {
		return false;
	}
	$meta = $result->getColumnMeta($offset);
	return $meta && isset($meta['name']) ? $meta['name'] : false;
}

function pp_table_prefix()
{
	global $pixelpost_db_prefix;
	$prefix = isset($pixelpost_db_prefix) ? $pixelpost_db_prefix : '';
	return preg_replace('/[^A-Za-z0-9_]/', '', $prefix);
}

function pp_sql_escape($value)
{
	$pdo = pp_db();
	if (!$pdo) {
		return addslashes((string) $value);
	}
	$quoted = $pdo->quote((string) $value);
	if ($quoted === false) {
		return addslashes((string) $value);
	}
	if (strlen($quoted) >= 2 && $quoted[0] === "'" && substr($quoted, -1) === "'") {
		return substr($quoted, 1, -1);
	}
	return $quoted;
}

function pp_sql_order_column($column)
{
	$allowed = ['datetime', 'id', 'headline', 'alt_headline', 'image'];
	return in_array($column, $allowed, true) ? $column : 'datetime';
}

function pp_sql_order_direction($direction)
{
	return strtoupper((string) $direction) === 'ASC' ? 'ASC' : 'DESC';
}

function pp_sql_headline_column($language_abr, $default_language_abr)
{
	return ($language_abr == $default_language_abr) ? 'headline' : 'alt_headline';
}

function pp_sql_tag_column($language_abr, $default_language_abr)
{
	$column = ($language_abr == $default_language_abr) ? 'tag' : 'alt_tag';
	return pp_sql_identifier($column, ['tag', 'alt_tag'], 'tag');
}

/**
 * @param mixed $ids
 * @return list<int>
 */
function pp_int_ids($ids)
{
	$out = [];
	foreach ((array) $ids as $id) {
		$out[] = (int) $id;
	}
	return $out;
}

function pp_in_placeholders($count)
{
	$count = (int) $count;
	if ($count < 1) {
		return 'NULL';
	}
	return implode(',', array_fill(0, $count, '?'));
}

function pp_sql_identifier($name, array $allowed, $fallback)
{
	return in_array($name, $allowed, true) ? $name : $fallback;
}

/**
 * Fresh 1.71 installs previously skipped the original 1.7.1 option columns
 * because those ALTER statements lived in an unused later upgrade function.
 */
function pp_ensure_config_option_columns($prefix)
{
	$prefix = preg_replace('/[^A-Za-z0-9_]/', '', (string) $prefix);
	if ($prefix === '') {
		return;
	}

	$table = $prefix . 'config';
	$exists = pp_query("SHOW TABLES LIKE '" . $table . "'");
	if (!$exists || !pp_fetch_row($exists)) {
		return;
	}

	$columns = array();
	$result = pp_query('SHOW COLUMNS FROM `' . $table . '`');
	if (!$result) {
		return;
	}
	while ($row = pp_fetch_assoc($result)) {
		$columns[] = $row['Field'];
	}

	if (!in_array('feed_enclosure', $columns, true)) {
		pp_query("ALTER TABLE `{$table}` ADD `feed_enclosure` ENUM('Y', 'N') NOT NULL DEFAULT 'Y'");
	}
	if (!in_array('daysafterlastpost', $columns, true)) {
		pp_query("ALTER TABLE `{$table}` ADD `daysafterlastpost` VARCHAR(3) NOT NULL DEFAULT '1'");
	}
}
