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
use akrillaromana\xbbcode\Xbbcode;

abstract class TagAbstract extends Xbbcode implements \Stringable
{
    /**
     * Задаёт возможность наличия у последнего атрибута у тега значений без необходимости наличия кавычек для значений с пробелами.
     * Пример: [altfont=Comic Sans MS]sometext[/altfont] или [altfont size="22" font=Comic Sans MS]sometext[/altfont]
     * По умолчанию выключено.
     */
    public const ONE_ATTRIBUTE = false;
    /**
     * Модель поведения тега (в плане вложенности), которому сопоставлен экземпляр данного класса.
     * Модели поведения могут быть следующими:
     * 'a'       - ссылки, якоря
     * 'caption' - заголовки таблиц
     * 'code'    - линейные контейнеры кода
     * 'div'     - блочные элементы
     * 'hr'      - горизонтальные линии
     * 'img'     - картинки
     * 'li'      - элементы списков
     * 'p'       - блочные элементы типа абзацев и заголовков
     * 'pre'     - блочные контейнеры кода
     * 'span'    - линейные элементы
     * 'table'   - таблицы
     * 'td'      - ячейки таблиц
     * 'tr'      - строки таблиц
     * 'ul'      - списки
     * Конкретное содержание в понятие "модель поведения" вкладывается настройками.
     */
    public const BEHAVIOUR = 'div';
    /**
     * Число разрывов строк, которые должны быть проигнорированы перед тегом
     */
    public const BR_LEFT = 0;
    /**
     * Число разрывов строк, которые должны быть проигнорированы после тега.
     */
    public const BR_RIGHT = 0;

    /**
     * Указывает на одиночные тэги типа [br] или [hr].
     */
    public const IS_CLOSE = false;

    /**
     * Массив значений атрибутов тега, которому сопоставлен экземпляр класса.
     * Пуст, если экземпляр не сопоставлен никакому тегу.
     */
    protected array $attributes = [];

    /**
     * Конструктор
     */
    public function __construct()
    {
        // не вызываем родительский конструктор
    }

    /**
     * @return string HTML code
     */
    abstract public function __toString(): string;

    /**
     * @return Attributes Tag attributes
     */
    abstract protected function getAttributes(): Attributes;

    public function setAttributes(array $attributes): void
    {
        $this->attributes = $attributes;
    }

    protected function cleanTreeText(): void
    {
        foreach ($this->getTree() as $key => $item) {
            if ('text' === $item['type']) {
                unset($this->tree[$key]);
            }
        }
    }

    protected function getTreeText(): string
    {
        $text = '';
        foreach ($this->getTree() as $val) {
            if ('text' === $val['type']) {
                $text .= $val['str'];
            }
        }

        return $text;
    }

    protected function getBody(): string
    {
        if (\in_array(static::BEHAVIOUR, ['table', 'tr', 'ul'], true)) {
            $this->cleanTreeText();
        }

        return $this->getHtml($this->getTree());
    }

    /**
     * Нормализует URL и блокирует опасные схемы.
     *
     * Относительные URL, якоря и protocol-relative URL разрешены.
     *
     * @param list<string> $allowedSchemes
     */
    protected function parseUrl(string $url, array $allowedSchemes = ['http', 'https']): string
    {
        $url = \trim($url);
        if ($url === '' || \str_contains($url, '\\') || \preg_match('/[\x00-\x1F\x7F]/', $url)) {
            return '';
        }

        // parse_url() имеет платформенно-зависимое поведение для некоторых
        // байтов UTF-8: на macOS отдельные continuation bytes могут быть
        // заменены на "_" ещё до возврата компонентов URL. Перед разбором
        // переводим только сырые non-ASCII bytes в percent-encoding. Это не
        // меняет ASCII-разделители URL и сохраняет исходные UTF-8 данные.
        $urlForParsing = \preg_replace_callback(
            '/[\x80-\xFF]/',
            static fn (array $match): string => \sprintf('%%%02X', \ord($match[0])),
            $url
        );
        if ($urlForParsing === null) {
            return '';
        }

        $parse = \parse_url($urlForParsing);
        if ($parse === false) {
            return '';
        }

        if (isset($parse['scheme'])) {
            $scheme = \strtolower($parse['scheme']);
            if (!\in_array($scheme, $allowedSchemes, true)) {
                return '';
            }
            $parse['scheme'] = $scheme;

            if (\in_array($scheme, ['http', 'https'], true) && !isset($parse['host'])) {
                return '';
            }
        } elseif (\str_starts_with($url, '//') && !isset($parse['host'])) {
            return '';
        }

        // Учётные данные внутри пользовательской ссылки затрудняют визуальную
        // проверку фактического узла и регулярно используются в фишинговых URL.
        if (isset($parse['user']) || isset($parse['pass'])) {
            return '';
        }

        if (isset($parse['port']) && ($parse['port'] < 1 || $parse['port'] > 65535)) {
            return '';
        }

        $out = '';
        if (isset($parse['scheme'])) {
            $out .= $parse['scheme'].'://';
        } elseif (\str_starts_with($url, '//')) {
            $out .= '//';
        }

        if (isset($parse['host'])) {
            // Декодируем только percent-encoded bytes >= 0x80. ASCII escapes
            // намеренно не раскрываются, чтобы %2F, %40, %2E и подобные
            // последовательности не могли изменить структуру host.
            $host = \preg_replace_callback(
                '/%([89A-Fa-f][0-9A-Fa-f])/',
                static fn (array $match): string => \chr((int) \hexdec($match[1])),
                $parse['host']
            );
            if ($host === null) {
                return '';
            }

            $host = $this->normalizeHost($host);
            if ($host === '') {
                return '';
            }
            $out .= $host;
        }

        if (isset($parse['port'])) {
            $out .= ':'.$parse['port'];
        }

        if (isset($parse['path'])) {
            $segments = \explode('/', $parse['path']);
            $segments = \array_map(
                static fn (string $segment): string => \rawurlencode(\rawurldecode($segment)),
                $segments
            );
            $out .= \implode('/', $segments);
        }

        if (isset($parse['query'])) {
            $out .= '?'.$this->normalizeQuery($parse['query']);
        }

        if (isset($parse['fragment'])) {
            $out .= '#'.\rawurlencode(\rawurldecode($parse['fragment']));
        }

        return $out;
    }

