<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Model\Action;
use Bangpound\Ses\Model\Receipt;
use Bangpound\Ses\Model\Verdict;
use Bangpound\Ses\Model\Verdicts;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Receipt::class)]
#[UsesClass(Action::class)]
#[UsesClass(Verdict::class)]
final class ReceiptTest extends TestCase
{
    public function testExposesActionVerdictsAndProcessingDetails(): void
    {
        $receipt = Fixtures::receipt();

        self::assertSame('S3', $receipt->action->type);
        self::assertSame(Verdicts::PASS, $receipt->dkimVerdict->status);
        self::assertSame(Verdicts::GRAY, $receipt->dmarcVerdict->status);
        self::assertSame(Verdicts::PASS, $receipt->spamVerdict->status);
        self::assertSame(Verdicts::PASS, $receipt->spfVerdict->status);
        self::assertSame(Verdicts::PASS, $receipt->virusVerdict->status);
        self::assertSame('reject', $receipt->dmarcPolicy);
        self::assertSame(574, $receipt->processingTimeMillis);
        self::assertSame(['recipient@example.com'], $receipt->recipients);
        self::assertEquals(new \DateTimeImmutable('2015-09-11T20:32:33.936Z'), $receipt->timestamp);
    }
}
