<?php

declare(strict_types=1);

namespace akrillaromana\xbbcode\Tag;

use akrillaromana\xbbcode\Attributes;

class Rutube extends TagAbstract
{
    public const BEHAVIOUR = 'img';

    public int $width = 560;
    public int $height = 315;

    protected function getSrc(): string
    {
        $value = \trim((string) ($this->attributes['src'] ?? $this->getTreeText()));
        $parsed = \parse_url($value);
        if ($parsed === false || !isset($parsed['host'], $parsed['path'])) {
            return '';
        }
        if (!$this->isAllowedHost($parsed['host'], ['rutube.ru'])) {
            return '';
        }
        if (!\preg_match('~/video/([a-f0-9]{32})(?:/|$)~i', $parsed['path'], $match)) {
            return '';
        }

        return 'https://rutube.ru/play/embed/'.\strtolower($match[1]);
    }

    protected function getAttributes(): Attributes
    {
        $attr = new Attributes();
        $attr->set('frameborder', '0')
            ->set('allowfullscreen', 'allowfullscreen')
            ->set('loading', 'lazy')
            ->set('referrerpolicy', 'strict-origin-when-cross-origin')
            ->set('width', (string) \min(10000, \max(1, $this->width)))
            ->set('height', (string) \min(10000, \max(1, $this->height)))
            ->set('allow', 'autoplay; encrypted-media; fullscreen; picture-in-picture');

        $src = $this->getSrc();
        if ($src !== '') {
            $attr->set('src', $src);
        }
        if (isset($this->attributes['width']) && $this->isValidSize((string) $this->attributes['width'])) {
            $attr->set('width', (string) $this->attributes['width']);
        }
        if (isset($this->attributes['height']) && $this->isValidSize((string) $this->attributes['height'])) {
            $attr->set('height', (string) $this->attributes['height']);
        }

        return $attr;
    }

    public function __toString(): string
    {
        if ($this->getSrc() === '') {
            return $this->escapeHtml($this->getTreeText(), \ENT_NOQUOTES);
        }

        return '<iframe '.$this->getAttributes().'></iframe>';
    }
}
