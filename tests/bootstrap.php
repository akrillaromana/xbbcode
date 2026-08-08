<?php

declare(strict_types=1);

$autoload = __DIR__.'/../vendor/autoload.php';
if (is_file($autoload)) {
    require $autoload;
    return;
}

$configuredRoot = getenv('AKRILLAROMANA_GESHI_ROOT');
$candidates = array_values(array_filter([
    is_string($configuredRoot) && $configuredRoot !== '' ? $configuredRoot : null,
    dirname(__DIR__, 2).'/geshi-1.0',
    dirname(__DIR__, 2).'/geshi',
    dirname(__DIR__, 2).'/akrillaromana-geshi-1.1.0',
], static fn (mixed $path): bool => is_string($path) && $path !== ''));

$geshiRoot = null;
foreach ($candidates as $candidate) {
    if (is_file($candidate.'/src/Geshi.php') && is_file($candidate.'/src/legacy.php')) {
        $geshiRoot = $candidate;
        break;
    }
}

if ($geshiRoot === null) {
    throw new RuntimeException(
        'Не найден пакет akrillaromana/geshi. Установите зависимости Composer '
        .'либо укажите каталог через AKRILLAROMANA_GESHI_ROOT.'
    );
}

require_once $geshiRoot.'/src/Geshi.php';
require_once $geshiRoot.'/src/legacy.php';

spl_autoload_register(static function (string $class): void {
    $prefix = 'akrillaromana\\xbbcode\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = __DIR__.'/../src/'.str_replace('\\', '/', $relative).'.php';
    if (is_file($file)) {
        require_once $file;
    }
});
