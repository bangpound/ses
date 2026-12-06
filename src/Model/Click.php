<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

readonly class Click
{
    /**
     * @param array<string, list<string>>|null $linkTags
     */
    public function __construct(
        public string $ipAddress,
        public \DateTimeInterface $timestamp,
        public string $userAgent,
        public string $link,
        public ?array $linkTags = null,
        public ?string $isBotEvent = null,
    ) {
    }
}
