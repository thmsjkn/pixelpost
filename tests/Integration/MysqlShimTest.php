<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class MysqlShimTest extends TestCase
{
    public function testShimConnectsAndQueriesMariaDb(): void
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        $link = mysql_connect($config['db_host'], $config['db_user'], $config['db_pass']);
        $this->assertNotFalse($link);
        $this->assertTrue(mysql_select_db($config['db_name']));

        $result = mysql_query('SELECT DATABASE() AS db_name');
        $this->assertNotFalse($result);
        $row = mysql_fetch_assoc($result);
        $this->assertSame($config['db_name'], $row['db_name']);
        $this->assertNotSame('', (string) mysql_get_server_info());
    }
}
