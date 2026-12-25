<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/Support/HttpClient.php';
require_once dirname(__DIR__) . '/Support/InstallHarness.php';
require_once dirname(__DIR__) . '/Support/CaptchaReader.php';

final class Phase5CommentAddonTest extends TestCase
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

    public function testCommentWithoutCaptchaFailsAndValidCaptchaCanBeModerated(): void
    {
        $pdo = $this->install->pdo();
        $pdo->exec("INSERT INTO pixelpost_pixelpost (datetime, headline, body, image, category, comments) VALUES ('2000-01-01 00:00:00', 'Phase 5 photo', 'Body', 'phase5.jpg', '', 'M')");
        $imageId = (int) $pdo->lastInsertId();

        $form = $this->http->request('GET', '/index.php?popup=comment&showimage=' . $imageId);
        $this->assertStringContainsString('name="captcha"', $form['body']);
        $this->assertStringContainsString("name='token'", $form['body']);
        $this->assertStringNotContainsString('Akismet', $form['body']);
        $this->assertStringNotContainsString('Defensio', $form['body']);

        $token = $this->commentToken($form['body']);
        $rejected = $this->http->request('POST', '/index.php?x=save_comment', [
            'parent_id' => (string) $imageId,
            'parent_name' => 'phase5.jpg',
            'name' => 'Visitor',
            'email' => 'visitor@example.test',
            'url' => 'http://example.test',
            'message' => 'Comment without captcha',
            'token' => $token,
            'withthankyou' => 'no',
        ]);
        $this->assertStringContainsString('captcha', strtolower($rejected['body']));
        $this->assertSame(0, (int) $pdo->query('SELECT COUNT(*) FROM pixelpost_comments')->fetchColumn());

        $form = $this->http->request('GET', '/index.php?popup=comment&showimage=' . $imageId);
        $captchaImage = $this->http->request('GET', '/index.php?x=captcha');
        $this->assertSame(200, $captchaImage['status']);
        $code = CaptchaReader::read($captchaImage['body']);
        $accepted = $this->http->request('POST', '/index.php?x=save_comment', [
            'parent_id' => (string) $imageId,
            'parent_name' => 'phase5.jpg',
            'name' => 'Visitor',
            'email' => 'visitor@example.test',
            'url' => 'http://example.test',
            'message' => 'Comment with captcha',
            'token' => $this->commentToken($form['body']),
            'captcha' => $code,
            'withthankyou' => 'no',
        ]);
        $this->assertStringNotContainsString('Fatal error', $accepted['body']);
        $row = $pdo->query('SELECT id, message, publish FROM pixelpost_comments LIMIT 1')->fetch(PDO::FETCH_ASSOC);
        $this->assertNotFalse($row);
        $this->assertSame('no', $row['publish']);
        $this->assertStringContainsString('Comment with captcha', $row['message']);

        $this->install->login();
        $moderation = $this->http->request('GET', '/admin/index.php?view=comments&show=masked');
        $this->assertStringContainsString('Comment with captcha', $moderation['body']);
        $published = $this->http->request('POST', '/admin/index.php?view=comments&show=masked&action=masspublish', [
            'pp_csrf' => $this->http->csrfToken($moderation['body']),
            'moderate_commnts_boxes' => [(string) $row['id']],
        ]);
        $this->assertStringNotContainsString('Fatal error', $published['body']);
        $this->assertSame('yes', $pdo->query('SELECT publish FROM pixelpost_comments WHERE id = ' . (int) $row['id'])->fetchColumn());
    }

    public function testRemainingAddonPagesOpenWhileLoggedIn(): void
    {
        $pdo = $this->install->pdo();
        $pdo->exec("INSERT INTO pixelpost_pixelpost (datetime, headline, body, image, category) VALUES ('2000-01-01 00:00:00', 'Addon photo', 'Body', 'addon.jpg', '')");
        $imageId = (int) $pdo->lastInsertId();

        $addons = $pdo->query('SELECT addon_name, status FROM pixelpost_addons')->fetchAll(PDO::FETCH_KEY_PAIR);
        $this->assertArrayNotHasKey('_akismet/admin_akismet_comment', $addons);
        $this->assertArrayNotHasKey('_defensio/admin_defensio', $addons);
        $this->assertSame('off', $addons['admin_ping']);
        foreach (['admin_12CropImage', 'admin_update_exif', 'advanced_stat', 'calendar', 'copy_folder', 'current_datetime', 'paged_archive'] as $name) {
            $this->assertSame('on', $addons[$name], $name . ' should be enabled after install');
        }

        $this->install->login();
        $addonPage = $this->http->request('GET', '/admin/index.php?view=addons');
        $this->http->request('POST', '/admin/index.php?view=addons', [
            'pp_csrf' => $this->http->csrfToken($addonPage['body']),
            'turnon' => 'admin_ping',
        ]);
        $pages = [
            '/admin/index.php?view=addons',
            '/admin/index.php?view=images&id=' . $imageId,
            '/admin/index.php?view=images&imagesview=12cropimage&id=' . $imageId,
            '/?x=browse',
            '/',
        ];
        foreach ($pages as $path) {
            $page = $this->http->request('GET', $path);
            $this->assertStringNotContainsString('Fatal error', $page['body'], $path);
            $this->assertStringNotContainsString('Parse error', $page['body'], $path);
            $this->assertStringNotContainsString('Uncaught', $page['body'], $path);
        }

        $addonPage = $this->http->request('GET', '/admin/index.php?view=addons');
        foreach (['Admin Sample 12CropImage addon', 'Update EXIF', 'Advanced stats', 'Pixelpost Calendar', 'Pixelpost Copy Folder Contents', 'Pixelpost Current DateTime', 'Page-By-Page-Archive', 'Ping service'] as $label) {
            $this->assertStringContainsString($label, $addonPage['body']);
        }
        $this->assertStringNotContainsString('Akismet', $addonPage['body']);
        $this->assertStringNotContainsString('Defensio', $addonPage['body']);
    }

    private function commentToken(string $html): string
    {
        if (preg_match("/name='token' value='([^']+)'/", $html, $matches) !== 1) {
            throw new RuntimeException('Comment token was not found in the response.');
        }
        return html_entity_decode($matches[1], ENT_QUOTES);
    }
}
