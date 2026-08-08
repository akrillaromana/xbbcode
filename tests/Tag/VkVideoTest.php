<?php

declare(strict_types=1);

namespace akrillaromana\xbbcode\Tests\Tag;

use akrillaromana\xbbcode\Xbbcode;
use PHPUnit\Framework\TestCase;

final class VkVideoTest extends TestCase
{
    private const EXPECTED = 'test <iframe class="bb" frameborder="0" allowfullscreen="allowfullscreen" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" width="560" height="315" allow="autoplay; encrypted-media; fullscreen; picture-in-picture" src="https://vk.com/video_ext.php?oid=-177129873&amp;id=456239415"></iframe>.';

    public function testTag(): void
    {
        $xbbcode = new Xbbcode();

        $xbbcode->parse('test [vk]https://m.vk.com/video-177129873_456239415?from=video[/vk].');
        self::assertSame(self::EXPECTED, $xbbcode->getHtml());

        $xbbcode->parse('test [vk]https://vk.com/video?z=video-177129873_456239415%2Fpl_cat_trends[/vk].');
        self::assertSame(self::EXPECTED, $xbbcode->getHtml());

        $xbbcode->parse('test [vk]https://vk.com/video-177129873_456239415[/vk].');
        self::assertSame(self::EXPECTED, $xbbcode->getHtml());
    }
}
