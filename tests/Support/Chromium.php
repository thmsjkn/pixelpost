<?php
declare(strict_types=1);

final class Chromium
{
    public static function dumpDom(string $url): string
    {
        $config = $GLOBALS['pixelpostTestConfig'];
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
        if (!is_resource($process)) {
            throw new RuntimeException('Chromium could not be started.');
        }
        $stdout = (string) stream_get_contents($pipes[1]);
        $stderr = (string) stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $status = proc_close($process);
        if ($status !== 0) {
            throw new RuntimeException('Chromium exited with status ' . $status . ': ' . $stderr);
        }
        return $stdout;
    }
}
