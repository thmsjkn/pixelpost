<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/Support/JpegFixture.php';

final class PhotoblogHelpersTest extends TestCase
{
    public function testHtmlEscapingAndImageValidation(): void
    {
        $this->assertSame('&lt;b&gt;x&lt;/b&gt;', pp_h('<b>x</b>'));

        $jpeg = sys_get_temp_dir() . '/pixelpost-unit.jpg';
        JpegFixture::create($jpeg);
        $this->assertTrue(pp_validate_uploaded_image($jpeg, 'Photo.JPG'));
        $this->assertFalse(pp_validate_uploaded_image($jpeg, 'Photo.php'));
        unlink($jpeg);

        $this->assertSame('images/thumb_safe.jpg', pp_image_storage_path('images', 'safe.jpg', 'thumb_'));
        $this->assertSame('', pp_image_storage_path('images', '../secret.php', 'thumb_'));
    }

    public function testExifJsonRoundTripAndExposureReduction(): void
    {
        require_once dirname(__DIR__, 2) . '/includes/functions_exif.php';

        $decoded = unserialize_exif('{"ModelIFD0":"DemoCam"}');
        $this->assertSame('DemoCam', $decoded['ModelIFD0']);
        $this->assertSame([], unserialize_exif(''));

        $this->assertSame('1/125', reduceExif('1/125'));
        $this->assertSame('N/A', reduceExif('N/A'));
        $this->assertSame(2.0, reduceExif('2'));
    }

    public function testResetTokenValidation(): void
    {
        $cfg = [
            'reset_selector' => 'abc',
            'reset_validator' => hash('sha256', 'secret'),
            'reset_expires' => date('Y-m-d H:i:s', time() + 60),
        ];
        $this->assertTrue(pp_reset_token_valid('abc', 'secret', $cfg));
        $this->assertFalse(pp_reset_token_valid('abc', 'wrong', $cfg));
        $this->assertFalse(pp_reset_token_valid('nope', 'secret', $cfg));
        $cfg['reset_expires'] = date('Y-m-d H:i:s', time() - 60);
        $this->assertFalse(pp_reset_token_valid('abc', 'secret', $cfg));
    }

    public function testCaptchaFormContainsRefreshControl(): void
    {
        pp_session_start();
        $_SESSION = [];
        $html = pp_captcha_form_html();
        $this->assertStringContainsString('name="captcha"', $html);
        $this->assertStringContainsString('index.php?x=captcha', $html);
        $this->assertStringContainsString('Refresh', $html);
    }
}
