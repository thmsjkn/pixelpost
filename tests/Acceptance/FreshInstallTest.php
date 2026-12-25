<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/Support/InstallHarness.php';

final class FreshInstallTest extends TestCase
{
    /** @var array<string,string> */
    private array $cookies = [];

    protected function tearDown(): void
    {
        $this->cleanupInstall();
        $this->cookies = [];
    }

    public function testFreshInstallWritesConfigAndSchemaThroughPdo(): void
    {
        $this->cleanupInstall();
        $this->allowInstallerWrites();
        $this->cookies = [];

        $config = $GLOBALS['pixelpostTestConfig'];
        $hidden = [];

        $this->request('GET', '/admin/install.php?view=install&cat=database');
        $body = $this->request('POST', '/admin/install.php?view=install&cat=database', [
            'db_host' => $config['db_host'],
            'db_name' => $config['db_name'],
            'db_user' => $config['db_user'],
            'db_pass' => $config['db_pass'],
            'tbl_prefix' => 'pixelpost_',
            'db_check' => 'true',
            'submit' => 'Test',
        ]);
        $this->assertStringNotContainsString('Fatal error', $body);
        $this->assertStringNotContainsString('Parse error', $body);
        $hidden = $this->hiddenFields($body);
        $this->assertArrayHasKey('db_name', $hidden);

        $body = $this->request('POST', '/admin/install.php?view=install&cat=administrator', $hidden + [
            'admin_language' => 'english',
            'admin_username' => 'phase2admin',
            'admin_password1' => 'phase2pass',
            'admin_password2' => 'phase2pass',
            'admin_email1' => 'phase2@example.test',
            'admin_email2' => 'phase2@example.test',
            'send_email' => '0',
            'admin_check' => 'true',
            'submit' => 'Verify',
        ]);
        $this->assertStringNotContainsString('Fatal error', $body);
        $hidden = $this->hiddenFields($body);

        $body = $this->request('POST', '/admin/install.php?view=install&cat=settings', $hidden + [
            'pp_title' => 'Phase 2 PixelPost',
            'pp_sub_title' => 'PDO install',
            'pp_path' => rtrim($config['base_url'], '/') . '/',
            'pp_timezone' => '0',
            'pp_timezone_dst' => '0',
            'settings_check' => 'true',
            'submit' => 'Verify',
        ]);
        $this->assertStringNotContainsString('Fatal error', $body);
        $hidden = $this->hiddenFields($body);

        $body = $this->request('POST', '/admin/install.php?view=install&cat=configuration', $hidden + [
            'submit' => 'Continue',
        ]);
        $this->assertStringNotContainsString('Fatal error', $body);
        $this->assertFileExists(rtrim($config['docroot'], '/') . '/includes/pixelpost.php');
        $hidden = $this->hiddenFields($body);

        $body = $this->request('POST', '/admin/install.php?view=install&cat=finalize', $hidden + [
            'submit' => 'Continue',
        ]);
        $this->assertStringNotContainsString('Fatal error', $body);
        $this->assertStringNotContainsString('MySQL Error', $body);
        $this->assertStringNotContainsString('Failed to insert addon', $body);
        $this->assertStringContainsString('2.0.0', $body);

        $pdo = $this->pdo();
        $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        $this->assertContains('pixelpost_config', $tables);
        $this->assertContains('pixelpost_pixelpost', $tables);
        $this->assertContains('pixelpost_comments', $tables);

        $create = $pdo->query('SHOW CREATE TABLE pixelpost_pixelpost')->fetch(PDO::FETCH_ASSOC);
        $this->assertStringContainsString('utf8mb4', $create['Create Table']);

        $admin = $pdo->query('SELECT admin FROM pixelpost_config LIMIT 1')->fetchColumn();
        $this->assertSame('phase2admin', $admin);

        $front = $this->request('GET', '/');
        $this->assertStringNotContainsString('Fatal error', $front);
        $this->assertStringNotContainsString('Parse error', $front);
        $this->assertStringNotContainsString('Connect DB Error', $front);
    }

