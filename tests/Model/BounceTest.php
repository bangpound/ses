<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Model\Bounce;
use Bangpound\Ses\Model\BouncedRecipient;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Bounce::class)]
#[CoversClass(BouncedRecipient::class)]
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
}
