<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

readonly class Click
{
    /**
     * @param array<string, list<string>>|null $linkTags
     */
    public function __construct(
        public string $ipAddress,
        public \DateTimeInterface $timestamp,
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
