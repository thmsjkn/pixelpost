<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class DatabaseSmokeTest extends TestCase
{
    public function testMariaDbTestDatabaseIsReachable(): void
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            $config['db_host'],
            $config['db_name']
        );

        $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);

        $database = $pdo->query('SELECT DATABASE()')->fetchColumn();
        $this->assertSame($config['db_name'], $database);
    }
}
