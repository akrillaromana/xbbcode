<?php

declare(strict_types=1);

namespace akrillaromana\xbbcode\Tag;

use akrillaromana\xbbcode\Attributes;

/**
 * Обработчик тегов [a], [anchor] и [url].
 */
class A extends TagAbstract
{
    public const BEHAVIOUR = 'a';

    protected function getHref(): string
    {
        $href = '';
        foreach (['url', 'a', 'href', 'anchor'] as $attributeName) {
            $candidate = \trim((string) ($this->attributes[$attributeName] ?? ''));
            if ($candidate !== '') {
                $href = $candidate;
                break;
            }
        }

        if ($href === '') {
            $href = $this->getTreeText();
        }

        return $this->parseUrl($href);
    }

    protected function getAttributes(): Attributes
    {
        $attr = new Attributes();

        $href = $this->getHref();
        if ($href !== '') {
            $attr->set('href', $href);
        }

        if (isset($this->attributes['title'])) {
            $attr->set('title', (string) $this->attributes['title']);
        }

        if (isset($this->attributes['target'])) {
            $target = (string) $this->attributes['target'];
            if ($this->isValidTarget($target)) {
                $attr->set('target', $target);
                if (\strtolower($target) === '_blank') {
                    $attr->set('rel', 'noopener noreferrer');
                }
            }
        }

        return $attr;
    }

    public function __toString(): string
    {
        $this->setAutoLinks(false);

        if ($this->getHref() === '') {
            return $this->getBody();
        }

        return '<a '.$this->getAttributes().'>'.$this->getBody().'</a>';
    }
}
