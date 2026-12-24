<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ChromiumBaselineTest extends TestCase
{
    public function testChromiumShowsPhp84ParseError(): void
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        $chromium = $config['chromium'];
        $url = rtrim($config['base_url'], '/') . '/';

        $command = sprintf(
            '%s --headless --disable-gpu --dump-dom %s',
            escapeshellcmd($chromium),
            escapeshellarg($url)
        );

        $descriptorSpec = [
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = proc_open($command, $descriptorSpec, $pipes);
        $this->assertIsResource($process, 'Could not start Chromium.');

        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exitCode = proc_close($process);

        $this->assertSame(0, $exitCode, $stderr);
        $this->assertStringContainsString('Parse error', $stdout);
        $this->assertStringContainsString('unexpected token', $stdout);
        $this->assertStringContainsString('/var/www/html/includes/functions.php', $stdout);
        $this->assertStringContainsString('on line <b>129</b>', $stdout);
    }
}
