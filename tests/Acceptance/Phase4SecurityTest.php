<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/Support/HttpClient.php';
require_once dirname(__DIR__) . '/Support/InstallHarness.php';

final class Phase4SecurityTest extends TestCase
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
        $config = $GLOBALS['pixelpostTestConfig'];
        $template = rtrim($config['docroot'], '/') . '/templates/simple/image_template.html';
        $source = dirname(__DIR__, 2) . '/templates/simple/image_template.html';
        if (is_file($source)) {
            copy($source, $template);
        }
        $this->install->cleanup();
    }

    public function testTemplatePhpDoesNotExecuteAndVisitorPagesHidePaths(): void
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        $template = rtrim($config['docroot'], '/') . '/templates/simple/image_template.html';
        $original = (string) file_get_contents($template);
        file_put_contents($template, $original . "\n<?php echo 'PHASE4_PHP_EXECUTED'; ?>\n");

        $page = $this->http->request('GET', '/');
        $this->assertStringNotContainsString('PHASE4_PHP_EXECUTED', $page['body']);
        $this->assertStringNotContainsString('/var/www/', $page['body']);
        $this->assertStringNotContainsString('/home/tom/', $page['body']);
        $this->assertStringNotContainsString('SQLSTATE', $page['body']);

        $includes = $this->http->request('GET', '/includes/functions.php');
        $this->assertContains($includes['status'], [403, 404]);
        $language = $this->http->request('GET', '/language/lang-english.php');
        $this->assertContains($language['status'], [403, 404]);
    }

    public function testNonImageUploadIsRejected(): void
    {
        $this->install->login();
        $form = $this->http->request('GET', '/admin/index.php');
        $payload = sys_get_temp_dir() . '/pixelpost-bad-upload.php';
        file_put_contents($payload, "<?php echo 'PHASE4_UPLOAD_EXECUTED';");
        $upload = $this->http->postMultipart('/admin/index.php?x=save', [
            'pp_csrf' => $this->http->csrfToken($form['body']),
            'headline' => 'Bad upload',
            'body' => 'Should fail',
            'allow_comments' => 'T',
            'autodate' => '2',
            'post_year' => date('Y'),
            'post_month' => date('n'),
            'post_day' => date('j'),
            'post_hour' => date('G'),
            'post_minute' => date('i'),
            'tags' => '',
        ], [
            'name' => 'userfile',
            'tmp' => $payload,
            'type' => 'application/x-php',
        ]);
        unlink($payload);

        $this->assertStringContainsString('Uploaded file is not an image!', $upload['body']);
        $this->assertStringNotContainsString('PHASE4_UPLOAD_EXECUTED', $upload['body']);
        $count = (int) $this->install->pdo()->query('SELECT COUNT(*) FROM pixelpost_pixelpost')->fetchColumn();
        $this->assertSame(0, $count);
    }
}
