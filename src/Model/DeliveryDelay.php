<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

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
}