    public function testHostileBrowseAndCommentInputIsTreatedAsData(): void
    {
        $this->cleanupInstall();
        $this->allowInstallerWrites();
        $this->cookies = [];
        $this->install();

        $pdo = $this->pdo();
        $pdo->exec("INSERT INTO pixelpost_pixelpost (datetime, headline, body, image, category) VALUES ('2000-01-01 00:00:00', 'Safe title', 'Body', 'missing.jpg', '')");
        $imageId = (int) $pdo->lastInsertId();
        $pdo->exec("INSERT INTO pixelpost_categories (name, alt_name) VALUES ('News', 'News')");
        $categoryId = (int) $pdo->lastInsertId();
        $pdo->prepare('INSERT INTO pixelpost_catassoc (cat_id, image_id) VALUES (?, ?)')->execute([$categoryId, $imageId]);

        $browse = $this->request('GET', '/index.php?x=browse&category=' . rawurlencode("1 OR 1=1"));
        $this->assertStringNotContainsString('Fatal error', $browse);
        $this->assertStringNotContainsString('SQLSTATE', $browse);

        $tag = $this->request('GET', '/index.php?x=browse&tag=' . rawurlencode("x' OR '1'='1"));
        $this->assertStringNotContainsString('Fatal error', $tag);
        $this->assertStringNotContainsString('SQLSTATE', $tag);

        $archive = $this->request('GET', '/index.php?x=browse&archivedate=' . rawurlencode("2008-01' OR '1'='1"));
        $this->assertStringNotContainsString('Fatal error', $archive);
        $this->assertStringNotContainsString('SQLSTATE', $archive);

        $combined = $this->request('GET', '/index.php?x=browse&archivedate=' . rawurlencode(date('Y-m')) . '&category=' . $categoryId);
        $this->assertStringNotContainsString('Fatal error', $combined);
        $this->assertStringNotContainsString('SQLSTATE', $combined);
        $this->assertStringNotContainsString('Unknown column', $combined);

        $hostile = "hello'); DROP TABLE pixelpost_comments; --";
        $commentForm = $this->request('GET', '/index.php?popup=comment&showimage=' . $imageId);
        $token = '';
        if (preg_match("/name='token' value='([^']+)'/", $commentForm, $tokenMatch) === 1) {
            $token = html_entity_decode($tokenMatch[1], ENT_QUOTES);
        }
        require_once dirname(__DIR__) . '/Support/CaptchaReader.php';
        $captcha = CaptchaReader::read($this->request('GET', '/index.php?x=captcha'));
        $commentResponse = $this->request('POST', '/index.php?x=save_comment', [
            'parent_id' => (string) $imageId,
            'parent_name' => 'photo',
            'name' => "x' OR '1",
            'email' => 'visitor@example.test',
            'url' => 'http://example.test',
            'message' => $hostile,
            'token' => $token,
            'captcha' => $captcha,
            'withthankyou' => 'no',
        ]);
        $this->assertStringNotContainsString('Fatal error', $commentResponse);
        $this->assertStringNotContainsString('SQLSTATE', $commentResponse);
        $this->assertStringNotContainsString('MySQL error', $commentResponse);

        $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        $this->assertContains('pixelpost_comments', $tables);

        $stmt = $pdo->prepare('SELECT message, name FROM pixelpost_comments WHERE parent_id = ?');
        $stmt->execute([$imageId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $this->assertNotFalse($row);
        $this->assertSame($hostile, html_entity_decode(strip_tags($row['message']), ENT_QUOTES));
        $this->assertSame("x' OR '1", html_entity_decode($row['name'], ENT_QUOTES));
    }

    private function install(): void
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        $this->request('GET', '/admin/install.php?view=install&cat=database');
        $body = $this->request('POST', '/admin/install.php?view=install&cat=database', [
            'db_host' => $config['db_host'],
            'db_name' => $config['db_name'],
            'db_user' => $config['db_user'],
            'db_pass' => $config['db_pass'],
            'tbl_prefix' => 'pixelpost_',
            'db_check' => 'true',
            'submit' => 'Test',
        ]);
        $hidden = $this->hiddenFields($body);
        $body = $this->request('POST', '/admin/install.php?view=install&cat=administrator', $hidden + [
            'admin_language' => 'english',
            'admin_username' => 'phase2admin',
            'admin_password1' => 'phase2pass',
            'admin_password2' => 'phase2pass',
            'admin_email1' => 'phase2@example.test',
            'admin_email2' => 'phase2@example.test',
            'send_email' => '0',
            'admin_check' => 'true',
            'submit' => 'Verify',
        ]);
        $hidden = $this->hiddenFields($body);
        $body = $this->request('POST', '/admin/install.php?view=install&cat=settings', $hidden + [
            'pp_title' => 'Phase 2 PixelPost',
            'pp_sub_title' => 'PDO install',
            'pp_path' => rtrim($config['base_url'], '/') . '/',
            'pp_timezone' => '0',
            'pp_timezone_dst' => '0',
            'settings_check' => 'true',
            'submit' => 'Verify',
        ]);
        $hidden = $this->hiddenFields($body);
        $body = $this->request('POST', '/admin/install.php?view=install&cat=configuration', $hidden + [
            'submit' => 'Continue',
        ]);
        $hidden = $this->hiddenFields($body);
        $this->request('POST', '/admin/install.php?view=install&cat=finalize', $hidden + [
            'submit' => 'Continue',
        ]);
    }

    /**
     * @param array<string,string> $fields
     */
    private function request(string $method, string $path, array $fields = []): string
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        $url = rtrim($config['base_url'], '/') . $path;
        $headers = [];
        $opts = [
            'http' => [
                'method' => $method,
                'ignore_errors' => true,
                'timeout' => 20,
                'header' => '',
            ],
        ];
        if ($this->cookies !== []) {
            $pairs = [];
            foreach ($this->cookies as $name => $value) {
                $pairs[] = $name . '=' . $value;
            }
            $opts['http']['header'] .= 'Cookie: ' . implode('; ', $pairs) . "\r\n";
        }
        if ($method === 'POST') {
            $opts['http']['header'] .= "Content-Type: application/x-www-form-urlencoded\r\n";
            $opts['http']['content'] = http_build_query($fields);
        }
        $body = file_get_contents($url, false, stream_context_create($opts));
        $this->assertNotFalse($body, 'No response for ' . $url);
        foreach ($http_response_header ?? [] as $header) {
            if (stripos($header, 'Set-Cookie:') === 0) {
                $cookie = trim(substr($header, strlen('Set-Cookie:')));
                $pair = explode(';', $cookie)[0];
                $parts = explode('=', $pair, 2);
                if (count($parts) === 2) {
                    $this->cookies[trim($parts[0])] = $parts[1];
                }
            }
        }
        return $body;
    }

