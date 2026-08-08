# Подробный промт для продолжения разработки akrillaromana/xbbcode

Продолжай разработку и публикацию `https://github.com/akrillaromana/xbbcode` после подготовленной версии `v3.0.0`.

## Неизменяемая идентичность

- Composer package: `akrillaromana/xbbcode`.
- Namespace: `akrillaromana\xbbcode`.
- Основной класс: `akrillaromana\xbbcode\Xbbcode`.
- Канонический файл: `src/Xbbcode.php`.
- PHP: 8.2+.
- Syntax highlighter dependency: `akrillaromana/geshi:^1.1`.
- Старые `gemorroj/xbbcode`, `geshi/geshi` и namespace `Xbbcode\` не возвращать.
- Legacy alias `Xbbcode\Xbbcode` пользователь не хочет.

## Уже реализованные обязательные исправления

Не откатывать:

- typed/validated Attributes;
- safe HTML escaping UTF-8;
- strict tag-handler validation;
- parse state reset;
- malformed external tree rejection;
- safe URL normalization;
- блокировку `javascript:`/`data:`/credentials/backslash ambiguity;
- безопасные external-link rel attributes;
- Email/Img/Youtube/Rutube/VK validation;
- `<details><summary>` spoiler без inline JS;
- новый Code handler через `akrillaromana\geshi\Geshi` без state leakage;
- безопасные autolinks только HTTP/HTTPS/www/email;
- placeholder protection autolinks от smiles/mnemonics;
- линейную обработку тысяч ссылок без огромной PCRE regex;
- empty allowed-tag list semantics;
- strict tree validation;
- ограничения числовых HTML/video attributes.
- platform-independent URL normalization: сырые non-ASCII bytes percent-encode до `parse_url()`, чтобы macOS не повреждал UTF-8 continuation bytes; ASCII percent escapes в host не декодируются.

## Обязательные текущие tests

- 53+ автономных проверок;
- 49 исторических tests;
- stress 2000 links;
- nesting depth 2000;
- 5000 deterministic inputs;
- PHPUnit suite;
- lint;
- Composer audit `--locked`;
- GitHub Actions PHP 8.2–8.5, включая Windows/macOS/Linux.

Не удалять tests ради прохождения CI.

## Последний подтверждённый CI-дефект

PR run `31255678599` для commit `642cfac9ccb0c4ed9a8dc43495596dbd92347c1e` прошёл 7 из 8 jobs. Единственная ошибка была на `macOS, PHP 8.5`: два `ATest` для fragment `#привет` получали `%D1_` вместо `%D1%80` и `%D1_` вместо `%D1%82`.

Причина локализована в передаче сырых UTF-8 bytes напрямую в `parse_url()`. Исправление и две regression-проверки добавлены в iteration-005. Следующий обязательный шаг — отправить обновлённый package через publisher и убедиться, что macOS job теперь green; только после 8/8 PR CI выполнять merge, post-merge CI, tag `v3.0.0` и Release.

## Порядок публикации

xbbcode публикуется только после успешного GeSHi `v1.1.0`, потому что Composer resolution должен увидеть `akrillaromana/geshi:^1.1`.

Publisher использует уже существующую GitHub CLI auth и не должен выполнять `gh auth login`, `gh auth refresh` или `gh auth setup-git`.

На Windows временный clone должен иметь:

- `core.autocrlf=false`;
- `core.ignorecase=false`.

Перед commit проверять exact-case ключевых Git paths минимум:

- `src/Xbbcode.php`;
- `src/Attributes.php`;
- `src/Tag/TagAbstract.php`;
- `src/Tag/VkVideo.php`;
- `src/Tag/Youtube.php`.

Рабочая branch проверяется через Pull Request CI; после merge отдельно проверяется exact `master` commit. Tag `v3.0.0` создаётся только после обеих зелёных стадий.

## Стиль работы

- Полностью читать затрагиваемые файлы перед изменениями.
- PHP arrays только `[]`.
- Документация/отчёты на русском.
- Не добавлять private keys/passwords/tokens.
- Не отключать Composer security blocking.
- После каждого дефекта добавлять regression test.
- После изменения обновлять README, MIGRATION, SECURITY, CHANGELOG, `docs/reports/`, этот prompt и возвращать полный repo-ready ZIP с SHA-256.
