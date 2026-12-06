<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversNothing]
final class ReadonlyModelsTest extends TestCase
{
    /**
     * Every class in src/Model, so new models are checked automatically.
     *
     * @return iterable<string, array{class-string}>
     */
    public static function modelClasses(): iterable
    {
        foreach (glob(__DIR__.'/../../src/Model/*.php') ?: [] as $file) {
            $class = 'Bangpound\\Ses\\Model\\'.basename($file, '.php');
            if (!class_exists($class) || enum_exists($class)) {
                continue; // enums are implicitly immutable and cannot be readonly classes
            }
            yield $class => [$class];
        }
    }

    public function testFindsModelClasses(): void
    {
        self::assertGreaterThan(20, iterator_count(self::modelClasses()));
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('modelClasses')]
    public function testModelIsReadonlyClass(string $class): void
    {
        self::assertTrue((new \ReflectionClass($class))->isReadOnly(), $class.' should be a readonly class');
    }
}
