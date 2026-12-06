<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

readonly class CommonHeaders
{
    /**
     * @param array<string>      $to
     * @param array<string>|null $cc
     * @param array<string>|null $bcc
     * @param array<string>      $from
     * @param array<string>|null $replyTo
     */
    public function __construct(
        public string $messageId,
        public ?\DateTimeInterface $date,
        public array $to,
        public ?array $cc,
        public ?array $bcc,
        public array $from,
        public ?string $sender,
        public ?string $returnPath,
        public ?array $replyTo,
        public string $subject,
    ) {
    }
}
