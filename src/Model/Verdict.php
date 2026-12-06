<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Payload;

/**
 * @phpstan-consistent-constructor
 */
abstract readonly class Verdict
{
    /**
     * @param Verdicts $status the verdict SES reported
     */
    public function __construct(public Verdicts $status)
    {
    }

    /**
     * @param array<array-key, mixed> $data the verdict object
     */
    public static function fromArray(array $data): static
    {
        $status = Payload::string($data, 'status');

        return new static(Verdicts::tryFrom($status) ?? throw InvalidPayloadException::unknownValue('status', implode(', ', array_column(Verdicts::cases(), 'value'))));
    }
}
