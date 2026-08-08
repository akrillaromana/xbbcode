<?php

namespace akrillaromana\xbbcode\Tests\Tag;

use akrillaromana\xbbcode\Xbbcode;

class OlTest extends \PHPUnit\Framework\TestCase
{
    public function testTagWithoutLi(): void
    {
        $text = 'test [ol]xBBCode[/ol].';
        $result = 'test <ol class="bb"></ol>.';

        $xbbcode = new Xbbcode();
        $xbbcode->parse($text);
        self::assertEquals($result, $xbbcode->getHtml());
    }
}
