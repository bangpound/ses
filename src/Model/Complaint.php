<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

readonly class Complaint
{
    /**
     * @param list<ComplainedRecipient> $complainedRecipients
     */
    public function __construct(
        public array $complainedRecipients,
        public \DateTimeInterface $timestamp,
        public string $feedbackId,
        public ?string $complaintSubType = null,
        public ?string $userAgent = null,
        public ?string $complaintFeedbackType = null,
        public ?\DateTimeInterface $arrivalDate = null,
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
