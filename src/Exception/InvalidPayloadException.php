<?php

declare(strict_types=1);

namespace Bangpound\Ses\Exception;

/**
 * Thrown when an SES payload is missing a required key or a value has the wrong type.
 *
 * Instances are created through the named constructors: missing() for an absent required key,
 * invalid() for a value of the wrong type, invalidFormat() for a malformed date string and
 * unknownValue() for a string outside an enumerated set, typeRequires() for a type field whose
 * matching object is absent, receivedNotification() for an email receiving payload given to Event
 * and notificationTypeMismatch() for a payload of another type given to ReceivedEmail. Every message names the key but never
 * echoes untrusted values.
 *
 * This is a library exception, not an AWS payload object, so it has no counterpart in the SES
 * JSON documentation.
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

    public static function typeRequires(string $typeKey, string $type, string $key): self
    {
        return new self(\sprintf('%s "%s" requires key "%s".', $typeKey, $type, $key));
    }

    public static function receivedNotification(): self
    {
        return new self('notificationType "Received" is an email receiving notification; use ReceivedEmail::fromArray().');
    }

    public static function notificationTypeMismatch(string $expected): self
    {
        return new self(\sprintf('notificationType must be "%s".', $expected));
    }
}
