<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Model\ComplainedRecipient;
use Bangpound\Ses\Model\Complaint;
use Bangpound\Ses\Payload;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Complaint::class)]
#[CoversClass(ComplainedRecipient::class)]
#[UsesClass(InvalidPayloadException::class)]
#[UsesClass(Payload::class)]
final class ComplaintTest extends TestCase
{
    public function testExposesComplaintDetails(): void
    {
        $recipient = new ComplainedRecipient(emailAddress: 'recipient@example.com');
        $userAgent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/60.0.3112.90 Safari/537.36';

        $complaint = new Complaint(
            complainedRecipients: [$recipient],
            timestamp: new \DateTimeImmutable('2017-08-05T00:41:02.669Z'),
            feedbackId: '01000157c44f053b-61b59c11-9236-11e6-8f96-7be8aexample-000000',
            complaintSubType: 'OnAccountSuppressionList',
            userAgent: $userAgent,
            complaintFeedbackType: 'abuse',
            arrivalDate: new \DateTimeImmutable('2017-08-05T00:41:02.669Z'),
        );

        self::assertSame([$recipient], $complaint->complainedRecipients);
        self::assertSame('recipient@example.com', $recipient->emailAddress);
        self::assertEquals(new \DateTimeImmutable('2017-08-05T00:41:02.669Z'), $complaint->timestamp);
        self::assertSame('01000157c44f053b-61b59c11-9236-11e6-8f96-7be8aexample-000000', $complaint->feedbackId);
        self::assertSame('OnAccountSuppressionList', $complaint->complaintSubType);
        self::assertSame($userAgent, $complaint->userAgent);
        self::assertSame('abuse', $complaint->complaintFeedbackType);
        self::assertEquals(new \DateTimeImmutable('2017-08-05T00:41:02.669Z'), $complaint->arrivalDate);
    }

    public function testFeedbackReportFieldsAreOptional(): void
    {
        $complaint = new Complaint(
            complainedRecipients: [new ComplainedRecipient(emailAddress: 'recipient@example.com')],
            timestamp: new \DateTimeImmutable('2017-08-05T00:41:02.669Z'),
            feedbackId: 'id',
        );

        self::assertNull($complaint->complaintSubType);
        self::assertNull($complaint->userAgent);
        self::assertNull($complaint->complaintFeedbackType);
        self::assertNull($complaint->arrivalDate);
    }

    public function testBuildsFromFixture(): void
    {
        $complaint = Complaint::fromArray(Payload::object(Fixtures::json('events/complaint'), 'complaint'));

        self::assertCount(1, $complaint->complainedRecipients);
        self::assertSame('recipient@example.com', $complaint->complainedRecipients[0]->emailAddress);
        self::assertEquals(new \DateTimeImmutable('2017-08-05T00:41:02.669Z'), $complaint->timestamp);
        self::assertSame('01000157c44f053b-61b59c11-9236-11e6-8f96-7be8aexample-000000', $complaint->feedbackId);
        self::assertNull($complaint->complaintSubType);
        self::assertSame('Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/60.0.3112.90 Safari/537.36', $complaint->userAgent);
        self::assertSame('abuse', $complaint->complaintFeedbackType);
        self::assertEquals(new \DateTimeImmutable('2017-08-05T00:41:02.669Z'), $complaint->arrivalDate);
    }

    public function testReadsComplaintSubTypeWhenPresent(): void
    {
        $data = Payload::object(Fixtures::json('events/complaint'), 'complaint');
        $data['complaintSubType'] = 'OnAccountSuppressionList';

        self::assertSame('OnAccountSuppressionList', Complaint::fromArray($data)->complaintSubType);
    }

    public function testOptionalFieldsDefaultToNullWhenAbsent(): void
    {
        $complaint = Complaint::fromArray([
            'complainedRecipients' => [],
            'timestamp' => '2017-08-05T00:41:02.669Z',
            'feedbackId' => 'id',
        ]);

        self::assertNull($complaint->userAgent);
        self::assertNull($complaint->complaintFeedbackType);
        self::assertNull($complaint->arrivalDate);
    }

    public function testMissingRequiredKeyThrows(): void
    {
        $data = Payload::object(Fixtures::json('events/complaint'), 'complaint');
        unset($data['feedbackId']);

        $this->expectException(InvalidPayloadException::class);

        Complaint::fromArray($data);
    }

    public function testRecipientMissingEmailAddressThrows(): void
    {
        $this->expectException(InvalidPayloadException::class);

        ComplainedRecipient::fromArray([]);
    }
}
