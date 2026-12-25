<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class BanlistUpdateTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once dirname(__DIR__, 2) . '/includes/functions.php';
        require dirname(__DIR__, 2) . '/language/admin-lang-english.php';
        foreach (get_defined_vars() as $name => $value) {
            if (str_starts_with($name, 'admin_lang_spam_')) {
                $GLOBALS[$name] = $value;
            }
        }
    }

    protected function tearDown(): void
    {
        unset(
            $_POST['banlistupdate'],
            $_POST['moderation_list'],
            $_POST['blacklist'],
            $_POST['ref_ban_list'],
            $_POST['acceptable_num_links']
        );
        $GLOBALS['pp_db_error'] = '';
    }

    public function testUpdateBanlistReportsLanguageStringsWhenDatabaseWriteFails(): void
    {
        $GLOBALS['pp_pdo'] = null;
        $GLOBALS['pixelpost_db_prefix'] = 'pixelpost_';
        $_POST['banlistupdate'] = '1';
        $_POST['moderation_list'] = "one\r\ntwo";
        $_POST['blacklist'] = 'blocked';
        $_POST['ref_ban_list'] = 'spam.example';
        $_POST['acceptable_num_links'] = '2';

        $result = update_banlist();

        $this->assertStringContainsString($GLOBALS['admin_lang_spam_err_2'], $result);
        $this->assertStringContainsString($GLOBALS['admin_lang_spam_err_3'], $result);
        $this->assertStringContainsString($GLOBALS['admin_lang_spam_err_4'], $result);
        $this->assertStringContainsString($GLOBALS['admin_lang_spam_err_5'], $result);
        $this->assertStringContainsString('No database connection', $result);
    }

    public function testCleanReflistStripsSchemeWithoutAReferenceNotice(): void
    {
        $notices = array();
        set_error_handler(static function ($severity, $message) use (&$notices) {
            $notices[] = $message;
            return true;
        });

        try {
            $this->assertSame('spam.example', clean_reflist('http://spam.example'));
            $this->assertSame('spam.example/path', clean_reflist('https://spam.example/path'));
            $this->assertSame('192.0.2.10', clean_reflist('192.0.2.10'));
        } finally {
            restore_error_handler();
        }

        $this->assertSame(array(), $notices);
    }

    public function testAdminRedirectPagesDeclareLanguage(): void
    {
        $root = dirname(__DIR__, 2);
        $this->assertStringContainsString('<html lang="en">', (string) file_get_contents($root . '/admin/index.html'));
        $this->assertStringContainsString('<html lang="en">', (string) file_get_contents($root . '/admin/install/index.html'));
        $admin = (string) file_get_contents($root . '/admin/index.php');
        $this->assertStringContainsString('lang="<?php echo pp_h($admin_html_lang); ?>"', $admin);
        $this->assertStringContainsString('xml:lang="<?php echo pp_h($admin_html_lang); ?>"', $admin);
        $this->assertStringContainsString('for="admin-user"', $admin);
        $this->assertStringContainsString('id="admin-user"', $admin);
        $this->assertStringContainsString('for="admin-password"', $admin);
        $this->assertStringContainsString('id="admin-password"', $admin);
        $this->assertStringContainsString('for="admin-remember"', $admin);
        $this->assertStringContainsString('id="admin-remember"', $admin);
        $this->assertStringContainsString('for="recover-user"', $admin);
        $this->assertStringContainsString('id="recover-user"', $admin);
        $this->assertStringContainsString('for="recover-email"', $admin);
        $this->assertStringContainsString('id="recover-email"', $admin);
    }
}
