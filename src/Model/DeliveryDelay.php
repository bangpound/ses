<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

readonly class DeliveryDelay
{
    /**
     * @param list<DelayedRecipient> $delayedRecipients
     */
    public function __construct(
        public string $delayType,
        public array $delayedRecipients,
        public \DateTimeInterface $expirationTime,
        public \DateTimeInterface $timestamp,
        public ?string $reportingMTA = null,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the deliveryDelay object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            delayType: Payload::string($data, 'delayType'),
            delayedRecipients: array_map(DelayedRecipient::fromArray(...), Payload::objectList($data, 'delayedRecipients')),
            expirationTime: Payload::dateTime($data, 'expirationTime'),
            timestamp: Payload::dateTime($data, 'timestamp'),
            reportingMTA: Payload::optionalString($data, 'reportingMTA'),
        );
    }
}
