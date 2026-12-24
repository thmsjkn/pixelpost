<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class DbHelpersTest extends TestCase
{
    public function testOrderColumnAllowList(): void
    {
        $this->assertSame('datetime', pp_sql_order_column('datetime'));
        $this->assertSame('datetime', pp_sql_order_column('datetime; DROP TABLE pixelpost'));
        $this->assertSame('headline', pp_sql_order_column('headline'));
    }

    public function testIntIdsAndPlaceholders(): void
    {
        $this->assertSame([1, 2, 0], pp_int_ids(['1', '2 OR 1=1', 'nope']));
        $this->assertSame('?,?,?', pp_in_placeholders(3));
        $this->assertSame('NULL', pp_in_placeholders(0));
    }

    public function testTablePrefixStripsUnsafeCharacters(): void
    {
        $GLOBALS['pixelpost_db_prefix'] = 'pixelpost_;DROP';
        $this->assertSame('pixelpost_DROP', pp_table_prefix());
        unset($GLOBALS['pixelpost_db_prefix']);
    }

    public function testTagColumnAllowList(): void
    {
        $this->assertSame('tag', pp_sql_tag_column('en', 'en'));
        $this->assertSame('alt_tag', pp_sql_tag_column('de', 'en'));
        $this->assertSame('tag', pp_sql_identifier('tag; DROP TABLE pixelpost_tags', ['tag', 'alt_tag'], 'tag'));
    }
}
