<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

readonly class Header
{
    public function __construct(
        public string $name,
        public string $value,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            Payload::string($data, 'name'),
            Payload::string($data, 'value'),
        );
    }
}
