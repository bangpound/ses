<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

class Mail
{
    /**
     * @param string[]                         $destination
     * @param Header[]                         $headers
     * @param array<string, list<string>>|null $tags
     */
    public function __construct(
        public readonly array $destination,
        public readonly string $messageId,
        public readonly string $source,
        public readonly \DateTimeInterface $timestamp,
        public readonly array $headers,
        public readonly CommonHeaders $commonHeaders,
        public readonly bool $headersTruncated,
        public readonly ?string $sourceArn = null,
        public readonly ?string $sendingAccountId = null,
        public readonly ?array $tags = null,
    ) {
    }
}
