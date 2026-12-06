<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

readonly class ComplainedRecipient
{
    public function __construct(
        public string $emailAddress,
    ) {
    }
}
