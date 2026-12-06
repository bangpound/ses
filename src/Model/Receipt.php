<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

class Receipt
{
    /**
     * @param list<string> $recipients
     */
    public function __construct(
        public readonly Action $action,
        public readonly DkimVerdict $dkimVerdict,
        public readonly ?string $dmarcPolicy,
        public readonly DmarcVerdict $dmarcVerdict,
        public readonly int $processingTimeMillis,
        public readonly array $recipients,
        public readonly SpamVerdict $spamVerdict,
        public readonly SpfVerdict $spfVerdict,
        public readonly \DateTimeInterface $timestamp,
        public readonly VirusVerdict $virusVerdict,
    ) {
    }
}
