<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * The complaint object of a Complaint event or complaint notification.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 * @see https://docs.aws.amazon.com/ses/latest/dg/notification-contents.html
 */
readonly class Complaint
{
    /**
     * @param list<ComplainedRecipient> $complainedRecipients
     * @param string|null               $complaintSubType      null or OnAccountSuppressionList (SES accepted the message but did not send it); also OnTenantSuppressionList
     * @param string|null               $userAgent             only present if a feedback report was attached to the complaint
     * @param string|null               $complaintFeedbackType only present with a feedback report: abuse, auth-failure, fraud, not-spam, other or virus
     * @param \DateTimeImmutable|null   $arrivalDate           only present with a feedback report, and may be absent from it
     */
    public function __construct(
        public array $complainedRecipients,
        public \DateTimeImmutable $timestamp,
        public string $feedbackId,
        public ?string $complaintSubType = null,
        public ?string $userAgent = null,
        public ?string $complaintFeedbackType = null,
        public ?\DateTimeImmutable $arrivalDate = null,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the complaint object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            complainedRecipients: array_map(ComplainedRecipient::fromArray(...), Payload::objectList($data, 'complainedRecipients')),
            timestamp: Payload::dateTime($data, 'timestamp'),
            feedbackId: Payload::string($data, 'feedbackId'),
            complaintSubType: Payload::optionalString($data, 'complaintSubType'),
            userAgent: Payload::optionalString($data, 'userAgent'),
            complaintFeedbackType: Payload::optionalString($data, 'complaintFeedbackType'),
            arrivalDate: Payload::optionalDateTime($data, 'arrivalDate'),
        );
    }
}
