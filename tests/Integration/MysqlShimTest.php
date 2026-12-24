<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class MysqlShimTest extends TestCase
{
    public function testMysqlApiIsGone(): void
    {
        $this->assertFalse(function_exists('mysql_connect'));
        $this->assertFalse(function_exists('mysql_query'));
        $this->assertTrue(function_exists('pp_query'));
    }
}
