<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * One entry of Complaint::$complainedRecipients.
 *
 * Most ISPs redact the complaining address, so this lists recipients who may have complained,
 * based on the original recipients and the complaining ISP.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 * @see https://docs.aws.amazon.com/ses/latest/dg/notification-contents.html
 */
readonly class ComplainedRecipient
{
    public function __construct(
        public string $emailAddress,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the complained recipient object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            emailAddress: Payload::string($data, 'emailAddress'),
        );
    }
}
