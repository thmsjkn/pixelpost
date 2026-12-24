<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class LegalPagesTest extends TestCase
{
    public function testSimpleTemplateLinksToImprintAndPrivacyPages(): void
    {
        $root = dirname(__DIR__, 2) . '/templates/simple';
        foreach (['image_template.html', 'about_template.html', 'browse_template.html', 'imprint_template.html', 'privacy_template.html'] as $file) {
            $html = (string) file_get_contents($root . '/' . $file);
            $this->assertStringContainsString('index.php?x=imprint', $html, $file);
            $this->assertStringContainsString('index.php?x=privacy', $html, $file);
        }

        $imprint = (string) file_get_contents($root . '/imprint_template.html');
        $this->assertStringContainsString('[Full name or company name]', $imprint);
        $this->assertStringContainsString('[email address]', $imprint);

        $privacy = (string) file_get_contents($root . '/privacy_template.html');
        $this->assertStringContainsString('PHPSESSID', $privacy);
        $this->assertStringContainsString('visitorinfo', $privacy);
        $this->assertStringContainsString('[Full name or company name]', $privacy);

        $comment = (string) file_get_contents($root . '/comment_template.html');
        $this->assertStringContainsString('index.php?x=privacy', $comment);
    }
}
