<?php

declare(strict_types=1);

require __DIR__.'/bootstrap.php';

use akrillaromana\xbbcode\Xbbcode;

set_error_handler(static function (int $severity, string $message, string $file, int $line): never {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

try {
    $parser = new Xbbcode();
    $parser->setAutoLinks(true);

    $links = [];
    for ($index = 0; $index < 2000; ++$index) {
        $links[] = 'https://example.com/path/'.$index.'?x='.$index.'&y=test';
    }
    $parser->parse(implode(' ', $links));
    if (substr_count($parser->getHtml(), '<a href=') !== 2000) {
        throw new RuntimeException('Не все 2000 автоматических ссылок были преобразованы.');
    }

    foreach ([100, 500, 1000, 2000] as $depth) {
        $nested = new Xbbcode();
        $nested->parse(str_repeat('[b]', $depth).'содержимое'.str_repeat('[/b]', $depth));
        if (!str_contains($nested->getHtml(), 'содержимое')) {
            throw new RuntimeException('Потеря содержимого на глубине вложенности '.$depth.'.');
        }
    }

    $invalidUtf8 = new Xbbcode();
    $invalidUtf8->parse("До \xC3\x28 после");
    $invalidUtf8->getHtml();

    mt_srand(20260805);
    $alphabet = "[]=/\"'<>:;!?@#%&()abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789 \n\t";
    $alphabetLength = strlen($alphabet);

    for ($case = 0; $case < 5000; ++$case) {
        $length = mt_rand(0, 300);
        $input = '';
        for ($index = 0; $index < $length; ++$index) {
            $input .= $alphabet[mt_rand(0, $alphabetLength - 1)];
        }

        $fuzz = new Xbbcode();
        $fuzz->setAutoLinks(($case % 2) === 0);
        $fuzz->parse($input);
        $fuzz->getHtml();
    }
} finally {
    restore_error_handler();
}

echo "Стресс-проверки akrillaromana/xbbcode пройдены: 2000 ссылок, глубина 2000, 5000 входов.\n";
