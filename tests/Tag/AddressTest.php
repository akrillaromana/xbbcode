<?php

namespace akrillaromana\xbbcode\Tests\Tag;

use akrillaromana\xbbcode\Xbbcode;

class AddressTest extends \PHPUnit\Framework\TestCase
{
    public function testTag(): void
    {
        $text = 'test [address]xBBCode[/address].';
        $result = 'test <address class="bb">xBBCode</address>.';

        $xbbcode = new Xbbcode();
        $xbbcode->parse($text);
        self::assertEquals($result, $xbbcode->getHtml());
    }
}
