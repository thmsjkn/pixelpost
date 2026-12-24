<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class BootSmokeTest extends TestCase
{
    public function testInstallerPageLoadsWithoutFatalError(): void
    {
        [$status, $body] = $this->fetch('/admin/install.php');
        $this->assertSame(200, $status);
        $this->assertStringNotContainsString('Parse error', $body);
        $this->assertStringNotContainsString('Fatal error', $body);
        $this->assertStringContainsString('Pixelpost Installation', $body);
    }

    public function testFrontPageShowsSplashWithoutFatalError(): void
    {
        [$status, $body] = $this->fetch('/');
        $this->assertSame(200, $status);
        $this->assertStringNotContainsString('Parse error', $body);
        $this->assertStringNotContainsString('Fatal error', $body);
        $this->assertStringContainsString('PIXELPOST', $body);
        $this->assertStringContainsString('Error Message:', $body);
    }

    public function testAdminRedirectsToInstallerWhenNotInstalled(): void
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        $url = rtrim($config['base_url'], '/') . '/admin/index.php';
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'ignore_errors' => true,
                'follow_location' => 0,
                'timeout' => 10,
            ],
        ]);
        $body = file_get_contents($url, false, $context);
        $this->assertNotFalse($body);
        $headers = $http_response_header ?? [];
        $status = $this->statusCode($headers);
        $this->assertContains($status, [302, 200]);
        if ($status === 302) {
            $this->assertTrue($this->hasInstallLocation($headers));
        } else {
            $this->assertStringContainsString('Pixelpost Installation', $body);
        }
    }

    public function testChromiumRendersInstallerWithoutFatalError(): void
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        $url = rtrim($config['base_url'], '/') . '/admin/install.php';
        $command = sprintf(
            '%s --headless --disable-gpu --dump-dom %s',
            escapeshellcmd($config['chromium']),
            escapeshellarg($url)
        );
        $descriptorSpec = [
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];
        $process = proc_open($command, $descriptorSpec, $pipes);
        $this->assertIsResource($process);
        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $this->assertSame(0, proc_close($process), $stderr);
        $this->assertStringContainsString('Pixelpost Installation', $stdout);
        $this->assertStringNotContainsString('Parse error', $stdout);
        $this->assertStringNotContainsString('Fatal error', $stdout);
    }

    /**
     * @return array{0:int,1:string}
     */
    private function fetch(string $path): array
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
        return [$this->statusCode($http_response_header ?? []), $body];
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

    /**
     * @param list<string> $headers
     */
    private function hasInstallLocation(array $headers): bool
    {
        foreach ($headers as $header) {
            if (stripos($header, 'Location:') === 0 && stripos($header, 'install.php') !== false) {
                return true;
            }
        }
        return false;
    }
}
