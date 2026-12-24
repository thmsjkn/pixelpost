<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class HarnessSmokeTest extends TestCase
{
    public function testPhpunitHarnessRunsOnPhp84(): void
    {
        $this->assertSame(8, PHP_MAJOR_VERSION);
        $this->assertSame(4, PHP_MINOR_VERSION);
        $this->assertTrue(extension_loaded('pdo_mysql'));
        $this->assertTrue(extension_loaded('gd'));
        $this->assertTrue(extension_loaded('mbstring'));
        $this->assertTrue(extension_loaded('xml'));
        $this->assertTrue(extension_loaded('exif'));
        $this->assertTrue(extension_loaded('fileinfo'));
    }
}
