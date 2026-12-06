<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

readonly class Mail
{
    /**
     * @param string[]                         $destination
     * @param Header[]                         $headers
     * @param array<string, list<string>>|null $tags
     */
    public function __construct(
        public array $destination,
        public string $messageId,
        public string $source,
        public \DateTimeInterface $timestamp,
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
