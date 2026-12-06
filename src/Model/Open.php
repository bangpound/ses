<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

readonly class Open
{
    public function __construct(
        public string $ipAddress,
        public \DateTimeInterface $timestamp,
        public string $userAgent,
        public ?string $isBotEvent = null,
    ) {
    }
}
