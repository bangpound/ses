<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

readonly class Reject
{
    public function __construct(
        public string $reason,
    ) {
    }
}
