<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * The mail object: metadata about the original message. It appears in event publishing records,
 * identity feedback notifications and email receiving notifications.
 *
 * Not every field appears in every family: tags are documented for event publishing only;
 * sourceIp and callerIdentity for identity feedback notifications only; sourceArn and
 * sendingAccountId for sending (event publishing and feedback notifications), not received mail.
 * In feedback notifications, headers, commonHeaders and headersTruncated are present only if the
 * notification settings include the original headers; when absent, headers is empty and the others are null.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 * @see https://docs.aws.amazon.com/ses/latest/dg/notification-contents.html
 * @see https://docs.aws.amazon.com/ses/latest/dg/receiving-email-notifications-contents.html
 */
readonly class Mail
{
    /**
     * @param list<string>                        $destination
     * @param list<Header>                        $headers          empty when the notification does not include the original headers
     * @param bool|null                           $headersTruncated true when SES truncated the headers because they were 10 KB or larger; null when absent
     * @param string|null                         $sourceArn        ARN of the identity used to send the email (sending only)
     * @param array<array-key, list<string>>|null $tags             event publishing only
     * @param string|null                         $sourceIp         public IP of the client that made the sending request (identity feedback notifications only)
     * @param string|null                         $callerIdentity   IAM identity of the SES user who sent the email (identity feedback notifications only)
     */
    public function __construct(
        public array $destination,
        public string $messageId,
        public string $source,
        public \DateTimeImmutable $timestamp,
        public array $headers,
        public ?CommonHeaders $commonHeaders,
        public ?bool $headersTruncated,
        public ?string $sourceArn = null,
        public ?string $sendingAccountId = null,
        public ?array $tags = null,
        public ?string $sourceIp = null,
        public ?string $callerIdentity = null,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the mail object
     */
    public static function fromArray(array $data): self
    {
        $commonHeaders = Payload::optionalObject($data, 'commonHeaders');

        return new self(
            destination: Payload::stringList($data, 'destination'),
            messageId: Payload::string($data, 'messageId'),
            source: Payload::string($data, 'source'),
            timestamp: Payload::dateTime($data, 'timestamp'),
            headers: array_map(Header::fromArray(...), null === ($data['headers'] ?? null) ? [] : Payload::objectList($data, 'headers')),
            commonHeaders: null === $commonHeaders ? null : CommonHeaders::fromArray($commonHeaders),
            headersTruncated: Payload::optionalBool($data, 'headersTruncated'),
            sourceArn: Payload::optionalString($data, 'sourceArn'),
            sendingAccountId: Payload::optionalString($data, 'sendingAccountId'),
            tags: Payload::optionalStringListMap($data, 'tags'),
            sourceIp: Payload::optionalString($data, 'sourceIp'),
            callerIdentity: Payload::optionalString($data, 'callerIdentity'),
        );
    }
}
