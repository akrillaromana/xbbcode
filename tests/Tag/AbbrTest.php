<?php

namespace akrillaromana\xbbcode\Tests\Tag;

use akrillaromana\xbbcode\Xbbcode;

class AbbrTest extends \PHPUnit\Framework\TestCase
{
    public function testTag(): void
    {
        $text = 'test [abbr=test]xBBCode[/abbr].';
        $result = 'test <abbr class="bb" title="test">xBBCode</abbr>.';

        $xbbcode = new Xbbcode();
        $xbbcode->parse($text);
        self::assertEquals($result, $xbbcode->getHtml());
    }
}
