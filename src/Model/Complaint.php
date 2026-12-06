<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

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
}
