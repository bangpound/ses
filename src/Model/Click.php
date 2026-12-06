<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * The click object of a Click event (event publishing only).
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 */
readonly class Click
{
    /**
     * @param array<array-key, list<string>>|null $linkTags   tags added to the link with the ses:tags attribute
     * @param string|null                         $isBotEvent likelihood that an automated system rather than a human caused the event: Likely or Unlikely
     */
    public function __construct(
        public string $ipAddress,
        public \DateTimeImmutable $timestamp,
        public string $userAgent,
        public string $link,
        public ?array $linkTags = null,
        public ?string $isBotEvent = null,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the click object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            ipAddress: Payload::string($data, 'ipAddress'),
            timestamp: Payload::dateTime($data, 'timestamp'),
            userAgent: Payload::string($data, 'userAgent'),
            link: Payload::string($data, 'link'),
            linkTags: Payload::optionalStringListMap($data, 'linkTags'),
            isBotEvent: Payload::optionalString($data, 'isBotEvent'),
        );
    }
}
