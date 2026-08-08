<?php

declare(strict_types=1);

$roots = [__DIR__.'/../src', __DIR__];
$failures = [];

foreach ($roots as $root) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($iterator as $file) {
        if (!$file->isFile() || strtolower($file->getExtension()) !== 'php') {
            continue;
        }

        $command = escapeshellarg(PHP_BINARY).' -l '.escapeshellarg($file->getPathname());
        exec($command, $output, $exitCode);

        if ($exitCode !== 0) {
            $failures[] = $file->getPathname()."\n".implode("\n", $output);
        }

        $output = [];
    }
}

if ($failures !== []) {
    fwrite(STDERR, "Ошибки синтаксиса:\n\n".implode("\n\n", $failures)."\n");
    exit(1);
}

echo "Синтаксис PHP-файлов akrillaromana/xbbcode проверен.\n";
