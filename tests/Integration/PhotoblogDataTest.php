<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/Support/HttpClient.php';
require_once dirname(__DIR__) . '/Support/InstallHarness.php';
require_once dirname(__DIR__) . '/Support/CaptchaReader.php';

final class PhotoblogDataTest extends TestCase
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

    public function testImageCommentModerationBanListAndFeedQueries(): void
    {
        $pdo = $this->install->pdo();
        $pdo->exec("INSERT INTO pixelpost_pixelpost (datetime, headline, body, image, category, comments) VALUES ('2000-01-01 00:00:00', 'Feed photo', 'Body', 'feed.jpg', '', 'M')");
        $imageId = (int) $pdo->lastInsertId();
        $this->assertGreaterThan(0, $imageId);

        $feedRows = $pdo->query("SELECT id, headline FROM pixelpost_pixelpost WHERE datetime <= '2099-01-01 00:00:00' ORDER BY datetime DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
        $this->assertSame('Feed photo', $feedRows[0]['headline']);

        $pdo->exec("INSERT INTO pixelpost_comments (parent_id, datetime, ip, message, name, url, email, publish) VALUES ({$imageId}, '2000-01-01 00:00:00', '127.0.0.1', 'Needs moderation', 'Visitor', '', 'visitor@example.test', 'no')");
        $commentId = (int) $pdo->lastInsertId();
        $this->assertSame('no', $pdo->query('SELECT publish FROM pixelpost_comments WHERE id = ' . $commentId)->fetchColumn());
        $pdo->exec('UPDATE pixelpost_comments SET publish = \'yes\' WHERE id = ' . $commentId);
        $this->assertSame('yes', $pdo->query('SELECT publish FROM pixelpost_comments WHERE id = ' . $commentId)->fetchColumn());

        $pdo->exec("UPDATE pixelpost_banlist SET blacklist = 'viagra'");
        $blacklist = (string) $pdo->query('SELECT blacklist FROM pixelpost_banlist LIMIT 1')->fetchColumn();
        $this->assertSame('viagra', $blacklist);

        $form = $this->http->request('GET', '/index.php?popup=comment&showimage=' . $imageId);
        $captcha = CaptchaReader::read($this->http->request('GET', '/index.php?x=captcha')['body']);
        preg_match("/name='token' value='([^']+)'/", $form['body'], $tokenMatch);
        $banned = $this->http->request('POST', '/index.php?x=save_comment', [
            'parent_id' => (string) $imageId,
            'parent_name' => 'feed.jpg',
            'name' => 'Spammer',
            'email' => 'spam@example.test',
            'url' => 'http://example.test',
            'message' => 'buy viagra now',
            'token' => html_entity_decode($tokenMatch[1], ENT_QUOTES),
            'captcha' => $captcha,
            'withthankyou' => 'no',
        ]);
        $this->assertStringContainsString('banned', strtolower($banned['body']));
        $this->assertSame(1, (int) $pdo->query('SELECT COUNT(*) FROM pixelpost_comments')->fetchColumn());
    }
}
