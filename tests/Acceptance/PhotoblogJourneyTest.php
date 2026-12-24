<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/Support/HttpClient.php';
require_once dirname(__DIR__) . '/Support/InstallHarness.php';
require_once dirname(__DIR__) . '/Support/JpegFixture.php';
require_once dirname(__DIR__) . '/Support/Chromium.php';
require_once dirname(__DIR__) . '/Support/CaptchaReader.php';

final class PhotoblogJourneyTest extends TestCase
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

    public function testInstallUploadEditFeedsLanguageAndCommentJourney(): void
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        $base = rtrim($config['base_url'], '/');

        $empty = $this->http->request('GET', '/');
        $this->assertStringContainsString('Nothing to show', $empty['body']);
        $emptyDom = Chromium::dumpDom($base . '/');
        $this->assertStringContainsString('Nothing to show', $emptyDom);

        $login = $this->install->login();
        $this->assertContains($login['status'], [302, 303]);

        $jpeg = sys_get_temp_dir() . '/pixelpost-journey.jpg';
        JpegFixture::create($jpeg);
        $form = $this->http->request('GET', '/admin/index.php');
        $upload = $this->http->postMultipart('/admin/index.php?x=save', [
            'pp_csrf' => $this->http->csrfToken($form['body']),
            'headline' => 'Journey photo',
            'body' => 'Journey body',
            'tags' => 'journey',
            'allow_comments' => 'M',
            'autodate' => '0',
            'post_year' => '2000',
            'post_month' => '1',
            'post_day' => '1',
            'post_hour' => '0',
            'post_minute' => '0',
        ], [
            'name' => 'userfile',
            'tmp' => $jpeg,
            'type' => 'image/jpeg',
        ]);
        unlink($jpeg);
        $this->assertStringNotContainsString('Fatal error', $upload['body']);
        $this->assertStringNotContainsString('Uploaded file is not an image!', $upload['body']);

        $pdo = $this->install->pdo();
        $row = $pdo->query('SELECT id, headline, image FROM pixelpost_pixelpost LIMIT 1')->fetch(PDO::FETCH_ASSOC);
        $this->assertNotFalse($row);
        $this->assertSame('Journey photo', $row['headline']);
        $this->assertFileExists(rtrim($config['docroot'], '/') . '/images/' . $row['image']);
        $this->assertSame('journey', $pdo->query('SELECT tag FROM pixelpost_tags WHERE img_id = ' . (int) $row['id'])->fetchColumn());

        $front = $this->http->request('GET', '/');
        $this->assertSame(200, $front['status']);
        $this->assertStringContainsString('Journey photo', $front['body']);
        $this->assertStringNotContainsString('Fatal error', $front['body']);
        $frontDom = Chromium::dumpDom($base . '/');
        $this->assertStringContainsString('Journey photo', $frontDom);

        $browse = $this->http->request('GET', '/index.php?x=browse');
        $this->assertSame(200, $browse['status']);
        $this->assertStringContainsString('Journey photo', $browse['body']);
        $this->assertStringContainsString('thumb_', $browse['body']);
        $this->assertStringNotContainsString('Fatal error', $browse['body']);

        $categoryPage = $this->http->request('GET', '/admin/index.php?view=categories');
        $added = $this->http->request('POST', '/admin/index.php?view=categories&action=add', [
            'pp_csrf' => $this->http->csrfToken($categoryPage['body']),
            'category' => 'Landscapes',
        ]);
        $this->assertStringNotContainsString('Fatal error', $added['body']);
        $categoryId = (int) $pdo->query("SELECT id FROM pixelpost_categories WHERE name = 'Landscapes'")->fetchColumn();
        $this->assertGreaterThan(0, $categoryId);

        $editPage = $this->http->request('GET', '/admin/index.php?view=images&id=' . (int) $row['id']);
        $edited = $this->http->postMultipart('/admin/index.php?view=images&x=update&imageid=' . (int) $row['id'] . '&page=1', [
            'pp_csrf' => $this->http->csrfToken($editPage['body']),
            'headline' => 'Edited journey photo',
            'body' => 'Edited body',
            'tags' => 'edited sky',
            'alt_headline' => '',
            'alt_body' => '',
            'comments_settings' => 'M',
            'autodate' => '0',
            'post_year' => '2000',
            'post_month' => '1',
            'post_day' => '1',
            'post_hour' => '0',
            'post_minute' => '0',
            'oldfilename' => $row['image'],
            'category' => [(string) $categoryId],
        ]);
        $this->assertStringNotContainsString('Fatal error', $edited['body']);
        $this->assertSame('Edited journey photo', $pdo->query('SELECT headline FROM pixelpost_pixelpost WHERE id = ' . (int) $row['id'])->fetchColumn());
        $tags = $pdo->query('SELECT tag FROM pixelpost_tags WHERE img_id = ' . (int) $row['id'] . ' ORDER BY tag')->fetchAll(PDO::FETCH_COLUMN);
        $this->assertSame(['edited', 'sky'], $tags);
        $this->assertSame($categoryId, (int) $pdo->query('SELECT cat_id FROM pixelpost_catassoc WHERE image_id = ' . (int) $row['id'])->fetchColumn());

        $editedFront = $this->http->request('GET', '/');
        $this->assertStringContainsString('Edited journey photo', $editedFront['body']);
        $this->assertStringContainsString('Comments', $editedFront['body']);

        $rss = $this->http->request('GET', '/index.php?x=rss');
        $this->assertStringContainsString('<rss', $rss['body']);
        $this->assertStringContainsString('Edited journey photo', $rss['body']);
        $atom = $this->http->request('GET', '/index.php?x=atom');
        $this->assertStringContainsString('<feed', $atom['body']);
        $this->assertStringContainsString('Edited journey photo', $atom['body']);
        $rssDom = Chromium::dumpDom($base . '/index.php?x=rss');
        $this->assertStringContainsString('Edited journey photo', $rssDom);

        $german = $this->http->request('GET', '/?lang=de');
        $this->assertSame(200, $german['status']);
        $this->assertStringContainsString('Kommentare', $german['body']);
        $this->assertStringContainsString('Blitz: Keine Blitz erkannt', $german['body']);
        $this->assertStringNotContainsString('image_de_template.html', $german['body']);
        $germanDom = Chromium::dumpDom($base . '/?lang=de');
        $this->assertStringContainsString('Kommentare', $germanDom);

        $commentForm = $this->http->request('GET', '/index.php?popup=comment&showimage=' . (int) $row['id']);
        $captcha = CaptchaReader::read($this->http->request('GET', '/index.php?x=captcha')['body']);
        preg_match("/name='token' value='([^']+)'/", $commentForm['body'], $tokenMatch);
        $comment = $this->http->request('POST', '/index.php?x=save_comment', [
            'parent_id' => (string) $row['id'],
            'parent_name' => $row['image'],
            'name' => 'Visitor',
            'email' => 'visitor@example.test',
            'url' => 'http://example.test',
            'message' => 'Journey comment',
            'token' => html_entity_decode($tokenMatch[1], ENT_QUOTES),
            'captcha' => $captcha,
            'withthankyou' => 'no',
        ]);
        $this->assertStringNotContainsString('Fatal error', $comment['body']);
        $commentRow = $pdo->query("SELECT id, publish FROM pixelpost_comments WHERE message LIKE '%Journey comment%'")->fetch(PDO::FETCH_ASSOC);
        $this->assertNotFalse($commentRow);
        $this->assertSame('no', $commentRow['publish']);

        $moderation = $this->http->request('GET', '/admin/index.php?view=comments&show=masked');
        $published = $this->http->request('POST', '/admin/index.php?view=comments&show=masked&action=masspublish', [
            'pp_csrf' => $this->http->csrfToken($moderation['body']),
            'moderate_commnts_boxes' => [(string) $commentRow['id']],
        ]);
        $this->assertStringNotContainsString('Fatal error', $published['body']);
        $this->assertSame('yes', $pdo->query('SELECT publish FROM pixelpost_comments WHERE id = ' . (int) $commentRow['id'])->fetchColumn());
    }
}
