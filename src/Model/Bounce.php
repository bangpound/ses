<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * The bounce object of a Bounce event or bounce notification.
 *
 * SES publishes only hard bounces and soft bounces it has stopped retrying.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 * @see https://docs.aws.amazon.com/ses/latest/dg/notification-contents.html
 */
readonly class Bounce
{
    /**
     * @param string                 $bounceType        Undetermined, Permanent or Transient
     * @param string                 $bounceSubType     for example General, NoEmail, Suppressed, OnAccountSuppressionList, MailboxFull, MessageTooLarge, ContentRejected or AttachmentRejected; Undetermined when the type is Undetermined (AWS may add values)
     * @param list<BouncedRecipient> $bouncedRecipients
     * @param string|null            $reportingMTA      only present if a delivery status notification (DSN) was attached to the bounce
     * @param string|null            $remoteMtaIp       only present if SES could contact the remote MTA (documented for notifications)
     */
    public function __construct(
        public string $bounceType,
        public string $bounceSubType,
        public array $bouncedRecipients,
        public \DateTimeImmutable $timestamp,
        public string $feedbackId,
        public ?string $reportingMTA = null,
        public ?string $remoteMtaIp = null,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the bounce object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            bounceType: Payload::string($data, 'bounceType'),
            bounceSubType: Payload::string($data, 'bounceSubType'),
            bouncedRecipients: array_map(BouncedRecipient::fromArray(...), Payload::objectList($data, 'bouncedRecipients')),
            timestamp: Payload::dateTime($data, 'timestamp'),
            feedbackId: Payload::string($data, 'feedbackId'),
            reportingMTA: Payload::optionalString($data, 'reportingMTA'),
            remoteMtaIp: Payload::optionalString($data, 'remoteMtaIp'),
        );
    }
}
