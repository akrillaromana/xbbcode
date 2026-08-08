# iteration-004 — стабильный bootstrap CI

Дата: 2026-08-07.

## Исправлено

- Pull Request CI явно реагирует на `opened`, `synchronize` и `reopened`.
- Удалён повторный запуск полной матрицы по тегам.
- `push` оставлен только для `master`.
- Публикационный комплект гарантирует наличие PR workflow в основной ветке до обновления Pull Request.
- Ожидание CI отслеживает фактический workflow run по событию, ветке и `headSha`, а не только Check Runs одного commit endpoint.
- После слияния отдельно проверяется `push`-run на `master`; тег и Release создаются только после его успеха.
