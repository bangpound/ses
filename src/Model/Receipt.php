<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

readonly class Receipt
{
    /**
     * @param list<string> $recipients
     */
    public function __construct(
        public Action $action,
        public DkimVerdict $dkimVerdict,
        public ?string $dmarcPolicy,
        public DmarcVerdict $dmarcVerdict,
        public int $processingTimeMillis,
        public array $recipients,
        public SpamVerdict $spamVerdict,
        public SpfVerdict $spfVerdict,
        public \DateTimeInterface $timestamp,
        public VirusVerdict $virusVerdict,
    ) {
    }
}
