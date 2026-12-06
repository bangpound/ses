<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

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
        public bool $headersTruncated,
        public ?string $sourceArn = null,
        public ?string $sendingAccountId = null,
        public ?array $tags = null,
    ) {
    }
}
