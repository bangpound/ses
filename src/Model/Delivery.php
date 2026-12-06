<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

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
}
