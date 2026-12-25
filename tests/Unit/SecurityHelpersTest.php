<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SecurityHelpersTest extends TestCase
{
    public function testTemplateCompilerReadsTextAndNeutralizesPhp(): void
    {
        $template = dirname(__DIR__, 2) . '/templates/simple/image_template.html';
        $compiled = compile($template);
        $this->assertIsString($compiled);
        $this->assertStringContainsString('<SITE_TITLE>', $compiled);
        $this->assertStringNotContainsString('<?php', $compiled);

        $neutralized = pp_neutralize_template_php('Hello <?php echo "owned"; ?> <?= "x" ?> <script language="php">echo 1;</script>');
        $this->assertStringNotContainsString('<?php', $neutralized);
        $this->assertStringNotContainsString('<?=', $neutralized);
        $this->assertStringNotContainsString('language="php"', $neutralized);
        $this->assertFalse(compile(dirname(__DIR__, 2) . '/includes/functions.php'));
    }

    public function testUploadNameSanitizerAndImageAllowList(): void
    {
        $this->assertSame('my_photo.jpg', pp_sanitize_upload_name('../My Photo.JPG'));
        $this->assertSame('photo.jpg.php', pp_sanitize_upload_name('photo.jpg.php'));
        $this->assertTrue(pp_allowed_image_extension('photo.jpeg'));
        $this->assertFalse(pp_allowed_image_extension('photo.jpg.php'));
        $this->assertFalse(pp_allowed_image_extension('photo.php'));
        $this->assertSame('safe.jpg', pp_safe_image_basename('safe.jpg'));
        $this->assertSame('secret.jpg', pp_safe_image_basename('../secret.jpg'));
        $this->assertSame('', pp_safe_image_basename('../secret.php'));
    }

    public function testLanguageAndImportPathAllowLists(): void
    {
        $this->assertTrue(pp_language_name_ok('english'));
        $this->assertTrue(pp_language_name_ok('lang2'));
        $this->assertFalse(pp_language_name_ok('../english'));
        $this->assertFalse(pp_language_name_ok('english.php'));
        $this->assertTrue(pp_template_name_ok('simple'));
        $this->assertFalse(pp_template_name_ok('../simple'));
        $this->assertTrue(pp_date_format_ok('Y-m-d H:i:s'));
        $this->assertFalse(pp_date_format_ok('Y-m-d; system("id")'));

        $import = dirname(__DIR__, 2) . '/import';
        $this->assertNotFalse(pp_resolve_import_directory('import'));
        $this->assertFalse(pp_resolve_import_directory('../includes'));
        $this->assertFalse(pp_resolve_import_directory($import . '/../includes'));
        $this->assertTrue(pp_path_is_inside($import, $import));
        $this->assertFalse(pp_path_is_inside(dirname(__DIR__, 2) . '/includes', $import));
    }

    public function testAdminUrlRebuildEscapesQueryAndAddonNames(): void
    {
        $_SERVER['QUERY_STRING'] = 'view=comments&show=<script>alert(1)</script>&page=2';
        $href = pp_admin_href(array('action' => 'delete', 'delid' => 7));
        $this->assertStringStartsWith('index.php?', $href);
        $this->assertStringNotContainsString('<script>', $href);
        $this->assertStringNotContainsString('alert(1)', $href);
        $this->assertStringContainsString('action=delete', $href);
        $this->assertStringContainsString('delid=7', $href);
        $this->assertStringContainsString('view=comments', $href);

        $this->assertTrue(pp_addon_filename_ok('admin_ping'));
        $this->assertFalse(pp_addon_filename_ok('../admin_ping'));
        $this->assertFalse(pp_addon_filename_ok('admin_ping.php'));
        $this->assertFalse(pp_addon_filename_ok('"><script>'));
        $this->assertSame('', pp_post_text('missing'));
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $this->assertFalse(pp_is_post());
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $this->assertTrue(pp_is_post());
        unset($_SERVER['REQUEST_METHOD']);
        $_POST['headline'] = '<b>Title</b>';
        $this->assertSame('<b>Title</b>', pp_post_text('headline'));
        $this->assertSame('&lt;b&gt;Title&lt;/b&gt;', pp_h(pp_post_text('headline')));
        unset($_POST['headline'], $_SERVER['QUERY_STRING']);
    }

    public function testSiteAndCommentUrlsKeepHttps(): void
    {
        $https = !empty($_SERVER['HTTPS']) ? $_SERVER['HTTPS'] : null;
        $port = isset($_SERVER['SERVER_PORT']) ? $_SERVER['SERVER_PORT'] : null;
        $forwarded = isset($_SERVER['HTTP_X_FORWARDED_PROTO']) ? $_SERVER['HTTP_X_FORWARDED_PROTO'] : null;
        unset($_SERVER['HTTPS'], $_SERVER['HTTP_X_FORWARDED_PROTO']);
        $_SERVER['SERVER_PORT'] = 80;

        $this->assertSame('https://example.test/', pp_normalize_site_url('https://example.test'));
        $this->assertSame('https://example.test/', pp_normalize_site_url('HTTPS://example.test/'));
        $this->assertSame('http://example.test/', pp_normalize_site_url('http://example.test'));
        $this->assertSame('http://example.test/', pp_normalize_site_url('example.test'));

        $_SERVER['HTTPS'] = 'on';
        $this->assertSame('https://example.test/', pp_normalize_site_url('example.test'));

        $this->assertSame('https://visitor.test', pp_comment_homepage_url('visitor.test'));
        $this->assertSame('https://visitor.test', pp_comment_homepage_url('https://visitor.test'));
        $this->assertSame('http://visitor.test', pp_comment_homepage_url('http://visitor.test'));
        $this->assertSame('', pp_comment_homepage_url(''));

        ob_start();
        pp_send_template('<p>Safe page</p>');
        pp_send_template('');
        pp_send_template(null);
        $this->assertSame('<p>Safe page</p>', ob_get_clean());
        $this->assertSame('de', pp_admin_html_lang('german'));
        $this->assertSame('en', pp_admin_html_lang('english'));
        $this->assertSame('zh', pp_admin_html_lang('simplified_chinese'));
        $this->assertSame('en', pp_admin_html_lang('unknown'));

        $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : null;
        $_SERVER['HTTP_HOST'] = 'localhost';
        $this->assertTrue(pp_http_allowed());
        $_SERVER['HTTP_HOST'] = 'localhost:8080';
        $this->assertTrue(pp_http_allowed());
        $_SERVER['HTTP_HOST'] = '127.0.0.1';
        $this->assertFalse(pp_http_allowed());
        $_SERVER['HTTP_HOST'] = '[::1]';
        $this->assertFalse(pp_http_allowed());
        $this->assertSame('::1', pp_request_hostname());
        $_SERVER['HTTP_HOST'] = 'photos.example';
        $this->assertFalse(pp_http_allowed());
        if ($host === null) {
            unset($_SERVER['HTTP_HOST']);
        } else {
            $_SERVER['HTTP_HOST'] = $host;
        }

        if ($https === null) {
            unset($_SERVER['HTTPS']);
        } else {
            $_SERVER['HTTPS'] = $https;
        }
        if ($port === null) {
            unset($_SERVER['SERVER_PORT']);
        } else {
            $_SERVER['SERVER_PORT'] = $port;
        }
        if ($forwarded === null) {
            unset($_SERVER['HTTP_X_FORWARDED_PROTO']);
        } else {
            $_SERVER['HTTP_X_FORWARDED_PROTO'] = $forwarded;
        }
    }
}
