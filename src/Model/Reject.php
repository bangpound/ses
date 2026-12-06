<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

readonly class Reject
{
    public function __construct(
        public string $reason,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the reject object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            reason: Payload::string($data, 'reason'),
        );
    }
}
