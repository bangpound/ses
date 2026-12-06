<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

readonly class Open
{
    public function __construct(
        public string $ipAddress,
        public \DateTimeInterface $timestamp,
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
