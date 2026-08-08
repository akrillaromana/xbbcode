# Переход на akrillaromana/xbbcode 3.0

## Требования

- PHP 8.2+;
- Composer 2;
- тег `v1.1.0` репозитория `akrillaromana/geshi-1.0`;
- тег `v3.0.0` репозитория `akrillaromana/xbbcode`.

## Замена зависимости

Команды выполняются в вашем каталоге с корневым `composer.json`:

```bat
cd /d C:\www\domains\backend\vendor

composer config repositories.akrillaromana-geshi vcs https://github.com/akrillaromana/geshi-1.0
composer config repositories.akrillaromana-xbbcode vcs https://github.com/akrillaromana/xbbcode

composer remove gemorroj/xbbcode --no-update
composer remove geshi/geshi --no-update
composer require akrillaromana/xbbcode:^3.0 -W

composer show akrillaromana/xbbcode
composer show akrillaromana/geshi
composer audit
```

Команду удаления `geshi/geshi` выполняйте только при наличии прямого корневого требования. Транзитивная зависимость удалится вместе с `gemorroj/xbbcode`.

## Пространство имён

Было:

```php
use Xbbcode\Xbbcode;
```

Стало:

```php
use akrillaromana\xbbcode\Xbbcode;
```

Для обработчиков тегов используется `akrillaromana\xbbcode\Tag\...`.

## Изменения HTML

- спойлер использует `details` и `summary`;
- YouTube использует `youtube-nocookie.com`;
- изображения получают ленивую загрузку;
- внешние ссылки получают защитный `rel`;
- опасные или повреждённые URL больше не создают активный HTML-элемент;
- Unicode-компоненты URL нормализуются в UTF-8 percent-encoding без платформенной зависимости `parse_url()`;
- подсветка использует CSS-классы `geshi-*`.

Обновите CSS из `src/resources/style.css` и ожидаемые HTML-значения тестов приложения.

## Поиск старых ссылок

```bat
findstr /S /N /I /C:"Xbbcode\" *.php
findstr /S /N /I /C:"gemorroj/xbbcode" composer.json composer.lock
findstr /S /N /I /C:"geshi/geshi" composer.json composer.lock
```
