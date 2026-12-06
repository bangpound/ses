<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Model\Action;
use Bangpound\Ses\Model\Receipt;
use Bangpound\Ses\Model\Verdict;
use Bangpound\Ses\Model\Verdicts;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Receipt::class)]
#[UsesClass(Action::class)]
#[UsesClass(InvalidPayloadException::class)]
#[UsesClass(\Bangpound\Ses\Payload::class)]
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

    public function testFromArrayBuildsReceiptFromAwsExample(): void
    {
        $data = Fixtures::json('receiving/received');
        $receipt = Receipt::fromArray($data['receipt']);

        self::assertSame('S3', $receipt->action->type);
        self::assertSame(Verdicts::PASS, $receipt->dkimVerdict->status);
        self::assertSame(Verdicts::GRAY, $receipt->dmarcVerdict->status);
        self::assertSame(Verdicts::PASS, $receipt->spamVerdict->status);
        self::assertSame(Verdicts::PASS, $receipt->spfVerdict->status);
        self::assertSame(Verdicts::PASS, $receipt->virusVerdict->status);
        self::assertNull($receipt->dmarcPolicy);
        self::assertSame(406, $receipt->processingTimeMillis);
        self::assertSame(['recipient@example.com'], $receipt->recipients);
        self::assertEquals(new \DateTimeImmutable('2015-09-11T20:32:33.936Z'), $receipt->timestamp);
    }

    public function testFromArrayReadsDmarcPolicyWhenPresent(): void
    {
        $data = Fixtures::json('receiving/received');
        $data['receipt']['dmarcPolicy'] = 'reject';

        self::assertSame('reject', Receipt::fromArray($data['receipt'])->dmarcPolicy);
    }

    public function testFromArrayRequiresVerdicts(): void
    {
        $data = Fixtures::json('receiving/received');
        unset($data['receipt']['spamVerdict']);

        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('spamVerdict');

        Receipt::fromArray($data['receipt']);
    }
}
