<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Model\DelayedRecipient;
use Bangpound\Ses\Model\DeliveryDelay;
use Bangpound\Ses\Payload;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DeliveryDelay::class)]
#[CoversClass(DelayedRecipient::class)]
#[UsesClass(InvalidPayloadException::class)]
#[UsesClass(Payload::class)]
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

    public function testBuildsFromFixture(): void
    {
        $delay = DeliveryDelay::fromArray(Payload::object(Fixtures::json('events/delivery-delay'), 'deliveryDelay'));

        self::assertSame('TransientCommunicationFailure', $delay->delayType);
        self::assertEquals(new \DateTimeImmutable('2020-06-16T00:25:40.914Z'), $delay->expirationTime);
        self::assertEquals(new \DateTimeImmutable('2020-06-16T00:25:40.095Z'), $delay->timestamp);
        self::assertNull($delay->reportingMTA);
        self::assertCount(1, $delay->delayedRecipients);
        self::assertSame('recipient@example.com', $delay->delayedRecipients[0]->emailAddress);
        self::assertSame('4.4.1', $delay->delayedRecipients[0]->status);
        self::assertSame('smtp; 421 4.4.1 Unable to connect to remote host', $delay->delayedRecipients[0]->diagnosticCode);
    }

    public function testReadsReportingMtaWhenPresent(): void
    {
        $data = Payload::object(Fixtures::json('events/delivery-delay'), 'deliveryDelay');
        $data['reportingMTA'] = '203.0.113.5';

        self::assertSame('203.0.113.5', DeliveryDelay::fromArray($data)->reportingMTA);
    }

    public function testMissingRequiredKeyThrows(): void
    {
        $data = Payload::object(Fixtures::json('events/delivery-delay'), 'deliveryDelay');
        unset($data['delayType']);

        $this->expectException(InvalidPayloadException::class);

        DeliveryDelay::fromArray($data);
    }

    public function testRecipientMissingStatusThrows(): void
    {
        $this->expectException(InvalidPayloadException::class);

        DelayedRecipient::fromArray(['emailAddress' => 'recipient@example.com', 'diagnosticCode' => 'x']);
    }
}
