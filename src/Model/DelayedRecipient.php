<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

readonly class DelayedRecipient
{
    public function __construct(
        public string $emailAddress,
        public string $status,
        public string $diagnosticCode,
    ) {
    }
}
