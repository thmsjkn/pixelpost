<?php
declare(strict_types=1);

final class InstallHarness
{
    public const ADMIN_USER = 'phase3admin';
    public const ADMIN_PASS = 'phase3pass';

    public static function adminEmail(): string
    {
        return (string) $GLOBALS['pixelpostTestConfig']['mail_to'];
    }

    public static function mailboxPath(): string
    {
        return (string) $GLOBALS['pixelpostTestConfig']['mailbox'];
    }

    public static function mailboxSize(): int
    {
        $path = self::mailboxPath();
        return is_file($path) ? (int) filesize($path) : 0;
    }

    public static function mailboxSince(int $offset): string
    {
        $path = self::mailboxPath();
        if (!is_readable($path)) {
            return '';
        }
        $contents = (string) file_get_contents($path);
        return substr($contents, $offset);
    }

    public function __construct(private HttpClient $http)
    {
    }

    public function install(): void
    {
        $this->cleanup();
        $this->allowInstallerWrites();
        $this->allowUploadWrites();
        $config = $GLOBALS['pixelpostTestConfig'];

        $this->http->request('GET', '/admin/install.php?view=install&cat=database');
        $response = $this->http->request('POST', '/admin/install.php?view=install&cat=database', [
            'db_host' => $config['db_host'],
            'db_name' => $config['db_name'],
            'db_user' => $config['db_user'],
            'db_pass' => $config['db_pass'],
            'tbl_prefix' => 'pixelpost_',
            'db_check' => 'true',
            'submit' => 'Test',
        ]);
        $hidden = $this->hiddenFields($response['body']);
        $response = $this->http->request('POST', '/admin/install.php?view=install&cat=administrator', $hidden + [
            'admin_language' => 'english',
            'admin_username' => self::ADMIN_USER,
            'admin_password1' => self::ADMIN_PASS,
            'admin_password2' => self::ADMIN_PASS,
            'admin_email1' => self::adminEmail(),
            'admin_email2' => self::adminEmail(),
            'send_email' => '0',
            'admin_check' => 'true',
            'submit' => 'Verify',
        ]);
        $hidden = $this->hiddenFields($response['body']);
        $response = $this->http->request('POST', '/admin/install.php?view=install&cat=settings', $hidden + [
            'pp_title' => 'Phase 3 PixelPost',
            'pp_sub_title' => 'Auth install',
            'pp_path' => rtrim($config['base_url'], '/') . '/',
            'pp_timezone' => '0',
            'pp_timezone_dst' => '0',
            'settings_check' => 'true',
            'submit' => 'Verify',
        ]);
        $hidden = $this->hiddenFields($response['body']);
        $response = $this->http->request('POST', '/admin/install.php?view=install&cat=configuration', $hidden + [
            'submit' => 'Continue',
        ]);
        $hidden = $this->hiddenFields($response['body']);
        $this->http->request('POST', '/admin/install.php?view=install&cat=finalize', $hidden + [
            'submit' => 'Continue',
        ]);
    }

    public function login(string $password = self::ADMIN_PASS, bool $remember = false): array
    {
        $page = $this->http->request('GET', '/admin/index.php');
        $fields = [
            'user' => self::ADMIN_USER,
            'password' => $password,
            'pp_csrf' => $this->http->csrfToken($page['body']),
        ];
        if ($remember) {
            $fields['remember'] = 'on';
        }
        return $this->http->request('POST', '/admin/index.php?x=login', $fields);
    }

    public function pdo(): PDO
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        return new PDO(
            sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $config['db_host'], $config['db_name']),
            $config['db_user'],
            $config['db_pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }

    public function cleanup(): void
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        $includes = rtrim($config['docroot'], '/') . '/includes';
        $configPath = $includes . '/pixelpost.php';
        if (is_file($configPath)) {
            unlink($configPath);
        }
        if (is_dir($includes)) {
            self::restoreDirectoryMode($includes);
        }
        $this->cleanupUploads();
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

    /**
     * @SuppressWarnings("php:S2612") Tests keep 0775 and grant Apache write access with an ACL.
     */
    public static function allowWebWrite(string $path): void
    {
        if (!is_dir($path)) {
            throw new RuntimeException($path . ' is missing');
        }
        if (!chmod($path, 0775)) {
            throw new RuntimeException($path . ' must stay owner-writable during tests');
        }
        if (!self::setApacheAcl($path, true)) {
            throw new RuntimeException($path . ' needs an Apache write ACL during tests');
        }
    }

    /**
     * @SuppressWarnings("php:S2612") Restores 0775 after the Apache write ACL is removed.
     */
    public static function restoreDirectoryMode(string $path): void
    {
        if (!is_dir($path)) {
            return;
        }
        self::setApacheAcl($path, false);
        chmod($path, 0775);
    }

    private static function setApacheAcl(string $path, bool $enable): bool
    {
        $setfacl = trim((string) shell_exec('command -v setfacl'));
        if ($setfacl === '') {
            return false;
        }
        $args = $enable
            ? [$setfacl, '-m', 'u:www-data:rwx', $path]
            : [$setfacl, '-x', 'u:www-data', $path];
        $command = implode(' ', array_map('escapeshellarg', $args));
        exec($command, $output, $code);
        if (!$enable) {
            return true;
        }
        return $code === 0;
    }

    private function allowInstallerWrites(): void
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        self::allowWebWrite(rtrim($config['docroot'], '/') . '/includes');
    }

    private function allowUploadWrites(): void
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        foreach (['images', 'thumbnails'] as $directory) {
            self::allowWebWrite(rtrim($config['docroot'], '/') . '/' . $directory);
        }
    }

    private function cleanupUploads(): void
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        foreach (['images', 'thumbnails'] as $directory) {
            $path = rtrim($config['docroot'], '/') . '/' . $directory;
            if (!is_dir($path)) {
                continue;
            }
            foreach (glob($path . '/*') ?: [] as $file) {
                if (basename($file) !== 'index.html' && is_file($file)) {
                    unlink($file);
                }
            }
            self::restoreDirectoryMode($path);
        }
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
}
