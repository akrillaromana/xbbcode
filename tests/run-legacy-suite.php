<?php

declare(strict_types=1);

namespace PHPUnit\Framework {
    class TestCase
    {
        public static function assertEquals(mixed $expected, mixed $actual): void
        {
            if ($expected != $actual) {
                throw new \RuntimeException(
                    "Ожидалось:\n".var_export($expected, true)."\nПолучено:\n".var_export($actual, true)
                );
            }
        }

        public static function assertSame(mixed $expected, mixed $actual): void
        {
            if ($expected !== $actual) {
                throw new \RuntimeException(
                    "Ожидалось:\n".var_export($expected, true)."\nПолучено:\n".var_export($actual, true)
                );
            }
        }

        public static function assertTrue(bool $condition): void
        {
            if (!$condition) {
                throw new \RuntimeException('Ожидалось истинное значение.');
            }
        }

        public static function assertFalse(bool $condition): void
        {
            if ($condition) {
                throw new \RuntimeException('Ожидалось ложное значение.');
            }
        }
    }
}

namespace {
    require __DIR__.'/bootstrap.php';

    $before = get_declared_classes();
    foreach (glob(__DIR__.'/Tag/*Test.php') ?: [] as $file) {
        require_once $file;
    }
    require_once __DIR__.'/XbbcodeTest.php';

    $classes = array_values(array_diff(get_declared_classes(), $before));
    $failures = [];
    $passed = 0;

    set_error_handler(static function (int $severity, string $message, string $file, int $line): never {
        throw new \ErrorException($message, 0, $severity, $file, $line);
    });

    foreach ($classes as $class) {
        if (!is_subclass_of($class, \PHPUnit\Framework\TestCase::class)) {
            continue;
        }

        $object = new $class();
        $reflection = new \ReflectionClass($class);
        foreach ($reflection->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
            if (!str_starts_with($method->getName(), 'test') || $method->getNumberOfRequiredParameters() > 0) {
                continue;
            }

            try {
                $method->invoke($object);
                ++$passed;
            } catch (\Throwable $exception) {
                $failures[] = $class.'::'.$method->getName()."\n".$exception->getMessage();
            }
        }
    }

    restore_error_handler();

    if ($failures !== []) {
        fwrite(STDERR, "Провалено: ".count($failures)."\n\n".implode("\n\n", $failures)."\n");
        exit(1);
    }

    echo "Пройдено исторических тестов: {$passed}.\n";
}
