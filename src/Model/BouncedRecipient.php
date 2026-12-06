<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * One entry of Bounce::$bouncedRecipients: a recipient of the original mail that bounced.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 * @see https://docs.aws.amazon.com/ses/latest/dg/notification-contents.html
 */
readonly class BouncedRecipient
{
    /**
     * @param string|null $action         the DSN Action field; only present if a DSN was attached to the bounce
     * @param string|null $status         the DSN Status field; only present if a DSN was attached to the bounce
     * @param string|null $diagnosticCode the DSN Diagnostic-Code field; only present if a DSN was attached, and may be absent from it
     */
    public function __construct(
        public string $emailAddress,
        public ?string $action = null,
        public ?string $status = null,
        public ?string $diagnosticCode = null,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the bounced recipient object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            emailAddress: Payload::string($data, 'emailAddress'),
            action: Payload::optionalString($data, 'action'),
            status: Payload::optionalString($data, 'status'),
            diagnosticCode: Payload::optionalString($data, 'diagnosticCode'),
        );
    }
}
