<?php

namespace akrillaromana\xbbcode\Tests\Tag;

use akrillaromana\xbbcode\Xbbcode;

class AltfontTest extends \PHPUnit\Framework\TestCase
{
    public function testTag(): void
    {
        $text = 'test [font=verdana]xBBCode[/font].';
        $result = 'test <font class="bb" face="verdana">xBBCode</font>.';

        $xbbcode = new Xbbcode();
        $xbbcode->parse($text);
        self::assertEquals($result, $xbbcode->getHtml());
    }
}
