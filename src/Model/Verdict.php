<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Payload;

/**
 * Base class of the receipt verdict objects (dkimVerdict, dmarcVerdict, spamVerdict, spfVerdict,
 * virusVerdict), each of which carries a single status string wrapped as Verdicts.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/receiving-email-notifications-contents.html
 *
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
