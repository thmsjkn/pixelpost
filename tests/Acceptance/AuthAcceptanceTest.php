<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/Support/HttpClient.php';
require_once dirname(__DIR__) . '/Support/InstallHarness.php';

final class AuthAcceptanceTest extends TestCase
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

    public function testRememberMeLogoutCsrfRejectionAndInstallerLock(): void
    {
        $login = $this->install->login(InstallHarness::ADMIN_PASS, true);
        $this->assertContains($login['status'], [302, 303]);
        $remember = $this->http->setCookieHeader($login['headers'], 'pp_remember');
        $this->assertNotNull($remember);
        $this->assertStringContainsString('HttpOnly', $remember);
        $this->assertStringContainsString('SameSite=Lax', $remember);
        $this->assertNotNull($this->http->cookie('pp_remember'));

        $this->http->dropCookie('PHPSESSID');
        $remembered = $this->http->request('GET', '/admin/index.php');
        $this->assertStringContainsString('New Image', $remembered['body']);
        $this->assertStringNotContainsString('You need to login', $remembered['body']);

        $stillLoggedIn = $this->http->request('GET', '/admin/index.php?x=logout');
        $this->assertStringContainsString('New Image', $stillLoggedIn['body']);
        $this->assertStringNotContainsString('You need to login', $stillLoggedIn['body']);

        $logoutPage = $this->http->request('GET', '/admin/index.php');
        $this->http->request('POST', '/admin/index.php', [
            'x' => 'logout',
            'pp_csrf' => $this->http->csrfToken($logoutPage['body']),
        ]);
        $afterLogout = $this->http->request('GET', '/admin/index.php');
        $this->assertStringContainsString('You need to login', $afterLogout['body']);

        $this->install->login();
        $userPage = $this->http->request('GET', '/admin/index.php?view=options&optionsview=user');
        $forged = $this->http->request('POST', '/admin/index.php?view=options&optionsview=user&optaction=updateuser', [
            'new_admin_user' => 'forgedadmin',
            'newadminpass' => 'forgedpass',
            'newadminpass_re' => 'forgedpass',
            'new_email' => InstallHarness::adminEmail(),
            'new_admin_lang' => 'english',
            'timezone' => '0',
        ]);
        $this->assertSame(403, $forged['status']);
        $this->assertStringContainsString('Invalid CSRF token.', $forged['body']);
        $adminName = $this->install->pdo()->query('SELECT admin FROM pixelpost_config LIMIT 1')->fetchColumn();
        $this->assertSame(InstallHarness::ADMIN_USER, $adminName);

        $locked = $this->http->request('GET', '/admin/install.php');
        $this->assertSame(403, $locked['status']);
        $this->assertStringContainsString('installer is locked', $locked['body']);
        $this->assertStringNotContainsString('Pixelpost Installation', $locked['body']);

        $unauthenticated = new HttpClient();
        $denied = $unauthenticated->request('POST', '/admin/index.php?view=options&optionsview=user&optaction=updateuser', [
            'new_admin_user' => 'nobody',
            'newadminpass' => 'nopass1',
            'newadminpass_re' => 'nopass1',
        ]);
        $this->assertStringContainsString('You need to login', $denied['body']);
        $this->assertSame(InstallHarness::ADMIN_USER, $this->install->pdo()->query('SELECT admin FROM pixelpost_config LIMIT 1')->fetchColumn());
        $this->assertStringContainsString('name="pp_csrf"', $userPage['body']);
    }
}
