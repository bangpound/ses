<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Model\Bounce;
use Bangpound\Ses\Model\BouncedRecipient;
use Bangpound\Ses\Payload;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Bounce::class)]
#[CoversClass(BouncedRecipient::class)]
#[UsesClass(InvalidPayloadException::class)]
#[UsesClass(Payload::class)]
final class BounceTest extends TestCase
{
    public function testExposesBounceDetails(): void
    {
        $recipient = new BouncedRecipient(
            emailAddress: 'recipient@example.com',
            action: 'failed',
            status: '5.1.1',
            diagnosticCode: 'smtp; 550 5.1.1 user unknown',
        );

        $bounce = new Bounce(
            bounceType: 'Permanent',
            bounceSubType: 'General',
            bouncedRecipients: [$recipient],
            timestamp: new \DateTimeImmutable('2017-08-05T00:41:02.669Z'),
            feedbackId: '01000157c44f053b-61b59c11-9236-11e6-8f96-7be8aexample-000000',
            reportingMTA: 'dsn; mta.example.com',
        );

        self::assertSame('Permanent', $bounce->bounceType);
        self::assertSame('General', $bounce->bounceSubType);
        self::assertSame([$recipient], $bounce->bouncedRecipients);
        self::assertEquals(new \DateTimeImmutable('2017-08-05T00:41:02.669Z'), $bounce->timestamp);
        self::assertSame('01000157c44f053b-61b59c11-9236-11e6-8f96-7be8aexample-000000', $bounce->feedbackId);
        self::assertSame('dsn; mta.example.com', $bounce->reportingMTA);
        self::assertSame('recipient@example.com', $recipient->emailAddress);
        self::assertSame('failed', $recipient->action);
        self::assertSame('5.1.1', $recipient->status);
        self::assertSame('smtp; 550 5.1.1 user unknown', $recipient->diagnosticCode);
    }

    public function testDsnFieldsAreOptional(): void
    {
        $recipient = new BouncedRecipient(emailAddress: 'recipient@example.com');
        $bounce = new Bounce(
            bounceType: 'Undetermined',
            bounceSubType: 'Undetermined',
            bouncedRecipients: [$recipient],
            timestamp: new \DateTimeImmutable('2017-08-05T00:41:02.669Z'),
            feedbackId: 'id',
        );

        self::assertNull($bounce->reportingMTA);
        self::assertNull($recipient->action);
        self::assertNull($recipient->status);
        self::assertNull($recipient->diagnosticCode);
    }

    public function testBuildsFromFixture(): void
    {
        $bounce = Bounce::fromArray(Payload::object(Fixtures::json('events/bounce'), 'bounce'));

        self::assertSame('Permanent', $bounce->bounceType);
        self::assertSame('General', $bounce->bounceSubType);
        self::assertEquals(new \DateTimeImmutable('2017-08-05T00:41:02.669Z'), $bounce->timestamp);
        self::assertSame('01000157c44f053b-61b59c11-9236-11e6-8f96-7be8aexample-000000', $bounce->feedbackId);
        self::assertSame('dsn; mta.example.com', $bounce->reportingMTA);
        self::assertCount(1, $bounce->bouncedRecipients);
        self::assertSame('recipient@example.com', $bounce->bouncedRecipients[0]->emailAddress);
        self::assertSame('failed', $bounce->bouncedRecipients[0]->action);
        self::assertSame('5.1.1', $bounce->bouncedRecipients[0]->status);
        self::assertSame('smtp; 550 5.1.1 user unknown', $bounce->bouncedRecipients[0]->diagnosticCode);
    }

    public function testOptionalFieldsDefaultToNullWhenAbsent(): void
    {
        $data = Payload::object(Fixtures::json('events/bounce'), 'bounce');
        unset($data['reportingMTA']);
        $data['bouncedRecipients'] = [['emailAddress' => 'recipient@example.com']];

        $bounce = Bounce::fromArray($data);

        self::assertNull($bounce->reportingMTA);
        self::assertNull($bounce->bouncedRecipients[0]->action);
        self::assertNull($bounce->bouncedRecipients[0]->status);
        self::assertNull($bounce->bouncedRecipients[0]->diagnosticCode);
    }

    public function testMissingRequiredKeyThrows(): void
    {
        $data = Payload::object(Fixtures::json('events/bounce'), 'bounce');
        unset($data['bounceType']);

        $this->expectException(InvalidPayloadException::class);

        Bounce::fromArray($data);
    }

    public function testRecipientMissingEmailAddressThrows(): void
    {
        $this->expectException(InvalidPayloadException::class);

        BouncedRecipient::fromArray([]);
    }

    public function testFromArrayReadsRemoteMtaIpFromNotifications(): void
    {
        $data = Fixtures::json('notifications/bounce');
        \assert(\is_array($data['bounce']));

        self::assertSame('127.0.2.0', Bounce::fromArray($data['bounce'])->remoteMtaIp);
    }

    public function testRemoteMtaIpIsNullForEventPublishing(): void
    {
        $data = Fixtures::json('events/bounce');
        \assert(\is_array($data['bounce']));

        self::assertNull(Bounce::fromArray($data['bounce'])->remoteMtaIp);
    }
}
