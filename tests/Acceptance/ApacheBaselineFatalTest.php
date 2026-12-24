<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ApacheBaselineFatalTest extends TestCase
{
    public function testFrontRequestShowsPhp84ParseError(): void
    {
        $this->assertParseErrorBaseline('/');
    }

    public function testInstallerRequestShowsPhp84ParseError(): void
    {
        $this->assertParseErrorBaseline('/admin/install.php');
    }

    private function assertParseErrorBaseline(string $path): void
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        $url = rtrim($config['base_url'], '/') . $path;

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'ignore_errors' => true,
                'timeout' => 10,
            ],
        ]);

        $body = file_get_contents($url, false, $context);
        $this->assertNotFalse($body, 'Apache did not return a response for ' . $url);

        $status = $this->statusCode($http_response_header ?? []);
        $this->assertSame(200, $status);
        $this->assertStringContainsString('Parse error', $body);
        $this->assertStringContainsString('unexpected token', $body);
        $this->assertStringContainsString('/var/www/html/includes/functions.php', $body);
        $this->assertStringContainsString('on line <b>129</b>', $body);
    }

    /**
     * @param list<string> $headers
     */
    private function statusCode(array $headers): int
    {
        foreach ($headers as $header) {
            if (preg_match('#^HTTP/\S+\s+(\d{3})#', $header, $matches) === 1) {
                return (int) $matches[1];
            }
        }

        $this->fail('No HTTP status line was returned.');
    }
}
