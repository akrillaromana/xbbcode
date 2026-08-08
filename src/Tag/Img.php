<?php

declare(strict_types=1);

namespace akrillaromana\xbbcode\Tag;

use akrillaromana\xbbcode\Attributes;

/**
 * Обработчик тега [img].
 */
class Img extends TagAbstract
{
    public const BEHAVIOUR = 'img';

    protected function getSrc(): string
    {
        $src = (string) ($this->attributes['url'] ?? $this->attributes['src'] ?? $this->getTreeText());

        return $this->parseUrl($src);
    }

    protected function getAttributes(): Attributes
    {
        $attr = new Attributes();

        $src = $this->getSrc();
        if ($src !== '') {
            $attr->set('src', $src);
        }

        $alt = (string) ($this->attributes['alt'] ?? $this->attributes['title'] ?? '');
        $attr->set('alt', $alt)->set('loading', 'lazy')->set('decoding', 'async');

        if (isset($this->attributes['title'])) {
            $attr->set('title', (string) $this->attributes['title']);
        }
        if (isset($this->attributes['width']) && $this->isValidSize((string) $this->attributes['width'])) {
            $attr->set('width', (string) $this->attributes['width']);
        }
        if (isset($this->attributes['height']) && $this->isValidSize((string) $this->attributes['height'])) {
            $attr->set('height', (string) $this->attributes['height']);
        }
        if (
            isset($this->attributes['border'])
            && $this->isValidIntegerRange((string) $this->attributes['border'], 0, 10000)
        ) {
            $attr->set('border', (string) $this->attributes['border']);
        }

        return $attr;
    }

    public function __toString(): string
    {
        if ($this->getSrc() === '') {
            return $this->escapeHtml($this->getTreeText(), \ENT_NOQUOTES);
        }

        return '<img '.$this->getAttributes().' />';
    }
}
