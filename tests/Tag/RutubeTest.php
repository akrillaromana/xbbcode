<?php

declare(strict_types=1);

namespace akrillaromana\xbbcode\Tests\Tag;

use akrillaromana\xbbcode\Xbbcode;
use PHPUnit\Framework\TestCase;

final class RutubeTest extends TestCase
{
    private const EXPECTED = 'test <iframe class="bb" frameborder="0" allowfullscreen="allowfullscreen" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" width="560" height="315" allow="autoplay; encrypted-media; fullscreen; picture-in-picture" src="https://rutube.ru/play/embed/e21f509b303c3672897cfcf85098ae80"></iframe>.';

    public function testTag(): void
    {
        $xbbcode = new Xbbcode();
        $xbbcode->parse('test [rutube]https://rutube.ru/video/e21f509b303c3672897cfcf85098ae80[/rutube].');
        self::assertSame(self::EXPECTED, $xbbcode->getHtml());

        $xbbcode->parse('test [rutube]https://rutube.ru/video/e21f509b303c3672897cfcf85098ae80/?r=wd[/rutube].');
        self::assertSame(self::EXPECTED, $xbbcode->getHtml());
    }
}
