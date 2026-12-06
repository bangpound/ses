<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

readonly class BouncedRecipient
{
    public function __construct(
        public string $emailAddress,
        public ?string $action = null,
        public ?string $status = null,
        public ?string $diagnosticCode = null,
    ) {
    }
}
