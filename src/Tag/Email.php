<?php

declare(strict_types=1);

namespace akrillaromana\xbbcode\Tag;

/**
 * Обработчик тега [email].
 */
class Email extends A
{
    protected function getHref(): string
    {
        $address = '';
        foreach (['email', 'mail'] as $attributeName) {
            $candidate = \trim((string) ($this->attributes[$attributeName] ?? ''));
            if ($candidate !== '') {
                $address = $candidate;
                break;
            }
        }
        if ($address === '') {
            $address = \trim($this->getTreeText());
        }

        if (!\filter_var($address, \FILTER_VALIDATE_EMAIL)) {
            return '';
        }

        return 'mailto:'.$address;
    }
}
