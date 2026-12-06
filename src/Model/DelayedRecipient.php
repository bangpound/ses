<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * One entry of DeliveryDelay::$delayedRecipients.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 */
readonly class DelayedRecipient
{
    public function __construct(
        public string $emailAddress,
        public string $status,
        public string $diagnosticCode,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the delayed recipient object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            emailAddress: Payload::string($data, 'emailAddress'),
            status: Payload::string($data, 'status'),
            diagnosticCode: Payload::string($data, 'diagnosticCode'),
        );
    }
}
