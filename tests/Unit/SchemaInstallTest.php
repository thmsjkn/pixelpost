<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SchemaInstallTest extends TestCase
{
    public function testTagsSchemaAvoidsTinytextIndexPrefixes(): void
    {
        $schema = (string) file_get_contents(dirname(__DIR__, 2) . '/includes/create_tables.php');

        $this->assertStringNotContainsString('`tag` TINYTEXT', $schema);
        $this->assertStringNotContainsString('tag` (128)', $schema);
        $this->assertStringContainsString('`tag` VARCHAR(191) NOT NULL DEFAULT \'\'', $schema);
        $this->assertStringContainsString('PRIMARY KEY (`img_id`, `tag`(63), `alt_tag`(63))', $schema);
        $this->assertStringContainsString('ADD INDEX `referer` (`referer`(191))', $schema);
        $this->assertStringContainsString('ADD INDEX `ip` (`ip`(45))', $schema);
    }

    public function testSavedTagsAreTrimmedToTheColumnLength(): void
    {
        require_once dirname(__DIR__, 2) . '/includes/functions.php';

        $source = (string) file_get_contents(dirname(__DIR__, 2) . '/includes/functions.php');
        $this->assertStringContainsString('mb_substr((string) $val, 0, 191)', $source);
        $this->assertSame(191, mb_strlen(mb_substr(str_repeat('a', 200), 0, 191)));
    }
}
