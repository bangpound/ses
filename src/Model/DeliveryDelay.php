<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * The deliveryDelay object of a DeliveryDelay event (event publishing only).
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 */
readonly class DeliveryDelay
{
    /**
     * @param string                 $delayType         InternalFailure, General, MailboxFull, SpamDetected, RecipientServerError, IPFailure, TransientCommunicationFailure, BYOIPHostNameLookupUnavailable, Undetermined or SendingDeferral
     * @param list<DelayedRecipient> $delayedRecipients
     * @param \DateTimeImmutable     $expirationTime    when SES will stop trying to deliver the message
     * @param string|null            $reportingMTA      IP address of the MTA that reported the delay
     */
    public function __construct(
        public string $delayType,
        public array $delayedRecipients,
        public \DateTimeImmutable $expirationTime,
        public \DateTimeImmutable $timestamp,
        public ?string $reportingMTA = null,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the deliveryDelay object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            delayType: Payload::string($data, 'delayType'),
            delayedRecipients: array_map(DelayedRecipient::fromArray(...), Payload::objectList($data, 'delayedRecipients')),
            expirationTime: Payload::dateTime($data, 'expirationTime'),
            timestamp: Payload::dateTime($data, 'timestamp'),
            reportingMTA: Payload::optionalString($data, 'reportingMTA'),
        );
    }
}
