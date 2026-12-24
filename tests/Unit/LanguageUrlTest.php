<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class LanguageUrlTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once dirname(__DIR__, 2) . '/includes/functions.php';
    }

    public function testLanguageSwitchLinkEscapesQueryString(): void
    {
        $_SERVER['PHP_SELF'] = '/index.php';
        $_SERVER['QUERY_STRING'] = 'showimage=3"><script>alert(1)</script>';

        $html = create_language_url_from_tag('de', 'Deutsch');

        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringNotContainsString('"><script>', $html);
        $this->assertStringContainsString('&quot;&gt;&lt;script&gt;alert(1)&lt;/script&gt;', $html);
        $this->assertStringContainsString('lang=de', $html);
    }
}
