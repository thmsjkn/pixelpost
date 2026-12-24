<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/Support/HttpClient.php';
require_once dirname(__DIR__) . '/Support/InstallHarness.php';

final class PhotoblogSchemaTest extends TestCase
{
    private HttpClient $http;
    private InstallHarness $install;

    protected function setUp(): void
    {
        $this->http = new HttpClient();
        $this->install = new InstallHarness($this->http);
        $this->install->install();
    }

    protected function tearDown(): void
    {
        $this->install->cleanup();
    }

    public function testFreshSchemaConfigAndAdminPassword(): void
    {
        $pdo = $this->install->pdo();
        $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        foreach (['pixelpost_config', 'pixelpost_pixelpost', 'pixelpost_comments', 'pixelpost_banlist', 'pixelpost_tags', 'pixelpost_categories'] as $table) {
            $this->assertContains($table, $tables);
        }

        $config = $pdo->query('SELECT admin, password, template, langfile, token, daysafterlastpost, feed_enclosure FROM pixelpost_config LIMIT 1')->fetch(PDO::FETCH_ASSOC);
        $this->assertSame(InstallHarness::ADMIN_USER, $config['admin']);
        $this->assertTrue(password_verify(InstallHarness::ADMIN_PASS, $config['password']));
        $this->assertSame('simple', $config['template']);
        $this->assertSame('english', $config['langfile']);
        $this->assertSame('T', $config['token']);
        $this->assertSame('1', (string) $config['daysafterlastpost']);
        $this->assertSame('Y', $config['feed_enclosure']);

        $configFile = rtrim($GLOBALS['pixelpostTestConfig']['docroot'], '/') . '/includes/pixelpost.php';
        $this->assertFileExists($configFile);
        $this->assertStringContainsString('pixelpost_db_pixelpost', (string) file_get_contents($configFile));
    }
}
