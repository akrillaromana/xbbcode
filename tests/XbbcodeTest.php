<?php

declare(strict_types=1);

namespace akrillaromana\xbbcode\Tests;

use akrillaromana\xbbcode\Xbbcode;
use PHPUnit\Framework\TestCase;

final class XbbcodeTest extends TestCase
{
    public function testBase(): void
    {
        $text = '
Это [b]пример[/b] работы парсера [url=https://github.com/akrillaromana/xbbcode]xBBCode[/url].
[php]$str = "Hello github!";
echo str_replace("github", "world", $str);
[/]
ссылка https://github.com/akrillaromana/xbbcode
картинка [img]https://0.gravatar.com/avatar/ee4c19dc191da0b322d7cfbb29ae36dc[/img]
:)
https://www.youtube.com/watch?v=qH5IQbpu9NU
';

        $result = '<br />
Это <strong class="bb">пример</strong> работы парсера <a class="bb" href="https://github.com/akrillaromana/xbbcode">xBBCode</a>.<br />
<div class="bb_code"><div class="bb_code_header"><span class="bb_code_lang">PHP</span></div><code class="bb_code"><span class="geshi-variable">$str</span>&#160;<span class="geshi-operator">=</span>&#160;<span class="geshi-string">&quot;Hello github!&quot;</span><span class="geshi-operator">;</span><br />
<span class="geshi-keyword">echo</span>&#160;<a class="geshi-keyword-link" href="https://www.php.net/str-replace" rel="noopener noreferrer"><span class="geshi-function">str_replace</span></a><span class="geshi-operator">(</span><span class="geshi-string">&quot;github&quot;</span><span class="geshi-operator">,</span>&#160;<span class="geshi-string">&quot;world&quot;</span><span class="geshi-operator">,</span>&#160;<span class="geshi-variable">$str</span><span class="geshi-operator">)</span><span class="geshi-operator">;</span><br />
</code></div><br />
ссылка <a href="https://github.com/akrillaromana/xbbcode" target="_blank" rel="noopener noreferrer nofollow ugc">https://github.com/akrillaromana/xbbcode</a><br />
картинка <img class="bb" src="https://0.gravatar.com/avatar/ee4c19dc191da0b322d7cfbb29ae36dc" alt="" loading="lazy" decoding="async" /><br />
<img src="/resources/images/smiles/2.gif" alt="Well" /><br />
<a href="https://www.youtube.com/watch?v=qH5IQbpu9NU" target="_blank" rel="noopener noreferrer nofollow ugc">https://www.youtube.com/watch?v=qH5IQbpu9NU</a><br />
';

        $xbbcode = new Xbbcode();
        $xbbcode->setKeywordLinks(true);
        $xbbcode->setAutoLinks(true);
        $xbbcode->parse($text);

        self::assertSame($result, $xbbcode->getHtml());
    }
}