    /**
     * @return array<string,string>
     */
    private function hiddenFields(string $html): array
    {
        $fields = [];
        if (preg_match_all('/<input[^>]*type="hidden"[^>]*>/i', $html, $matches) === false) {
            return $fields;
        }
        foreach ($matches[0] as $input) {
            if (preg_match('/name="([^"]+)"/', $input, $name) !== 1) {
                continue;
            }
            $value = '';
            if (preg_match('/value="([^"]*)"/', $input, $val) === 1) {
                $value = html_entity_decode($val[1], ENT_QUOTES);
            }
            $fields[$name[1]] = $value;
        }
        return $fields;
    }

    private function pdo(): PDO
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        return new PDO(
            sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $config['db_host'], $config['db_name']),
            $config['db_user'],
            $config['db_pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }

    private function allowInstallerWrites(): void
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        $includes = rtrim($config['docroot'], '/') . '/includes';
        InstallHarness::allowWebWrite($includes);
    }

    private function cleanupInstall(): void
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        $includes = rtrim($config['docroot'], '/') . '/includes';
        $configPath = $includes . '/pixelpost.php';
        if (is_file($configPath)) {
            unlink($configPath);
        }
        if (is_dir($includes)) {
            InstallHarness::restoreDirectoryMode($includes);
        }
        $workspaceConfig = dirname(__DIR__, 2) . '/includes/pixelpost.php';
        if (is_file($workspaceConfig)) {
            unlink($workspaceConfig);
        }
        try {
            $pdo = $this->pdo();
            $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
            foreach ($tables as $table) {
                $pdo->exec('DROP TABLE IF EXISTS `' . str_replace('`', '', $table) . '`');
            }
        } catch (Throwable $e) {
            // Database may be empty before the first install.
        }
    }
}
