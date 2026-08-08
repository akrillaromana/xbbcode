<?php

namespace akrillaromana\xbbcode\Tests\Tag;

use akrillaromana\xbbcode\Xbbcode;

class ATest extends \PHPUnit\Framework\TestCase
{
    public function testTag(): void
    {
        $text = 'test [url=https://github.com/akrillaromana/xbbcode]xBBCode - привет мир[/url].';
        $result = 'test <a class="bb" href="https://github.com/akrillaromana/xbbcode">xBBCode - привет мир</a>.';

        $xbbcode = new Xbbcode();
        $xbbcode->setAutoLinks(true);
        $xbbcode->parse($text);
        self::assertEquals($result, $xbbcode->getHtml());

        $xbbcode = new Xbbcode();
        $xbbcode->setAutoLinks(false);
        $xbbcode->parse($text);
        self::assertEquals($result, $xbbcode->getHtml());

        $text = 'test [url]https://github.com/akrillaromana/xbbcode#привет[/url].';
        $result = 'test <a class="bb" href="https://github.com/akrillaromana/xbbcode#%D0%BF%D1%80%D0%B8%D0%B2%D0%B5%D1%82">https://github.com/akrillaromana/xbbcode#привет</a>.';

        $xbbcode = new Xbbcode();
        $xbbcode->setAutoLinks(true);
        $xbbcode->parse($text);
        self::assertEquals($result, $xbbcode->getHtml());

        $xbbcode = new Xbbcode();
        $xbbcode->setAutoLinks(false);
        $xbbcode->parse($text);
        self::assertEquals($result, $xbbcode->getHtml());
    }

    public function testTagWithoutSchema(): void
    {
        $text = 'test [url=//github.com/Gemorroj/xBBCode]xBBCode - привет мир[/url].';
        $result = 'test <a class="bb" href="//github.com/Gemorroj/xBBCode">xBBCode - привет мир</a>.';

        $xbbcode = new Xbbcode();
        $xbbcode->setAutoLinks(true);
        $xbbcode->parse($text);
        self::assertEquals($result, $xbbcode->getHtml());

        $xbbcode = new Xbbcode();
        $xbbcode->setAutoLinks(false);
        $xbbcode->parse($text);
        self::assertEquals($result, $xbbcode->getHtml());

        $text = 'test [url]//github.com/Gemorroj/xBBCode#привет[/url].';
        $result = 'test <a class="bb" href="//github.com/Gemorroj/xBBCode#%D0%BF%D1%80%D0%B8%D0%B2%D0%B5%D1%82">//github.com/Gemorroj/xBBCode#привет</a>.';

        $xbbcode = new Xbbcode();
        $xbbcode->setAutoLinks(true);
        $xbbcode->parse($text);
        self::assertEquals($result, $xbbcode->getHtml());

        $xbbcode = new Xbbcode();
        $xbbcode->setAutoLinks(false);
        $xbbcode->parse($text);
        self::assertEquals($result, $xbbcode->getHtml());
    }

    public function testUnicodeUrlComponentsAreEncodedDeterministically(): void
    {
        $text = '[url]https://example.com/путь?q=привет#мир[/url]';
        $result = '<a class="bb" href="https://example.com/%D0%BF%D1%83%D1%82%D1%8C?q=%D0%BF%D1%80%D0%B8%D0%B2%D0%B5%D1%82#%D0%BC%D0%B8%D1%80">https://example.com/путь?q=привет#мир</a>';

        $xbbcode = new Xbbcode();
        $xbbcode->parse($text);
        self::assertEquals($result, $xbbcode->getHtml());
    }

    public function testUnicodeHostDoesNotDecodeAsciiHostEscapes(): void
    {
        $xbbcode = new Xbbcode();
        $xbbcode->parse('[url]https://example%2Ecom/path[/url]');

        self::assertEquals('https://example%2Ecom/path', $xbbcode->getHtml());
    }
}
