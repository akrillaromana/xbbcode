<?php

declare(strict_types=1);

namespace akrillaromana\xbbcode\Tag;

use akrillaromana\xbbcode\Attributes;

/**
 * Безопасный спойлер без встроенного JavaScript.
 */
class Spoiler extends TagAbstract
{
    public string $showButton = 'Показать';
    public string $hideButton = 'Скрыть';

    protected function getAttributes(): Attributes
    {
        return (new Attributes())->add('class', 'bb_spoiler');
    }

    public function __toString(): string
    {
        $show = $this->escapeHtml($this->showButton);
        $hide = $this->escapeHtml($this->hideButton);
        $summary = '<span class="bb_spoiler_show">'.$show.'</span>'
            .'<span class="bb_spoiler_hide">'.$hide.'</span>';

        return '<details '.$this->getAttributes().'><summary class="bb_spoiler_summary">'.$summary.'</summary>'
            .'<div class="bb_spoiler_body">'.$this->getBody().'</div></details>';
    }
}
