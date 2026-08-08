<?php

declare(strict_types=1);

namespace akrillaromana\xbbcode\Tests\Tag;

use akrillaromana\xbbcode\Xbbcode;
use PHPUnit\Framework\TestCase;

final class CodeTest extends TestCase
{
    public function testTag(): void
    {
        $text = 'test [code]xBBCode[/code].';
        $result = 'test <div class="bb_code"><div class="bb_code_header"><span class="bb_code_lang">Text</span></div><code class="bb_code">xBBCode</code></div>.';

        $xbbcode = new Xbbcode();
        $xbbcode->parse($text);
        self::assertSame($result, $xbbcode->getHtml());
    }

    public function testTagPhp(): void
    {
        $text = 'test [php]echo "xBBCode";[/php].';
        $result = 'test <div class="bb_code"><div class="bb_code_header"><span class="bb_code_lang">PHP</span></div><code class="bb_code"><span class="geshi-keyword">echo</span>&#160;<span class="geshi-string">&quot;xBBCode&quot;</span><span class="geshi-operator">;</span></code></div>.';

        $xbbcode = new Xbbcode();
        $xbbcode->parse($text);
        self::assertSame($result, $xbbcode->getHtml());
    }

    public function testTagPhpKeywords(): void
    {
        $text = 'test [php]function_exists("function_exists");[/php].';
        $result = 'test <div class="bb_code"><div class="bb_code_header"><span class="bb_code_lang">PHP</span></div><code class="bb_code"><a class="geshi-keyword-link" href="https://www.php.net/function-exists" rel="noopener noreferrer"><span class="geshi-function">function_exists</span></a><span class="geshi-operator">(</span><span class="geshi-string">&quot;function_exists&quot;</span><span class="geshi-operator">)</span><span class="geshi-operator">;</span></code></div>.';

        $xbbcode = new Xbbcode();
        $xbbcode->setKeywordLinks(true);
        $xbbcode->parse($text);
        self::assertSame($result, $xbbcode->getHtml());
    }

    public function testTagRust(): void
    {
        $text = 'test [rust]fn main() {' . "\n"
            . '        println!("Hello World!");' . "\n"
            . '}[/rust].';
        $result = 'test <div class="bb_code"><div class="bb_code_header"><span class="bb_code_lang">Rust</span></div><code class="bb_code"><span class="geshi-keyword">fn</span>&#160;<span class="geshi-identifier">main</span><span class="geshi-operator">()</span>&#160;<span class="geshi-operator">{</span><br />' . "\n"
            . '&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;<span class="geshi-identifier">println</span><span class="geshi-operator">!(</span><span class="geshi-string">&quot;Hello World!&quot;</span><span class="geshi-operator">);</span><br />' . "\n"
            . '<span class="geshi-operator">}</span></code></div>.';

        $xbbcode = new Xbbcode();
        $xbbcode->parse($text);
        self::assertSame($result, $xbbcode->getHtml());
    }
}
