<?php

declare(strict_types=1);

namespace akrillaromana\xbbcode\Tag;

use akrillaromana\xbbcode\Attributes;

class Youtube extends TagAbstract
{
    public const BEHAVIOUR = 'img';

    public int $width = 560;
    public int $height = 315;

    protected function getSrc(): string
    {
        $value = \trim((string) ($this->attributes['src'] ?? $this->getTreeText()));
        if ($value === '') {
            return '';
        }

        $id = $value;
        $parsed = \parse_url($value);
        if ($parsed !== false && isset($parsed['host'])) {
            if (!$this->isAllowedHost($parsed['host'], ['youtube.com', 'youtu.be', 'youtube-nocookie.com'])) {
                return '';
            }

            $host = \strtolower($parsed['host']);
            if (\str_ends_with($host, 'youtu.be')) {
                $id = \trim((string) ($parsed['path'] ?? ''), '/');
            } elseif (isset($parsed['query'])) {
                \parse_str($parsed['query'], $query);
                $id = \is_string($query['v'] ?? null) ? $query['v'] : '';
            } elseif (isset($parsed['path']) && \preg_match('~/embed/([A-Za-z0-9_-]+)~', $parsed['path'], $match)) {
                $id = $match[1];
            } else {
                $id = '';
            }
        }

        if (!\preg_match('/^[A-Za-z0-9_-]{6,64}$/D', $id)) {
            return '';
        }

        return 'https://www.youtube-nocookie.com/embed/'.\rawurlencode($id);
    }

    protected function getAttributes(): Attributes
    {
        $attr = new Attributes();
        $attr->set('frameborder', '0')
            ->set('allowfullscreen', 'allowfullscreen')
            ->set('loading', 'lazy')
            ->set('referrerpolicy', 'strict-origin-when-cross-origin')
            ->set('width', (string) \min(10000, \max(1, $this->width)))
            ->set('height', (string) \min(10000, \max(1, $this->height)));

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
