<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Payload;

/**
 * An Amazon SES email receiving notification (the top-level JSON object, notificationType "Received").
 *
 * The raw content is present only if the notification was triggered by an SNS receipt rule action.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/receiving-email-notifications-contents.html
 */
readonly class ReceivedEmail
{
    /**
     * @param string|null $content the raw, unmodified MIME email; only present if the notification was triggered by an SNS action
     */
    public function __construct(
        public string $notificationType,
        public Receipt $receipt,
        public Mail $mail,
        public ?string $content,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the receiving notification
     */
    public static function fromArray(array $data): self
    {
        $type = Payload::string($data, 'notificationType');
        if ('Received' !== $type) {
            throw InvalidPayloadException::notificationTypeMismatch('Received');
        }

        return new self(
            notificationType: $type,
            receipt: Payload::nested($data, 'receipt', Receipt::fromArray(...)),
            mail: Payload::nested($data, 'mail', Mail::fromArray(...)),
            content: Payload::optionalString($data, 'content'),
        );
    }
}
