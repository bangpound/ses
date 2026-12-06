<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * The receipt object of an email receiving notification: how the receipt rule handled the message.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/receiving-email-notifications-contents.html
 */
readonly class Receipt
{
    /**
     * @param string|null  $dmarcPolicy the sending domain's DMARC policy: none, quarantine or reject; only present if the message fails DMARC authentication
     * @param list<string> $recipients  the envelope RCPT TO addresses matched by the receipt rule; may differ from Mail::$destination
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
        public \DateTimeImmutable $timestamp,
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
