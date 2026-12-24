<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SyntaxGateTest extends TestCase
{
    public function testEveryPhpFilePassesLint(): void
    {
        $root = dirname(__DIR__, 2);
        $files = [];
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
        );
        foreach ($iterator as $file) {
            $path = $file->getPathname();
            if (str_contains($path, '/.git/') || str_contains($path, '/.phpunit.cache/')) {
                continue;
            }
            if (preg_match('/\.(php|inc)$/', $path) !== 1) {
                continue;
            }
            $files[] = $path;
        }
        sort($files);
        $this->assertNotEmpty($files);

        $failures = [];
        foreach ($files as $path) {
            $output = [];
            $status = 0;
            exec('php -l ' . escapeshellarg($path) . ' 2>&1', $output, $status);
            if ($status !== 0) {
                $failures[] = implode("\n", $output);
            }
        }
        $this->assertSame([], $failures, implode("\n", $failures));
    }
}
