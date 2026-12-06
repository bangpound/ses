<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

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

    /**
     * @param array<array-key, mixed> $data the receipt object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            action: Action::fromArray(Payload::object($data, 'action')),
            dkimVerdict: DkimVerdict::fromArray(Payload::object($data, 'dkimVerdict')),
            dmarcPolicy: Payload::optionalString($data, 'dmarcPolicy'),
            dmarcVerdict: DmarcVerdict::fromArray(Payload::object($data, 'dmarcVerdict')),
            processingTimeMillis: Payload::int($data, 'processingTimeMillis'),
            recipients: Payload::stringList($data, 'recipients'),
            spamVerdict: SpamVerdict::fromArray(Payload::object($data, 'spamVerdict')),
            spfVerdict: SpfVerdict::fromArray(Payload::object($data, 'spfVerdict')),
            timestamp: Payload::dateTime($data, 'timestamp'),
            virusVerdict: VirusVerdict::fromArray(Payload::object($data, 'virusVerdict')),
        );
    }
}
