<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * The delivery object of a Delivery event or delivery notification.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 * @see https://docs.aws.amazon.com/ses/latest/dg/notification-contents.html
 */
readonly class Delivery
{
    /**
     * @param int          $processingTimeMillis milliseconds between SES accepting the request and passing the message to the recipient's mail server
     * @param list<string> $recipients
     * @param string       $reportingMTA         host name of the SES mail server that sent the mail
     * @param string       $remoteMtaIp          IP address of the MTA to which SES delivered the email
     */
    public function __construct(
        public \DateTimeImmutable $timestamp,
        public int $processingTimeMillis,
        public array $recipients,
        public string $smtpResponse,
        public string $reportingMTA,
        public string $remoteMtaIp,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the delivery object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            timestamp: Payload::dateTime($data, 'timestamp'),
            processingTimeMillis: Payload::int($data, 'processingTimeMillis'),
            recipients: Payload::stringList($data, 'recipients'),
            smtpResponse: Payload::string($data, 'smtpResponse'),
            reportingMTA: Payload::string($data, 'reportingMTA'),
            remoteMtaIp: Payload::string($data, 'remoteMtaIp'),
        );
    }
}
