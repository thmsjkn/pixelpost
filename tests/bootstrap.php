<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/php8_compat.php';
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/security.php';
require_once dirname(__DIR__) . '/includes/captcha.php';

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
