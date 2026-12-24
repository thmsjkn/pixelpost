<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class AuthHelpersTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
        $_POST = [];
        $_COOKIE = [];
        $_SERVER['HTTPS'] = 'off';
        $_SERVER['SERVER_PORT'] = '80';
        pp_session_start();
        $_SESSION = [];
    }

    public function testPasswordHashIsNotMd5AndVerifies(): void
    {
        $hash = pp_password_hash('phase3pass');
        $this->assertNotSame(md5('phase3pass'), $hash);
        $this->assertTrue(pp_password_verify('phase3pass', $hash));
        $this->assertFalse(pp_password_verify('wrong', $hash));
        $this->assertFalse(pp_password_verify('phase3pass', md5('phase3pass')));
    }

    public function testSessionLoginStoresRandomTokenAndRegeneratesId(): void
    {
        $before = session_id();
        pp_login_admin(false);
        $this->assertTrue(pp_is_admin());
        $this->assertNotSame('', $_SESSION['pixelpost_admin']);
        $this->assertNotSame(md5('phase3pass'), $_SESSION['pixelpost_admin']);
        $this->assertNotSame($before, session_id());
        pp_logout_admin();
        $this->assertFalse(pp_is_admin());
    }

    public function testCsrfTokenRoundTrip(): void
    {
        $token = pp_csrf_token();
        $this->assertSame(64, strlen($token));
        $this->assertTrue(pp_csrf_valid($token));
        $this->assertFalse(pp_csrf_valid('deadbeef'));
        $this->assertStringContainsString('name="pp_csrf"', pp_csrf_field());
    }

    public function testCsrfInjectAddsTokenToPostFormsOnly(): void
    {
        $html = '<form method="post" action="index.php"><input type="submit" /></form>'
            . '<form method="get" action="index.php"><input type="submit" /></form>';
        $injected = pp_csrf_inject_forms($html);
        $this->assertSame(1, substr_count($injected, 'name="pp_csrf"'));
        $this->assertMatchesRegularExpression('/method="post"[^>]*><input type="hidden" name="pp_csrf"/', $injected);
    }
}
