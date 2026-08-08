<?php

/******************************************************************************
 *                                                                            *
 *   Copyright (C) 2006-2007  Dmitriy Skorobogatov  dima@pc.uz                *
 *                                                                            *
 *   This program is free software; you can redistribute it and/or modify     *
 *   it under the terms of the GNU General Public License as published by     *
 *   the Free Software Foundation; either version 2 of the License, or        *
 *   (at your option) any later version.                                      *
 *                                                                            *
 *   This program is distributed in the hope that it will be useful,          *
 *   but WITHOUT ANY WARRANTY; without even the implied warranty of           *
 *   MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the            *
 *   GNU General Public License for more details.                             *
 *                                                                            *
 *   You should have received a copy of the GNU General Public License        *
 *   along with this program; if not, write to the Free Software              *
 *   Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA 02110-1301 USA *
 *                                                                            *
 ******************************************************************************/

namespace akrillaromana\xbbcode\Tag;

use akrillaromana\xbbcode\Attributes;

/**
 * Class Ol
 * Класс для тегов [ol].
 */
class Ol extends TagAbstract
{
    public const BEHAVIOUR = 'ul';

    protected function getAttributes(): Attributes
    {
        $attr = new Attributes();

        foreach (['start', 'ol', '*'] as $attributeName) {
            if (isset($this->attributes[$attributeName])) {
                $start = (string) $this->attributes[$attributeName];
                if ($this->isValidIntegerRange($start, -2147483648, 2147483647)) {
                    $attr->set('start', $start);
                }
                break;
            }
        }

        if (isset($this->attributes['type'])) {
            if ($this->isValidOlType($this->attributes['type'])) {
                $attr->set('type', $this->attributes['type']);
            }
        }

        return $attr;
    }

    /**
     * Return html code.
     */
    public function __toString(): string
    {
        return '<ol '.$this->getAttributes().'>'.$this->getBody().'</ol>';
    }
}
