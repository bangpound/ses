<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

readonly class Delivery
{
    /**
     * @param list<string> $recipients
     */
    public function __construct(
        public \DateTimeInterface $timestamp,
        public int $processingTimeMillis,
        public array $recipients,
        public string $smtpResponse,
        public string $reportingMTA,
        public string $remoteMtaIp,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the delivery object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            timestamp: Payload::dateTime($data, 'timestamp'),
            processingTimeMillis: Payload::int($data, 'processingTimeMillis'),
            recipients: Payload::stringList($data, 'recipients'),
            smtpResponse: Payload::string($data, 'smtpResponse'),
            reportingMTA: Payload::string($data, 'reportingMTA'),
            remoteMtaIp: Payload::string($data, 'remoteMtaIp'),
        );
    }
}
