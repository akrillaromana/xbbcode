<?php

namespace akrillaromana\xbbcode\Tests\Tag;

use akrillaromana\xbbcode\Xbbcode;

class HrTest extends \PHPUnit\Framework\TestCase
{
    public function testTag(): void
    {
        $text = 'test [hr]xBBCode.';
        $result = 'test <hr class="bb" />xBBCode.';

        $xbbcode = new Xbbcode();
        $xbbcode->parse($text);
        self::assertEquals($result, $xbbcode->getHtml());
    }
}
