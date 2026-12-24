<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class MbUnserializeTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once dirname(__DIR__, 2) . '/includes/functions.php';
    }

    public function testUnserializeRepairsUtf8SerializedStringLengths(): void
    {
        $payload = ['czech' => 'Česky'];
        $serialized = serialize($payload);
        $broken = str_replace('s:6:"Česky"', 's:5:"Česky"', $serialized);

        $this->assertSame($payload, mb_unserialize($broken));
    }

    public function testUnserializeRejectsEmptyInput(): void
    {
        $this->assertFalse(mb_unserialize(null));
        $this->assertFalse(mb_unserialize(''));
    }
}
