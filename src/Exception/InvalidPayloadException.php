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
 * echoes untrusted values. Keys inside a free-form map, such as message tag names, come from the
 * payload: they are named only when short and plain, and otherwise shown as "<invalid name>".
 *
 * $path is the full dotted path of the offending key from the payload root, with list indexes in
 * brackets, e.g. "bounce.bouncedRecipients[1].emailAddress". When a nested model fails, the
 * exception is rethrown once per enclosing object or list element via withPrefix(), each time
 * keeping the previous exception as getPrevious(). The message then reads
 * "<path of the enclosing object>: <message of the leaf error>", e.g.
 * "bounce.bouncedRecipients[1]: Missing required key "emailAddress"."
 *
 * This is a library exception, not an AWS payload object, so it has no counterpart in the SES
 * JSON documentation.
 */
final class InvalidPayloadException extends \InvalidArgumentException
{
    /**
     * @param string $path    dotted path of the offending key from the payload root; empty when unknown
     * @param string $context dotted path of the enclosing object, prefixed to the message
     */
    public function __construct(
        private readonly string $problem,
        public readonly string $path = '',
        private readonly string $context = '',
        ?\Throwable $previous = null,
    ) {
        parent::__construct('' === $context ? $problem : $context.': '.$problem, 0, $previous);
    }

    /**
     * A copy qualified by the key (or "key[index]") of the enclosing object, keeping this
     * exception as the previous one.
     */
    public function withPrefix(string $segment): self
    {
        return new self(
            $this->problem,
            '' === $this->path ? $segment : $segment.'.'.$this->path,
            '' === $this->context ? $segment : $segment.'.'.$this->context,
            $this,
        );
    }

    public static function missing(string $key): self
    {
        return new self(\sprintf('Missing required key "%s".', $key), $key);
    }

    public static function invalid(string $key, string $expected, mixed $value): self
    {
        return new self(\sprintf('Key "%s" must be %s, %s given.', $key, $expected, get_debug_type($value)), $key);
    }

    /**
     * The offending value is deliberately not included: it is untrusted input.
     */
    public static function invalidFormat(string $key, string $expected): self
    {
        return new self(\sprintf('Key "%s" must be a date: %s.', $key, $expected), $key);
    }

    /**
     * The offending value is deliberately omitted: it is untrusted and unbounded.
     */
    public static function unknownValue(string $key, string $expected): self
    {
        return new self(\sprintf('Key "%s" must be one of %s.', $key, $expected), $key);
    }

    public static function typeRequires(string $typeKey, string $type, string $key): self
    {
        return new self(\sprintf('%s "%s" requires key "%s".', $typeKey, $type, $key), $key);
    }

    public static function receivedNotification(): self
    {
        return new self('notificationType "Received" is an email receiving notification; use ReceivedEmail::fromArray().', 'notificationType');
    }

    public static function notificationTypeMismatch(string $expected): self
    {
        return new self(\sprintf('notificationType must be "%s".', $expected), 'notificationType');
    }
}
