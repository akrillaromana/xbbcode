<?php

declare(strict_types=1);

require __DIR__.'/bootstrap.php';

use akrillaromana\xbbcode\Attributes;
use akrillaromana\xbbcode\Xbbcode;

$failures = [];
$checks = 0;

$assert = static function (bool $condition, string $message) use (&$failures, &$checks): void {
    ++$checks;
    if (!$condition) {
        $failures[] = $message;
    }
};

$parse = static function (string $input, ?array $allowed = null): string {
    $parser = new Xbbcode('', $allowed);
    $parser->parse($input);

    return $parser->getHtml();
};

set_error_handler(static function (int $severity, string $message, string $file, int $line): never {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

try {
    $assert(class_exists(Xbbcode::class), 'Основной класс нового пространства имён должен загружаться.');

    $basic = $parse('Это [b]жирный[/b] текст.');
    $assert(str_contains($basic, '<strong class="bb">жирный</strong>'), 'Базовый тег [b] должен работать.');

    $unknown = $parse('До [unknown foo="bar"]текст[/unknown] после');
    $assert(str_contains($unknown, '[unknown foo="bar"]'), 'Неизвестный тег должен сохраняться как безопасный текст.');
    $assert(!str_contains($unknown, '<unknown'), 'Неизвестный тег не должен становиться HTML-тегом.');

    $badUrl = $parse('[url=javascript:alert(1)]опасно[/url]');
    $assert(!str_contains(strtolower($badUrl), 'javascript:'), 'Схема javascript должна блокироваться.');
    $assert(!str_contains(strtolower($badUrl), 'onclick='), 'Парсер не должен генерировать обработчики событий.');
    $assert(!str_contains($badUrl, '<a '), 'При недопустимом URL не должен формироваться пустой элемент ссылки.');

    $credentialUrl = $parse('[url=https://user:pass@example.org/path]ссылка[/url]');
    $assert(!str_contains($credentialUrl, '<a '), 'URL со встроенными учётными данными должен блокироваться.');

    $backslashUrl = $parse('[url=https://example.org\\@evil.example/path]ссылка[/url]');
    $assert(!str_contains($backslashUrl, '<a '), 'URL с обратной косой чертой не должен менять фактический узел назначения.');

    $badImage = $parse('[img]data:text/html,<script>alert(1)</script>[/img]');
    $assert(!str_contains(strtolower($badImage), 'src="data:'), 'Схема data должна блокироваться для изображений.');
    $assert(!str_contains(strtolower($badImage), '<script>'), 'Содержимое изображения не должно превращаться в script.');
    $assert(!str_contains($badImage, '<img '), 'При недопустимом адресе изображения не должен формироваться пустой img.');

    $badEmail = $parse('[email]user@example.org%0Abcc=other@example.org[/email]');
    $assert(!str_contains($badEmail, 'mailto:'), 'Почтовый адрес с закодированным переносом строки должен блокироваться.');

    $escapedAttribute = $parse('[abbr title="&quot; onmouseover=&quot;alert(1)"]API[/abbr]');
    $assert(!str_contains(strtolower($escapedAttribute), ' onmouseover='), 'Значение атрибута не должно внедрять новый HTML-атрибут.');

    $spoiler = $parse('[spoiler]<script>alert(1)</script>[/spoiler]');
    $assert(str_contains($spoiler, '<details class="bb bb_spoiler">'), 'Спойлер должен использовать нативный элемент details.');
    $assert(!str_contains($spoiler, '<script>'), 'Содержимое спойлера должно экранироваться.');
    $assert(!str_contains(strtolower($spoiler), 'onclick='), 'Спойлер не должен содержать встроенный JavaScript.');

    $code = $parse('[php]echo "<script>alert(1)</script>";[/php]');
    $assert(!str_contains($code, '<script>'), 'Блок кода должен экранировать HTML.');
    $assert(str_contains($code, '&lt;script&gt;'), 'Экранированный исходный код должен сохраняться.');

    $parser = new Xbbcode();
    $parser->parse('[php num="10"]echo 1;[/php]');
    $numbered = $parser->getHtml();
    $parser->parse('[php]echo 2;[/php]');
    $plain = $parser->getHtml();
    $assert(str_contains($numbered, 'data-line="10"'), 'Нумерация строк должна учитывать начальный номер.');
    $assert(!str_contains($plain, 'data-line='), 'Настройки предыдущего блока кода не должны протекать в следующий разбор.');

    $invalidNumbering = $parse('[php num="не число"]echo 3;[/php]');
    $assert(!str_contains($invalidNumbering, 'data-line='), 'Некорректный num не должен незаметно включать нумерацию с первой строки.');

    $noneAllowed = $parse('[b]текст[/b]', []);
    $assert(str_contains($noneAllowed, '[b]текст[/b]'), 'Пустой список разрешённых тегов должен запрещать все BBCode-теги.');
    $assert(!str_contains($noneAllowed, '<strong'), 'При пустом списке разрешённых тегов HTML-тег не должен формироваться.');

    $video = $parse('[youtube]https://evil.example/watch?v=qH5IQbpu9NU[/youtube]');
    $assert(!str_contains($video, 'src="https://evil.example'), 'Видеотег должен блокировать неподдерживаемый узел.');
    $assert(!str_contains($video, 'youtube-nocookie.com/embed'), 'Для неподдерживаемого узла не должен создаваться встраиваемый адрес.');

    $validVideo = $parse('[youtube]https://youtu.be/qH5IQbpu9NU[/youtube]');
    $assert(str_contains($validVideo, 'https://www.youtube-nocookie.com/embed/qH5IQbpu9NU'), 'Разрешённая ссылка YouTube должна преобразовываться в безопасный адрес.');
    $assert(!str_contains($video, '<iframe '), 'Для недопустимой видеоссылки не должен формироваться пустой iframe.');

    $autoLinks = new Xbbcode();
    $autoLinks->setAutoLinks(true);
    $autoLinks->parse('https://example.com/path javascript://alert.example www.example.org user@example.org');
    $autoLinksHtml = $autoLinks->getHtml();
    $assert(str_contains($autoLinksHtml, 'href="https://example.com/path"'), 'Автоматическая HTTP-ссылка должна формироваться.');
    $assert(str_contains($autoLinksHtml, 'href="https://www.example.org"'), 'Автоматическая ссылка www должна переводиться на HTTPS.');
    $assert(str_contains($autoLinksHtml, 'href="mailto:user@example.org"'), 'Автоматическая ссылка электронной почты должна формироваться.');
    $assert(!str_contains($autoLinksHtml, 'href="javascript:'), 'Автоматические ссылки не должны принимать схему javascript.');
    $assert(str_contains($autoLinksHtml, 'rel="noopener noreferrer nofollow ugc"'), 'Внешние автоматические ссылки должны получать защитный rel.');

    $autoLinks->parse('https://example.com/:)');
    $protectedLink = $autoLinks->getHtml();
    $assert(substr_count($protectedLink, '<a ') === 1, 'Ссылка со смайлом не должна повреждать сформированный HTML.');
    $assert(!str_contains($protectedLink, '<a href="https://example.com/<img'), 'Смайлы не должны подставляться внутрь атрибута href.');

    $autoLinks->parse('Ссылка: "https://example.com/path".');
    $quotedLink = $autoLinks->getHtml();
    $assert(str_contains($quotedLink, 'href="https://example.com/path"'), 'Кавычка и точка после URL не должны входить в href.');
    $assert(!str_contains($quotedLink, 'href="https://example.com/path&quot;'), 'HTML-сущность закрывающей кавычки не должна попадать в href.');

    $customMnemonics = new Xbbcode();
    $customMnemonics->setAutoLinks(true)->setMnemonic('_', '<span class="custom">_</span>');
    $customMnemonics->parse('https://example.com/path_with_underscore');
    $customMnemonicHtml = $customMnemonics->getHtml();
    $assert(substr_count($customMnemonicHtml, '<a ') === 1, 'Произвольная мнемоника не должна повреждать служебный токен автоссылки.');

    $smileParser = new Xbbcode();
    $smileParser->setSmiles([':new:' => ['name' => 'new.gif', 'title' => 'Новый']]);
    $smileParser->parse(':) :new:');
    $smileHtml = $smileParser->getHtml();
    $assert(str_contains($smileHtml, ':)'), 'После замены набора смайлов старые автоматически созданные мнемоники должны удаляться.');
    $assert(str_contains($smileHtml, 'new.gif'), 'Новый набор смайлов должен применяться.');

    $customSmileOverride = new Xbbcode();
    $customSmileOverride->setMnemonic(':)', '<span class="custom-smile">свой</span>');
    $customSmileOverride->setEnableSmiles(false);
    $customSmileOverride->parse(':)');
    $assert(
        str_contains($customSmileOverride->getHtml(), 'custom-smile'),
        'Явно заданная мнемоника не должна удаляться как автоматически созданный смайл.'
    );

    $invalidMnemonicsRejected = false;
    try {
        (new Xbbcode())->setMnemonics(['ok' => []]);
    } catch (InvalidArgumentException) {
        $invalidMnemonicsRejected = true;
    }
    $assert($invalidMnemonicsRejected, 'Некорректная карта мнемоник должна отклоняться до начала разбора.');

    $orderedList = $parse('[ol start="-2" type="I"][li]пункт[/li][/ol]');
    $assert(str_contains($orderedList, 'start="-2"'), 'Атрибут start упорядоченного списка должен поддерживать допустимое целое значение.');
    $assert(str_contains($orderedList, 'type="I"'), 'Тип упорядоченного списка должен принимать только стандартные значения HTML.');

    $invalidOrderedList = $parse('[ol type="javascript"][li]пункт[/li][/ol]');
    $assert(!str_contains($invalidOrderedList, 'type="javascript"'), 'Произвольное значение type у ol должно отклоняться.');

    $attributes = new Attributes();
    $attributes->set('title', '" onclick="alert(1)');
    $serializedAttributes = (string) $attributes;
    $assert(str_contains($serializedAttributes, '&quot; onclick=&quot;alert(1)'), 'Кавычки в значениях HTML-атрибутов должны экранироваться.');

    $invalidAttributeRejected = false;
    try {
        $attributes->offsetSet('bad name', 'value');
    } catch (InvalidArgumentException) {
        $invalidAttributeRejected = true;
    }
    $assert($invalidAttributeRejected, 'Недопустимое имя HTML-атрибута должно отклоняться.');

    $invalidHandlerRejected = false;
    try {
        (new Xbbcode())->setTagHandler('broken', stdClass::class);
    } catch (InvalidArgumentException) {
        $invalidHandlerRejected = true;
    }
    $assert($invalidHandlerRejected, 'Обработчик, не наследующий TagAbstract, должен отклоняться.');

    $nested = $parse('[b][i]текст[/b][/i]');
    $assert(str_contains($nested, 'текст'), 'Некорректно вложенные теги должны нормализоваться без фатальной ошибки.');

    $arrayParser = new Xbbcode();
    $arrayParser->parse('[b]массив[/b]');
    $tree = $arrayParser->getTree();
    $arrayParser->parse($tree);
    $assert(str_contains($arrayParser->getHtml(), '<strong class="bb">массив</strong>'), 'Повторный разбор семантического дерева должен работать.');

    $canonicalTreeParser = new Xbbcode();
    $canonicalTreeParser->parse([
        [
            'type' => 'item',
            'name' => 'b',
            'attributes' => [],
            'val' => [
                ['type' => 'text', 'str' => 'каноническое дерево'],
            ],
        ],
    ]);
    $assert(
        str_contains($canonicalTreeParser->getHtml(), '<strong class="bb">каноническое дерево</strong>'),
        'Внешнее семантическое дерево не должно дублировать имя тега внутри attributes.'
    );

    $malformedTreeRejected = false;
    try {
        (new Xbbcode())->parse([
            [
                'type' => 'item',
                'name' => 'b',
                'attributes' => 'не массив',
                'val' => [],
            ],
        ]);
    } catch (InvalidArgumentException) {
        $malformedTreeRejected = true;
    }
    $assert($malformedTreeRejected, 'Повреждённое семантическое дерево должно отклоняться предсказуемым исключением.');

    $statistics = $arrayParser->getStatistics();
    $assert(isset($statistics['time_parse'], $statistics['time_html'], $statistics['memory_peak_usage']), 'Статистика должна содержать обязательные показатели.');
} catch (Throwable $exception) {
    $failures[] = 'Необработанное исключение: '.$exception::class.': '.$exception->getMessage();
} finally {
    restore_error_handler();
}

if ($failures !== []) {
    fwrite(STDERR, "ОШИБКИ (".count($failures)."):\n- ".implode("\n- ", $failures)."\n");
    exit(1);
}

echo "Все {$checks} автономных проверок akrillaromana/xbbcode пройдены.\n";
