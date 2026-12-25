<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class LegalPagesTest extends TestCase
{
    public function testSimpleTemplateLinksToImprintAndPrivacyPages(): void
    {
        $root = dirname(__DIR__, 2) . '/templates/simple';
        foreach (['image_template.html', 'about_template.sample.html', 'browse_template.html', 'imprint_template.sample.html', 'privacy_template.sample.html'] as $file) {
            $html = (string) file_get_contents($root . '/' . $file);
            $this->assertStringContainsString('index.php?x=imprint', $html, $file);
            $this->assertStringContainsString('index.php?x=privacy', $html, $file);
        }

        $imprint = (string) file_get_contents($root . '/imprint_template.sample.html');
        $this->assertStringContainsString('[Full name or company name]', $imprint);
        $this->assertStringContainsString('[email address]', $imprint);

        $privacy = (string) file_get_contents($root . '/privacy_template.sample.html');
        $this->assertStringContainsString('PHPSESSID', $privacy);
        $this->assertStringContainsString('visitorinfo', $privacy);
        $this->assertStringContainsString('[Full name or company name]', $privacy);

        $comment = (string) file_get_contents($root . '/comment_template.html');
        $this->assertStringContainsString('index.php?x=privacy', $comment);
    }

    public function testMissingSitePagesAreCopiedFromSamplesAndExistingPagesStay(): void
    {
        $dir = sys_get_temp_dir() . '/pixelpost-site-pages-' . bin2hex(random_bytes(4));
        $this->assertTrue(mkdir($dir));

        try {
            file_put_contents($dir . '/about_template.sample.html', 'sample about');
            file_put_contents($dir . '/imprint_template.sample.html', 'sample imprint');
            file_put_contents($dir . '/privacy_template.html', 'edited privacy');
            file_put_contents($dir . '/privacy_template.sample.html', 'sample privacy');

            pp_ensure_site_pages($dir);

            $this->assertSame('sample about', (string) file_get_contents($dir . '/about_template.html'));
            $this->assertSame('sample imprint', (string) file_get_contents($dir . '/imprint_template.html'));
            $this->assertSame('edited privacy', (string) file_get_contents($dir . '/privacy_template.html'));

            file_put_contents($dir . '/about_template.sample.html', 'changed sample');
            pp_ensure_site_pages($dir);
            $this->assertSame('sample about', (string) file_get_contents($dir . '/about_template.html'));
        } finally {
            foreach (glob($dir . '/*') ?: array() as $file) {
                unlink($file);
            }
            rmdir($dir);
        }
    }
}
