<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class Php8CompatHelpersTest extends TestCase
{
    public function testEregReplaceSubstitutesPixelpostTags(): void
    {
        $tpl = '<title><SITE_TITLE></title>';
        $this->assertSame('<title>Demo</title>', pp_ereg_replace('<SITE_TITLE>', 'Demo', $tpl));
    }

    public function testEregiMatchesArchiveMonth(): void
    {
        $this->assertNotFalse(pp_eregi('^[0-9]{4}-[0-9]{2}$', '2008-01'));
        $this->assertFalse(pp_eregi('^[0-9]{4}-[0-9]{2}$', '2008-1'));
    }

    public function testEregPopulatesUndefinedRegsWhenThirdArgumentIsPassed(): void
    {
        $matched = pp_ereg('([0-9]{4})-([0-9]{2})', '2008-01', $regs);

        $this->assertSame(7, $matched);
        $this->assertSame(['2008-01', '2008', '01'], $regs);
    }

    public function testEregiPopulatesUndefinedRegsWhenThirdArgumentIsPassed(): void
    {
        $matched = pp_eregi('(nikon)', 'NIKON D70', $regs);

        $this->assertSame(5, $matched);
        $this->assertSame(['NIKON', 'NIKON'], $regs);
    }

    public function testEregLeavesRegsUnchangedWhenMatchFails(): void
    {
        $regs = ['keep'];
        $matched = pp_ereg('zzz', 'abc', $regs);

        $this->assertFalse($matched);
        $this->assertSame(['keep'], $regs);
    }

    public function testEregiReplaceStripsUnsafeRequestToken(): void
    {
        $this->assertSame('Browse', pp_eregi_replace('[^a-z0-9_-]', '', 'Browse!'));
    }

    public function testSplitBreaksExifFractionsAndBanLists(): void
    {
        $this->assertSame(['1', '125'], pp_split('/', '1/125'));
        $this->assertSame(['a', 'b', 'c'], pp_split("[\n|\r]", "a\nb\rc"));
        $this->assertSame(['2008', '01', '02', '03', '04', '05'], pp_split('[: ]', '2008:01:02 03:04:05'));
    }
}
