<?php

declare(strict_types=1);

/******************************************************************************
 *                                                                            *
 *   Copyright (C) 2006-2007  Dmitriy Skorobogatov  dima@pc.uz                *
 *                                                                            *
 *   This program is free software; you can redistribute it and/or modify     *
 *   it under the terms of the GNU General Public License as published by     *
 *   the Free Software Foundation; either version 2 of the License, or        *
 *   (at your option) any later version.                                      *
 *                                                                            *
 *****************************************************************************/

namespace akrillaromana\xbbcode\Tag;

use akrillaromana\geshi\Geshi;
use akrillaromana\xbbcode\Attributes;

/**
 * Обработчик тегов подсветки синтаксиса, а также [code] и [pre].
 */
class Code extends TagAbstract
{
    public const BEHAVIOUR = 'pre';

    /** @var array<string, string> */
    public array $langSynonym = [
        'algol' => 'algol86',
        'c++' => 'cpp',
        'c#' => 'csharp',
        'f++' => 'fsharp',
        'html' => 'html',
        'html4' => 'html',
        'html4strict' => 'html',
        'html5' => 'html',
        'js' => 'javascript',
        'ocaml' => 'ocaml-brief',
        'oracle' => 'oracle8',
        't-sql' => 'tsql',
        'vb.net' => 'vbnet',
    ];

    protected Geshi $geshi;

    public function __construct()
    {
        parent::__construct();
        $this->geshi = $this->createGeshi();
    }

    protected function getAttributes(): Attributes
    {
        return new Attributes();
    }

    protected function setLanguage(): self
    {
        $language = match ($this->getTagName()) {
            'code' => (string) ($this->attributes['code'] ?? ''),
            'pre' => (string) ($this->attributes['pre'] ?? ''),
            default => $this->getTagName(),
        };

        $language = \strtolower(\trim($language));
        if ($language === '') {
            $language = 'text';
        }

        $language = $this->langSynonym[$language] ?? $language;
        $this->geshi->setLanguage($language);

        return $this;
    }

    protected function setSource(): self
    {
        $this->geshi->setSource($this->getTreeText());

        return $this;
    }

    protected function setLinks(): self
    {
        if (isset($this->attributes['links'])) {
            $enabled = \in_array(\strtolower((string) $this->attributes['links']), ['1', 'true', 'yes', 'on'], true);
            $this->geshi->enableKeywordLinks($enabled);
        } else {
            $this->geshi->enableKeywordLinks($this->getKeywordLinks());
        }

        return $this;
    }

    protected function setNum(): self
    {
        if (!isset($this->attributes['num'])) {
            return $this;
        }

        $start = \filter_var(
            $this->attributes['num'],
            \FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        if ($start !== false) {
            $this->geshi->enableLineNumbers(Geshi::FANCY_LINE_NUMBERS);
            $this->geshi->startLineNumbersAt((int) $start);
        }

        return $this;
    }

    protected function setTab(): self
    {
        if (!isset($this->attributes['tab'])) {
            return $this;
        }

        $tabWidth = \filter_var(
            $this->attributes['tab'],
            \FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 16]]
        );
        if ($tabWidth !== false) {
            $this->geshi->setTabWidth((int) $tabWidth);
        }

        return $this;
    }

    protected function setExtra(): self
    {
        if (!isset($this->attributes['extra'])) {
            return $this;
        }

        $lines = \array_values(\array_filter(
            \array_map('trim', \explode(',', (string) $this->attributes['extra'])),
            static fn (string $line): bool => (bool) \preg_match('/^[1-9][0-9]*$/D', $line)
        ));
        $this->geshi->highlightLinesExtra($lines);

        return $this;
    }

    protected function getHeader(): string
    {
        $title = (string) ($this->attributes['title'] ?? $this->geshi->getLanguageName());

        return '<div class="bb_code_header"><span class="bb_code_lang">'.$this->escape($title).'</span></div>';
    }

    protected function getFooter(): string
    {
        if (!isset($this->attributes['footer'])) {
            return '';
        }

        return '<div class="bb_code_footer">'.$this->escape((string) $this->attributes['footer']).'</div>';
    }

    public function __toString(): string
    {
        // Обработчик объекта переиспользуется парсером, поэтому состояние подсветки
        // обязательно создаётся заново для каждого отдельного блока кода.
        $this->geshi = $this->createGeshi();

        $this->setLanguage()
            ->setSource()
            ->setNum()
            ->setTab()
            ->setExtra()
            ->setLinks();

        $result = \str_replace('&nbsp;', '&#160;', $this->geshi->parseCode());

        return '<div class="bb_code">'.$this->getHeader().'<code class="bb_code">'.$result.'</code>'.$this->getFooter().'</div>';
    }

    private function createGeshi(): Geshi
    {
        return (new Geshi())->setHeaderType(Geshi::HEADER_NONE);
    }

    private function escape(string $value): string
    {
        return \htmlspecialchars(
            $value,
            \ENT_QUOTES | \ENT_SUBSTITUTE | \ENT_HTML5,
            'UTF-8',
            false
        );
    }
}
