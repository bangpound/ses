<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

readonly class ComplainedRecipient
{
    public function __construct(
        public string $emailAddress,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the complained recipient object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            emailAddress: Payload::string($data, 'emailAddress'),
        );
    }
}
