<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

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
    ) {
    }
}
