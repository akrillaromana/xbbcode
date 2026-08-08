<?php

declare(strict_types=1);

namespace akrillaromana\xbbcode\Tests\Tag;

use akrillaromana\xbbcode\Xbbcode;
use PHPUnit\Framework\TestCase;

final class ImgTest extends TestCase
{
    public function testTag(): void
    {
        $text = 'test [img alt="lenin"]https://2.gravatar.com/avatar/ee4c19dc191da0b322d7cfbb29ae36dc[/img] xBBCode.';
        $result = 'test <img class="bb" src="https://2.gravatar.com/avatar/ee4c19dc191da0b322d7cfbb29ae36dc" alt="lenin" loading="lazy" decoding="async" /> xBBCode.';

        $xbbcode = new Xbbcode();
        $xbbcode->parse($text);
        self::assertSame($result, $xbbcode->getHtml());
    }
}
