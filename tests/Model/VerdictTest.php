<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Model\DkimVerdict;
use Bangpound\Ses\Model\DmarcVerdict;
use Bangpound\Ses\Model\SpamVerdict;
use Bangpound\Ses\Model\SpfVerdict;
use Bangpound\Ses\Model\Verdict;
use Bangpound\Ses\Model\Verdicts;
use Bangpound\Ses\Model\VirusVerdict;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Verdict::class)]
#[CoversClass(DkimVerdict::class)]
#[CoversClass(DmarcVerdict::class)]
#[CoversClass(SpamVerdict::class)]
#[CoversClass(SpfVerdict::class)]
#[CoversClass(VirusVerdict::class)]
#[UsesClass(InvalidPayloadException::class)]
#[UsesClass(\Bangpound\Ses\Payload::class)]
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

    /**
     * @param class-string<Verdict> $class
     */
    #[DataProvider('verdictClasses')]
    public function testFromArrayBuildsConcreteVerdictFromStatus(string $class): void
    {
        $verdict = $class::fromArray(['status' => 'GRAY']);

        self::assertInstanceOf($class, $verdict);
        self::assertSame(Verdicts::GRAY, $verdict->status);
    }

    /**
     * @param class-string<Verdict> $class
     */
    #[DataProvider('verdictClasses')]
    public function testFromArrayRejectsUnknownStatus(string $class): void
    {
        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('status');

        $class::fromArray(['status' => 'MAYBE']);
    }

    public function testFromArrayDoesNotEchoUntrustedStatusInMessage(): void
    {
        try {
            DkimVerdict::fromArray(['status' => "x\n[CRITICAL] forged"]);
            self::fail('Expected InvalidPayloadException.');
        } catch (InvalidPayloadException $e) {
            self::assertStringNotContainsString('forged', $e->getMessage());
            self::assertStringNotContainsString("\n", $e->getMessage());
            self::assertStringContainsString('PASS, FAIL, GRAY, PROCESSING_FAILED', $e->getMessage());
        }
    }

    public function testFromArrayRequiresStatus(): void
    {
        $this->expectException(InvalidPayloadException::class);

        DkimVerdict::fromArray([]);
    }
}
