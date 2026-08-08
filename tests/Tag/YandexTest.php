<?php

declare(strict_types=1);

namespace akrillaromana\xbbcode\Tests\Tag;

use akrillaromana\xbbcode\Xbbcode;
use PHPUnit\Framework\TestCase;

final class YandexTest extends TestCase
{
    public function testTag(): void
    {
        $xbbcode = new Xbbcode();
        $xbbcode->parse('test [yandex]xBBCode[/yandex].');
        self::assertSame(
            'test <a class="bb" href="https://yandex.com/search/?text=xBBCode">xBBCode</a>.',
            $xbbcode->getHtml()
        );

        $xbbcode->parse('test [yandex=xBBCode]search[/yandex].');
        self::assertSame(
            'test <a class="bb" href="https://yandex.com/search/?text=xBBCode">search</a>.',
            $xbbcode->getHtml()
        );
    }
}
