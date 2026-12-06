<?php

declare(strict_types=1);

namespace Bangpound\Ses\Exception;

/**
 * Thrown when an SES payload is missing a required key or a value has the wrong type.
 */
final class InvalidPayloadException extends \InvalidArgumentException
{
    public static function missing(string $key): self
    {
        return new self(\sprintf('Missing required key "%s".', $key));
    }

    public static function invalid(string $key, string $expected, mixed $value): self
    {
        return new self(\sprintf('Key "%s" must be %s, %s given.', $key, $expected, get_debug_type($value)));
    }

    /**
     * The offending value is deliberately not included: it is untrusted input.
     */
    public static function invalidFormat(string $key, string $expected): self
    {
        return new self(\sprintf('Key "%s" must be a date: %s.', $key, $expected));
    }

    /**
     * The offending value is deliberately omitted: it is untrusted and unbounded.
     */
    public static function unknownValue(string $key, string $expected): self
    {
        return new self(\sprintf('Key "%s" must be one of %s.', $key, $expected));
    }
}
