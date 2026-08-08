# Итерация 005 — одинаковая нормализация Unicode URL на macOS

Дата: 2026-08-08.

## Исходный дефект

Pull Request CI `akrillaromana/xbbcode` прошёл на Ubuntu PHP 8.2–8.5 и Windows PHP 8.2/8.5, но упал на macOS PHP 8.5 в двух исторических тестах `ATest`.

Вместо ожидаемого fragment:

```text
#%D0%BF%D1%80%D0%B8%D0%B2%D0%B5%D1%82
```

macOS формировал:

```text
#%D0%BF%D1_%D0%B8%D0%B2%D0%B5%D1_
```

Повреждались continuation bytes `0x80` и `0x82` UTF-8 последовательностей кириллических символов.

## Причина

`TagAbstract::parseUrl()` передавал исходную строку с сырыми UTF-8 bytes непосредственно в `parse_url()`. На проверенном macOS runner это приводило к платформенно отличающейся обработке отдельных high-bit bytes ещё на этапе разбиения URL на компоненты.

После этого `rawurlencode(rawurldecode(...))` уже кодировал повреждённое значение, поэтому исправить результат на позднем этапе было невозможно.

## Исправление

Перед `parse_url()` только bytes `0x80..0xFF` переводятся в `%HH`. ASCII-разделители URL (`:`, `/`, `?`, `#`, `@`) не меняются, поэтому структурный разбор остаётся корректным.

Для host после `parse_url()` обратно декодируются только percent-encoded bytes >= `0x80`. ASCII escapes намеренно не раскрываются, поэтому `%2F`, `%40`, `%2E` и другие последовательности не могут изменить структуру host.

Path, query и fragment проходят существующую канонизацию `rawurldecode()` + `rawurlencode()` и получают одинаковый UTF-8 percent-encoding на всех ОС.

## Регрессии

В `tests/Tag/ATest.php` добавлены проверки:

- Unicode одновременно в path, query и fragment;
- percent-encoded ASCII separator в host не декодируется и не превращается в допустимый host.

Исторический набор увеличился с 47 до 49 тестов.

## Локальная проверка после исправления

На доступном Linux/PHP 8.4.23 выполнено:

```text
php tests/run.php
Все 53 автономных проверок akrillaromana/xbbcode пройдены.

php tests/run-legacy-suite.php
Пройдено исторических тестов: 49.

php -d memory_limit=512M tests/stress.php
Стресс-проверки akrillaromana/xbbcode пройдены: 2000 ссылок, глубина 2000, 5000 входов.

php tests/lint.php
Синтаксис PHP-файлов akrillaromana/xbbcode проверен.
```

Полный Composer/PHPUnit matrix должен быть повторно подтверждён GitHub Actions после следующей отправки branch.
