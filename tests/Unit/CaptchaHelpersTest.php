<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class CaptchaHelpersTest extends TestCase
{
    protected function setUp(): void
    {
        pp_session_start();
        $_SESSION = [];
    }

    public function testCaptchaCreateCheckAndReject(): void
    {
        $code = pp_captcha_generate();
        $this->assertSame(PP_CAPTCHA_LENGTH, strlen($code));
        $this->assertMatchesRegularExpression('/^[2-9]+$/', $code);
        $this->assertTrue(pp_captcha_check($code));
        $this->assertFalse(pp_captcha_check($code));

        $code = pp_captcha_generate();
        $this->assertTrue(pp_captcha_check(strtolower($code)));
        $code = pp_captcha_generate();
        $this->assertFalse(pp_captcha_check('00000'));
        $this->assertFalse(pp_captcha_check(''));

        require_once dirname(__DIR__) . '/Support/CaptchaReader.php';
        $code = pp_captcha_generate();
        ob_start();
        $image = pp_captcha_render($code);
        imagepng($image);
        imagedestroy($image);
        $png = (string) ob_get_clean();
        $this->assertSame($code, CaptchaReader::read($png));
    }

    public function testCaptchaIsBoundToTheCurrentSessionValue(): void
    {
        $code = pp_captcha_generate();
        $_SESSION['pp_captcha_hash'] = hash('sha256', '23456');
        $_SESSION['pp_captcha_plain'] = '23456';
        $this->assertFalse(pp_captcha_check($code === '23456' ? '23457' : $code));
    }
}
