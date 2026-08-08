<?php

declare(strict_types=1);

namespace akrillaromana\xbbcode\Tests\Tag;

use akrillaromana\xbbcode\Xbbcode;
use PHPUnit\Framework\TestCase;

final class YoutubeTest extends TestCase
{
    private const EXPECTED = 'test <iframe class="bb" frameborder="0" allowfullscreen="allowfullscreen" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" width="560" height="315" src="https://www.youtube-nocookie.com/embed/qH5IQbpu9NU"></iframe>.';

    public function testTag(): void
    {
        $xbbcode = new Xbbcode();

        $xbbcode->parse('test [youtube]http://www.youtube.com/watch?v=qH5IQbpu9NU[/youtube].');
        self::assertSame(self::EXPECTED, $xbbcode->getHtml());

        $xbbcode->parse('test [youtube]qH5IQbpu9NU[/youtube].');
        self::assertSame(self::EXPECTED, $xbbcode->getHtml());
    }
}
