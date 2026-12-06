<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

readonly class Bounce
{
    /**
     * @param list<BouncedRecipient> $bouncedRecipients
     */
    public function __construct(
        public string $bounceType,
        public string $bounceSubType,
        public array $bouncedRecipients,
        public \DateTimeInterface $timestamp,
        public string $feedbackId,
        public ?string $reportingMTA = null,
        public ?string $remoteMtaIp = null,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the bounce object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            bounceType: Payload::string($data, 'bounceType'),
            bounceSubType: Payload::string($data, 'bounceSubType'),
            bouncedRecipients: array_map(BouncedRecipient::fromArray(...), Payload::objectList($data, 'bouncedRecipients')),
            timestamp: Payload::dateTime($data, 'timestamp'),
            feedbackId: Payload::string($data, 'feedbackId'),
            reportingMTA: Payload::optionalString($data, 'reportingMTA'),
            remoteMtaIp: Payload::optionalString($data, 'remoteMtaIp'),
        );
    }
}
