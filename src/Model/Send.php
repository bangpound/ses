<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

readonly class Send
{
    /**
     * @param array<array-key, mixed> $data the send object
     */
    public static function fromArray(array $data): self
    {
        return new self();
    }
}
