# akrillaromana/xbbcode

Исправленный BBCode-парсер для PHP 8.2 и новее.

- пакет Composer: `akrillaromana/xbbcode`;
- пространство имён: `akrillaromana\xbbcode`;
- основной класс: `akrillaromana\xbbcode\Xbbcode`;
- подсветка синтаксиса: `akrillaromana/geshi:^1.1`;
- стабильный тег поставки: `v3.0.0`.

## Установка из GitHub

Сначала публикуется `akrillaromana/geshi-1.0` с тегом `v1.1.0`, затем `akrillaromana/xbbcode` с тегом `v3.0.0`.

```bat
composer config repositories.akrillaromana-geshi vcs https://github.com/akrillaromana/geshi-1.0
composer config repositories.akrillaromana-xbbcode vcs https://github.com/akrillaromana/xbbcode
composer require akrillaromana/xbbcode:^3.0 -W
```

## Использование

```php
<?php

declare(strict_types=1);

use akrillaromana\xbbcode\Xbbcode;

$parser = new Xbbcode();
$parser->parse('Это [b]пример[/b] и [url=https://example.org]ссылка[/url].');

$html = $parser->getHtml();
```

URL с Unicode-компонентами нормализуются детерминированно. Например, кириллица
в path, query и fragment переводится в UTF-8 percent-encoding одинаково на
Linux, Windows и macOS.

Разрешение только выбранных тегов:

```php
$parser = new Xbbcode('', ['b', 'i', 'url']);
```

Пустой массив запрещает все BBCode-теги:

```php
$parser = new Xbbcode('', []);
```

## Подсветка кода

```php
$parser = new Xbbcode();
$parser->setKeywordLinks(true);
$parser->parse('[php num="10" extra="2"]echo "Привет";[/php]');

echo $parser->getHtml();
```

Подключите `src/resources/style.css`.

## Семантическое дерево

Внешнее дерево может передавать имя тега только в поле `name`; дублировать его в `attributes` не требуется:

```php
$parser->parse([
    [
        'type' => 'item',
        'name' => 'b',
        'attributes' => [],
        'val' => [
            ['type' => 'text', 'str' => 'текст'],
        ],
    ],
]);
```

Повреждённая структура отклоняется `InvalidArgumentException` до генерации HTML.

## Переход со старого пакета

Подробная последовательность находится в `MIGRATION.md`. Основная замена:

```php
use Xbbcode\Xbbcode;
```

на:

```php
use akrillaromana\xbbcode\Xbbcode;
```

## Проверки

```bat
composer validate --strict
composer update --with-all-dependencies --prefer-dist
composer audit
composer test
composer lint
```

Без Composer:

```bat
php tests\run.php
php tests\run-legacy-suite.php
php -d memory_limit=512M tests\stress.php
php tests\lint.php
```

Подробные отчёты: `docs/reports/iteration-002.md` и
`docs/reports/iteration-005.md`.
