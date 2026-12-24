<?php
declare(strict_types=1);

$configFile = __DIR__ . '/local-config.php';
if (!is_readable($configFile)) {
    fwrite(STDERR, "Missing tests/local-config.php. Copy tests/local-config.php.example and set local credentials.\n");
    exit(1);
}

$pixelpostTestConfig = require $configFile;
if (!is_array($pixelpostTestConfig)) {
    fwrite(STDERR, "tests/local-config.php must return an array.\n");
    exit(1);
}

$GLOBALS['pixelpostTestConfig'] = $pixelpostTestConfig;
