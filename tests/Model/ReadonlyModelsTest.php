<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Model\CommonHeaders;
use Bangpound\Ses\Model\DkimVerdict;
use Bangpound\Ses\Model\DmarcVerdict;
use Bangpound\Ses\Model\Mail;
use Bangpound\Ses\Model\Receipt;
use Bangpound\Ses\Model\Send;
use Bangpound\Ses\Model\SpamVerdict;
use Bangpound\Ses\Model\SpfVerdict;
use Bangpound\Ses\Model\Verdict;
use Bangpound\Ses\Model\VirusVerdict;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversNothing]
final class ReadonlyModelsTest extends TestCase
{
    /**
     * @return iterable<string, array{class-string}>
     */
    public static function modelClasses(): iterable
    {
        foreach ([
            CommonHeaders::class,
            DkimVerdict::class,
            DmarcVerdict::class,
            Mail::class,
            Receipt::class,
            Send::class,
            SpamVerdict::class,
            SpfVerdict::class,
            Verdict::class,
            VirusVerdict::class,
        ] as $class) {
            yield $class => [$class];
        }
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
