<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * The open object of an Open event (event publishing only).
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 */
readonly class Open
{
    /**
     * @param string|null $isBotEvent likelihood that an automated system rather than a human caused the event: Likely or Unlikely
     */
    public function __construct(
        public string $ipAddress,
        public \DateTimeImmutable $timestamp,
        public string $userAgent,
        public ?string $isBotEvent = null,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the open object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            ipAddress: Payload::string($data, 'ipAddress'),
            timestamp: Payload::dateTime($data, 'timestamp'),
            userAgent: Payload::string($data, 'userAgent'),
            isBotEvent: Payload::optionalString($data, 'isBotEvent'),
        );
    }
}
