<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/Support/HttpClient.php';
require_once dirname(__DIR__) . '/Support/InstallHarness.php';

final class AuthTest extends TestCase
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

    public function testLoginSuccessFailureAndPasswordChange(): void
    {
        $pdo = $this->install->pdo();
        $hash = (string) $pdo->query('SELECT password FROM pixelpost_config LIMIT 1')->fetchColumn();
        $this->assertDoesNotMatchRegularExpression('/^[a-f0-9]{32}$/i', $hash);
        $this->assertTrue(password_verify(InstallHarness::ADMIN_PASS, $hash));

        $failed = $this->install->login('wrong-password');
        $this->assertSame(200, $failed['status']);
        $this->assertStringContainsString('Username or Password incorrect.', $failed['body']);

        $login = $this->install->login();
        $this->assertContains($login['status'], [302, 303]);
        $admin = $this->http->request('GET', '/admin/index.php');
        $this->assertStringContainsString('New Image', $admin['body']);
        $this->assertStringNotContainsString('You need to login', $admin['body']);

        $userPage = $this->http->request('GET', '/admin/index.php?view=options&optionsview=user');
        $this->assertStringContainsString('name="pp_csrf"', $userPage['body']);
        $changed = $this->http->request('POST', '/admin/index.php?view=options&optionsview=user&optaction=updateuser', [
            'pp_csrf' => $this->http->csrfToken($userPage['body']),
            'new_admin_user' => InstallHarness::ADMIN_USER,
            'newadminpass' => 'phase3newpass',
            'newadminpass_re' => 'phase3newpass',
            'new_email' => InstallHarness::adminEmail(),
            'new_admin_lang' => 'english',
            'timezone' => '0',
            'passchanged' => 'no',
        ]);
        $this->assertStringContainsString('Password is changed.', $changed['body']);

        $newHash = $pdo->query('SELECT password FROM pixelpost_config LIMIT 1')->fetchColumn();
        $this->assertTrue(password_verify('phase3newpass', $newHash));
        $this->assertFalse(password_verify(InstallHarness::ADMIN_PASS, $newHash));

        $oldLogin = $this->install->login(InstallHarness::ADMIN_PASS);
        $this->assertStringContainsString('Username or Password incorrect.', $oldLogin['body']);
        $newLogin = $this->install->login('phase3newpass');
        $this->assertContains($newLogin['status'], [302, 303]);
    }

    public function testPasswordRecoveryDeliversResetLinkToLocalUser(): void
    {
        $mailboxOffset = InstallHarness::mailboxSize();
        $page = $this->http->request('GET', '/admin/index.php');
        $recovery = $this->http->request('POST', '/admin/index.php?x=passreminder', [
            'pp_csrf' => $this->http->csrfToken($page['body']),
            'user' => InstallHarness::ADMIN_USER,
            'reminderemail' => InstallHarness::adminEmail(),
        ]);
        $this->assertStringContainsString('password reset link', $recovery['body']);
        $this->assertStringNotContainsString('no email could be sent', $recovery['body']);

        $row = $this->install->pdo()->query('SELECT password, reset_selector, reset_validator, reset_expires FROM pixelpost_config LIMIT 1')->fetch(PDO::FETCH_ASSOC);
        $this->assertNotSame('', $row['reset_selector']);
        $this->assertNotSame('', $row['reset_validator']);
        $this->assertNotEmpty($row['reset_expires']);
        $this->assertTrue(password_verify(InstallHarness::ADMIN_PASS, $row['password']));

        $delivered = InstallHarness::mailboxSince($mailboxOffset);
        $this->assertStringContainsString(InstallHarness::adminEmail(), $delivered);
        $this->assertSame(1, preg_match('/index\\.php\\?x=passreset&s=([a-f0-9]+)&v=([a-f0-9]+)/', $delivered, $matches));
        $selector = $matches[1];
        $validator = $matches[2];

        $form = $this->http->request('GET', '/admin/index.php?x=passreset&s=' . rawurlencode($selector) . '&v=' . rawurlencode($validator));
        $this->assertStringContainsString('Choose a new admin password.', $form['body']);
        $saved = $this->http->request('POST', '/admin/index.php?x=passreset', [
            'pp_csrf' => $this->http->csrfToken($form['body']),
            's' => $selector,
            'v' => $validator,
            'newadminpass' => 'phase3reset',
            'newadminpass_re' => 'phase3reset',
        ]);
        $this->assertStringContainsString('Your password has been changed', $saved['body']);
        $this->assertTrue(password_verify('phase3reset', $this->install->pdo()->query('SELECT password FROM pixelpost_config LIMIT 1')->fetchColumn()));
    }
}
