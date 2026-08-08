<?php

declare(strict_types=1);

namespace akrillaromana\xbbcode\Tests\Tag;

use akrillaromana\xbbcode\Xbbcode;
use PHPUnit\Framework\TestCase;

final class GoogleTest extends TestCase
{
    public function testTag(): void
    {
        $xbbcode = new Xbbcode();
        $xbbcode->parse('test [google]xBBCode[/google].');
        self::assertSame(
            'test <a class="bb" href="https://www.google.com/search?q=xBBCode">xBBCode</a>.',
            $xbbcode->getHtml()
        );

        $xbbcode->parse('test [google=xBBCode]search[/google].');
        self::assertSame(
            'test <a class="bb" href="https://www.google.com/search?q=xBBCode">search</a>.',
            $xbbcode->getHtml()
        );
    }
}
