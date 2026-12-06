<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * One name/value pair of the mail object's headers list.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 * @see https://docs.aws.amazon.com/ses/latest/dg/notification-contents.html
 * @see https://docs.aws.amazon.com/ses/latest/dg/receiving-email-notifications-contents.html
 */
readonly class Header
{
    public function __construct(
        public string $name,
        public string $value,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            Payload::string($data, 'name'),
            Payload::string($data, 'value'),
        );
    }
}
