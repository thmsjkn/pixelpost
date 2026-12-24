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
        $_POST['headline'] = '<b>Title</b>';
        $this->assertSame('<b>Title</b>', pp_post_text('headline'));
        $this->assertSame('&lt;b&gt;Title&lt;/b&gt;', pp_h(pp_post_text('headline')));
        unset($_POST['headline'], $_SERVER['QUERY_STRING']);
    }
}
