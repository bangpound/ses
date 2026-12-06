<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Model\DkimVerdict;
use Bangpound\Ses\Model\DmarcVerdict;
use Bangpound\Ses\Model\SpamVerdict;
use Bangpound\Ses\Model\SpfVerdict;
use Bangpound\Ses\Model\Verdict;
use Bangpound\Ses\Model\Verdicts;
use Bangpound\Ses\Model\VirusVerdict;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Verdict::class)]
#[CoversClass(DkimVerdict::class)]
#[CoversClass(DmarcVerdict::class)]
#[CoversClass(SpamVerdict::class)]
#[CoversClass(SpfVerdict::class)]
#[CoversClass(VirusVerdict::class)]
final class VerdictTest extends TestCase
{
    /**
     * @return iterable<string, array{class-string<Verdict>}>
     */
    public static function verdictClasses(): iterable
    {
        yield 'dkim' => [DkimVerdict::class];
        yield 'dmarc' => [DmarcVerdict::class];
        yield 'spam' => [SpamVerdict::class];
        yield 'spf' => [SpfVerdict::class];
        yield 'virus' => [VirusVerdict::class];
    }

    /**
     * @param class-string<Verdict> $class
     */
    #[DataProvider('verdictClasses')]
    public function testWrapsStatusFromSesValue(string $class): void
    {
        $verdict = new $class(Verdicts::from('PROCESSING_FAILED'));

        self::assertSame(Verdicts::PROCESSING_FAILED, $verdict->status);
    }
}