    protected function isAllowedHost(string $host, array $allowedHosts): bool
    {
        $host = \strtolower(\trim($host, '.'));
        foreach ($allowedHosts as $allowedHost) {
            $allowedHost = \strtolower(\trim($allowedHost, '.'));
            if ($host === $allowedHost || \str_ends_with($host, '.'.$allowedHost)) {
                return true;
            }
        }

        return false;
    }

    private function normalizeHost(string $host): string
    {
        $host = \strtolower(\trim($host));
        if ($host === '') {
            return '';
        }

        $unwrappedHost = \trim($host, '[]');
        if (\filter_var($unwrappedHost, \FILTER_VALIDATE_IP, \FILTER_FLAG_IPV6)) {
            return '['.$unwrappedHost.']';
        }

        if (\filter_var($host, \FILTER_VALIDATE_IP, \FILTER_FLAG_IPV4)) {
            return $host;
        }

        if (\function_exists('idn_to_ascii')) {
            $asciiHost = \idn_to_ascii($host, \IDNA_DEFAULT, \INTL_IDNA_VARIANT_UTS46);
            if ($asciiHost !== false) {
                $host = \strtolower($asciiHost);
            }
        }

        return \preg_match('/^(?=.{1,253}\z)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?)(?:\.(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?))*\.?\z/D', $host)
            ? \rtrim($host, '.')
            : '';
    }

    private function normalizeQuery(string $query): string
    {
        $pairs = [];
        foreach (\preg_split('/[&;]/', $query) ?: [] as $part) {
            if ($part === '') {
                continue;
            }

            [$name, $value] = \array_pad(\explode('=', $part, 2), 2, null);
            $encodedName = \rawurlencode(\rawurldecode($name));
            if ($value === null) {
                $pairs[] = $encodedName;
                continue;
            }
            $pairs[] = $encodedName.'='.\rawurlencode(\rawurldecode($value));
        }

        return \implode('&', $pairs);
    }

    protected function isValidSize(string $size): bool
    {
        if (!\preg_match('/^([0-9]+)(px|%)?$/i', $size, $match)) {
            return false;
        }

        $number = (int) $match[1];
        $unit = \strtolower($match[2] ?? '');

        return $number > 0 && ($unit === '%' ? $number <= 100 : $number <= 10000);
    }

    protected function isValidNumber(string $number): bool
    {
        return (bool) \preg_match('/^[0-9]+$/', $number);
    }

    protected function isValidIntegerRange(string $number, int $minimum, int $maximum): bool
    {
        if (!\preg_match('/^-?[0-9]+$/D', $number)) {
            return false;
        }

        $validated = \filter_var(
            $number,
            \FILTER_VALIDATE_INT,
            ['options' => ['min_range' => $minimum, 'max_range' => $maximum]]
        );

        return $validated !== false;
    }

    protected function isValidFontSize(string $size): bool
    {
        return (bool) \preg_match('/^(?:\+|-)?(?:1|2|3|4|5|6|7){1}$/', $size);
    }

    protected function isValidAlign(string $align): bool
    {
        return \in_array(\strtolower($align), ['left', 'right', 'center', 'justify'], true);
    }

    protected function isValidValign(string $valign): bool
    {
        return \in_array(\strtolower($valign), ['top', 'middle', 'bottom', 'baseline'], true);
    }

    protected function isValidUlType(string $ulType): bool
    {
        return \in_array(\strtolower($ulType), ['disc', 'circle', 'square'], true);
    }

    protected function isValidOlType(string $olType): bool
    {
        return \in_array($olType, ['1', 'a', 'A', 'i', 'I'], true);
    }

    protected function isValidTarget(string $target): bool
    {
        return \in_array(\strtolower($target), ['_blank', '_self', '_parent', '_top'], true)
            || (bool) \preg_match('/^[^\W_]\w+$/D', $target);
    }

    protected function escapeHtml(string $value, int $flags = \ENT_QUOTES): string
    {
        return \htmlspecialchars(
            $value,
            $flags | \ENT_SUBSTITUTE | \ENT_HTML5,
            'UTF-8',
            false
        );
    }
}
