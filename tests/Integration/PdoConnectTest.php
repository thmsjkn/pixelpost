<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class PdoConnectTest extends TestCase
{
    public function testConnectUsesUtf8mb4AndPreparedQueries(): void
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        $this->assertTrue(pp_db_connect($config['db_host'], $config['db_name'], $config['db_user'], $config['db_pass']));

        $charset = pp_query("SHOW VARIABLES LIKE 'character_set_client'");
        $this->assertNotFalse($charset);
        $row = pp_fetch_assoc($charset);
        $this->assertSame('utf8mb4', $row['Value']);

        $hostile = "x' OR '1'='1";
        $result = pp_query('SELECT ? AS payload', [$hostile]);
        $this->assertNotFalse($result);
        $payload = pp_fetch_assoc($result);
        $this->assertSame($hostile, $payload['payload']);
        $this->assertNotSame('', pp_server_info());
    }
}
