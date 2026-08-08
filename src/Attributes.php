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

namespace akrillaromana\xbbcode;

final class Attributes extends \ArrayObject implements \Stringable
{
    public function __construct()
    {
        parent::__construct(['class' => 'bb'], \ArrayObject::ARRAY_AS_PROPS);
    }

    public function getAttributeValue(string $name): string
    {
        if (!$this->offsetExists($name)) {
            throw new \OutOfBoundsException('HTML-атрибут не найден: '.$name);
        }

        return (string) $this->offsetGet($name);
    }

    public function set(string $name, string $value): self
    {
        $this->offsetSet($name, $value);

        return $this;
    }

    public function add(string $name, string $value): self
    {
        if ($this->offsetExists($name)) {
            $current = \trim((string) $this->offsetGet($name));
            $value = \trim($value);
            $this->set($name, $current === '' ? $value : $current.' '.$value);
        } else {
            $this->set($name, $value);
        }

        return $this;
    }

    public function remove(string $name): self
    {
        $this->offsetUnset($name);

        return $this;
    }

    public function offsetSet(mixed $key, mixed $value): void
    {
        if (!\is_string($key) || !\preg_match('/^[A-Za-z_:][A-Za-z0-9:._-]*$/D', $key)) {
            throw new \InvalidArgumentException('Недопустимое имя HTML-атрибута: '.(string) $key);
        }

        if (!\is_scalar($value) && !$value instanceof \Stringable && $value !== null) {
            throw new \InvalidArgumentException('Значение HTML-атрибута должно преобразовываться в строку.');
        }

        parent::offsetSet($key, (string) $value);
    }

    public function __toString(): string
    {
        $attributes = [];
        foreach ($this as $name => $value) {
            $escapedName = \htmlspecialchars(
                (string) $name,
                \ENT_QUOTES | \ENT_SUBSTITUTE | \ENT_HTML5,
                'UTF-8',
                false
            );
            $escapedValue = \htmlspecialchars(
                (string) $value,
                \ENT_QUOTES | \ENT_SUBSTITUTE | \ENT_HTML5,
                'UTF-8',
                false
            );
            $attributes[] = $escapedName.'="'.$escapedValue.'"';
        }

        return \implode(' ', $attributes);
    }
}
