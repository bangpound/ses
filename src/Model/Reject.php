<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * The reject object of a Reject event (event publishing only).
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 */
readonly class Reject
{
    /**
     * @param string $reason the only documented value is "Bad content": SES detected a virus in the email
     */
    public function __construct(
        public string $reason,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the reject object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            reason: Payload::string($data, 'reason'),
        );
    }
}
