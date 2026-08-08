<?php

declare(strict_types=1);

namespace akrillaromana\xbbcode\Tag;

use akrillaromana\xbbcode\Attributes;

class Bdo extends TagAbstract
{
    public const BEHAVIOUR = 'span';

    protected function getAttributes(): Attributes
    {
        $attr = new Attributes();
        $direction = \strtolower((string) ($this->attributes['bdo'] ?? $this->attributes['dir'] ?? ''));
        if (\in_array($direction, ['ltr', 'rtl'], true)) {
            $attr->set('dir', $direction);
        }

        if (isset($this->attributes['lang'])) {
            $language = (string) $this->attributes['lang'];
            if (\preg_match('/^[A-Za-z]{2,8}(?:-[A-Za-z0-9]{1,8})*$/D', $language)) {
                $attr->set('lang', $language);
            }
        }
        if (isset($this->attributes['title'])) {
            $attr->set('title', (string) $this->attributes['title']);
        }

        return $attr;
    }

    public function __toString(): string
    {
        return '<bdo '.$this->getAttributes().'>'.$this->getBody().'</bdo>';
    }
}
