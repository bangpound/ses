<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * The receipt.action object of an email receiving notification: the receipt rule action that was executed.
 *
 * Only the fields relevant to the action type are present (for example bucketName and objectKey
 * for S3, functionArn for Lambda); the rest are null.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/receiving-email-notifications-contents.html
 */
readonly class Action
{
    /**
     * @param string $type The type of action that was executed. Possible values are S3, SNS, Bounce, Lambda, Stop, and WorkMail.
     */
    public function __construct(
        public string $type,
        public ?string $topicArn = null,
        public ?string $encoding = null,
        public ?string $bucketName = null,
        public ?string $objectKey = null,
        public ?string $objectKeyPrefix = null,
        public ?string $smtpReplyCode = null,
        public ?string $statusCode = null,
        public ?string $message = null,
        public ?string $sender = null,
        public ?string $functionArn = null,
        public ?string $invocationType = null,
        public ?string $organizationArn = null,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the receipt action object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            type: Payload::string($data, 'type'),
            topicArn: Payload::optionalString($data, 'topicArn'),
            encoding: Payload::optionalString($data, 'encoding'),
            bucketName: Payload::optionalString($data, 'bucketName'),
            objectKey: Payload::optionalString($data, 'objectKey'),
            objectKeyPrefix: Payload::optionalString($data, 'objectKeyPrefix'),
            smtpReplyCode: Payload::optionalString($data, 'smtpReplyCode'),
            statusCode: Payload::optionalString($data, 'statusCode'),
            message: Payload::optionalString($data, 'message'),
            sender: Payload::optionalString($data, 'sender'),
            functionArn: Payload::optionalString($data, 'functionArn'),
            invocationType: Payload::optionalString($data, 'invocationType'),
            organizationArn: Payload::optionalString($data, 'organizationArn'),
        );
    }
}
