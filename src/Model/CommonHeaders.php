<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * The mail.commonHeaders object: the email's commonly used headers, keyed by lower camel case name.
 *
 * The fields present vary with what the original email contained, so absent ones are null (to and
 * from default to an empty list). Event publishing and feedback notifications describe the original
 * message; for received mail, SES describes date as when it received the message.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 * @see https://docs.aws.amazon.com/ses/latest/dg/notification-contents.html
 * @see https://docs.aws.amazon.com/ses/latest/dg/receiving-email-notifications-contents.html
 */
readonly class CommonHeaders
{
    /**
     * @param \DateTimeImmutable|null $date    null when absent or not parseable as an RFC 2822 date
     * @param list<string>            $to
     * @param list<string>|null       $cc
     * @param list<string>|null       $bcc
     * @param list<string>            $from
     * @param list<string>|null       $replyTo
     */
    public function __construct(
        public ?string $messageId,
        public ?\DateTimeImmutable $date,
        public array $to,
        public ?array $cc,
        public ?array $bcc,
        public array $from,
        public ?string $sender,
        public ?string $returnPath,
        public ?array $replyTo,
        public ?string $subject,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the mail.commonHeaders object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            messageId: Payload::optionalString($data, 'messageId'),
            date: Payload::lenientRfc2822DateTime($data, 'date'),
            to: Payload::optionalStringList($data, 'to') ?? [],
            cc: Payload::optionalStringList($data, 'cc'),
            bcc: Payload::optionalStringList($data, 'bcc'),
            from: Payload::optionalStringList($data, 'from') ?? [],
            sender: Payload::optionalString($data, 'sender'),
            returnPath: Payload::optionalString($data, 'returnPath'),
            replyTo: Payload::optionalStringList($data, 'replyTo'),
            subject: Payload::optionalString($data, 'subject'),
        );
    }
}
