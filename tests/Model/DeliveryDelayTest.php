<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Model\DelayedRecipient;
use Bangpound\Ses\Model\DeliveryDelay;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DeliveryDelay::class)]
#[CoversClass(DelayedRecipient::class)]
final class DeliveryDelayTest extends TestCase
{
    public function testExposesDelayDetails(): void
    {
        $recipient = new DelayedRecipient(
            emailAddress: 'recipient@example.com',
            status: '4.4.1',
            diagnosticCode: 'smtp; 421 4.4.1 Unable to connect to remote host',
        );

        $delay = new DeliveryDelay(
            delayType: 'TransientCommunicationFailure',
            delayedRecipients: [$recipient],
            expirationTime: new \DateTimeImmutable('2020-06-16T00:25:40.914Z'),
            timestamp: new \DateTimeImmutable('2020-06-16T00:25:40.095Z'),
            reportingMTA: '203.0.113.5',
        );

        self::assertSame('TransientCommunicationFailure', $delay->delayType);
        self::assertSame([$recipient], $delay->delayedRecipients);
        self::assertEquals(new \DateTimeImmutable('2020-06-16T00:25:40.914Z'), $delay->expirationTime);
        self::assertEquals(new \DateTimeImmutable('2020-06-16T00:25:40.095Z'), $delay->timestamp);
        self::assertSame('203.0.113.5', $delay->reportingMTA);
        self::assertSame('recipient@example.com', $recipient->emailAddress);
        self::assertSame('4.4.1', $recipient->status);
        self::assertSame('smtp; 421 4.4.1 Unable to connect to remote host', $recipient->diagnosticCode);
    }

    public function testReportingMtaIsOptional(): void
    {
        $delay = new DeliveryDelay(
            delayType: 'Undetermined',
            delayedRecipients: [],
            expirationTime: new \DateTimeImmutable('2020-06-16T00:25:40.914Z'),
            timestamp: new \DateTimeImmutable('2020-06-16T00:25:40.095Z'),
        );

        self::assertNull($delay->reportingMTA);
    }
}
