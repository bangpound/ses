<?php

declare(strict_types=1);

namespace Bangpound\Ses;

use Bangpound\Ses\Exception\InvalidPayloadException;

/**
 * Typed access to decoded SES JSON. Required readers throw when the key is
 * missing or has the wrong type; optional readers return null for a missing
 * or null key.
 *
 * @internal Not part of the public API and outside the backwards compatibility promise; it may
 *           change or disappear in any release. Use the models' fromArray() methods instead.
 */
final class Payload
{
    /**
     * @param array<array-key, mixed> $data
     */
    public static function string(array $data, string $key): string
    {
        $value = self::required($data, $key);
        if (!\is_string($value)) {
            throw InvalidPayloadException::invalid($key, 'string', $value);
        }

        return $value;
    }

    /**
     * @param array<array-key, mixed> $data
     */
    public static function optionalString(array $data, string $key): ?string
    {
        return null === ($data[$key] ?? null) ? null : self::string($data, $key);
    }

    /**
     * @param array<array-key, mixed> $data
     */
    public static function int(array $data, string $key): int
    {
        $value = self::required($data, $key);
        if (!\is_int($value)) {
            throw InvalidPayloadException::invalid($key, 'int', $value);
        }

        return $value;
    }

    /**
     * SES documents some booleans as the strings "true"/"false"; accept both forms.
     *
     * @param array<array-key, mixed> $data
     */
    public static function bool(array $data, string $key): bool
    {
        $value = self::required($data, $key);

        return match ($value) {
            true, 'true' => true,
            false, 'false' => false,
            default => throw InvalidPayloadException::invalid($key, 'bool', $value),
        };
    }

    /**
     * @param array<array-key, mixed> $data
     */
    public static function optionalBool(array $data, string $key): ?bool
    {
        return null === ($data[$key] ?? null) ? null : self::bool($data, $key);
    }

    /**
     * Strict ISO 8601 timestamp as SES sends it: Y-m-dTH:i:s, optional
     * fractional seconds (1-6 digits) and a required Z or +/-HH:MM (or
     * +/-HHMM) offset, optionally preceded by one space as in some AWS docs.
     *
     * @param array<array-key, mixed> $data
     */
    public static function dateTime(array $data, string $key): \DateTimeImmutable
    {
        $value = self::string($data, $key);
        if (1 !== preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(\.\d{1,6})?(?: ?(?:Z|[+-]\d{2}:?\d{2}))$/D', $value, $m)) {
            throw InvalidPayloadException::invalidFormat($key, 'an ISO 8601 timestamp such as 2015-09-11T20:32:33.936Z');
        }

        return self::strictParse(isset($m[1]) ? 'Y-m-d\TH:i:s.uP' : 'Y-m-d\TH:i:sP', str_replace(' ', '', $value))
            ?? throw InvalidPayloadException::invalidFormat($key, 'an ISO 8601 timestamp such as 2015-09-11T20:32:33.936Z');
    }

    /**
     * @param array<array-key, mixed> $data
     */
    public static function optionalDateTime(array $data, string $key): ?\DateTimeImmutable
    {
        return null === ($data[$key] ?? null) ? null : self::dateTime($data, $key);
    }

    /**
     * Strict RFC 2822 date as found in an email Date header, with optional
     * weekday and optional trailing comment such as " (UTC)". A weekday that
     * disagrees with the date is rejected.
     *
     * @param array<array-key, mixed> $data
     */
    public static function rfc2822DateTime(array $data, string $key): \DateTimeImmutable
    {
        $value = self::string($data, $key);
        $pattern = '/^(?:(Mon|Tue|Wed|Thu|Fri|Sat|Sun), )?(\d{1,2} (?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec) \d{4} \d{2}:\d{2}:\d{2} [+-]\d{4})(?: \([^()\r\n]*\))?$/D';
        $date = 1 === preg_match($pattern, $value, $m) ? self::strictParse('j M Y H:i:s O', $m[2]) : null;
        if (null === $date || ('' !== $m[1] && $date->format('D') !== $m[1])) {
            throw InvalidPayloadException::invalidFormat($key, 'an RFC 2822 date such as Fri, 11 Sep 2015 20:32:32 +0000');
        }

        return $date;
    }

    /**
     * @param array<array-key, mixed> $data
     */
    public static function optionalRfc2822DateTime(array $data, string $key): ?\DateTimeImmutable
    {
        return null === ($data[$key] ?? null) ? null : self::rfc2822DateTime($data, $key);
    }

    /**
     * Like optionalRfc2822DateTime, but a string that is not a valid RFC 2822
     * date yields null. Real Date headers are often sloppy; a non-string value
     * still throws.
     *
     * @param array<array-key, mixed> $data
     */
    public static function lenientRfc2822DateTime(array $data, string $key): ?\DateTimeImmutable
    {
        if (!\is_string($data[$key] ?? null)) {
            return self::optionalRfc2822DateTime($data, $key);
        }

        try {
            return self::rfc2822DateTime($data, $key);
        } catch (InvalidPayloadException) {
            return null;
        }
    }

    /**
     * @param array<array-key, mixed> $data
     *
     * @return list<string>
     */
    public static function stringList(array $data, string $key): array
    {
        $value = self::required($data, $key);
        if (!\is_array($value) || !array_is_list($value) || array_filter($value, static fn ($v) => !\is_string($v))) {
            throw InvalidPayloadException::invalid($key, 'list<string>', $value);
        }

        return $value;
    }

    /**
     * @param array<array-key, mixed> $data
     *
     * @return list<string>|null
     */
    public static function optionalStringList(array $data, string $key): ?array
    {
        return null === ($data[$key] ?? null) ? null : self::stringList($data, $key);
    }

    /**
     * @param array<array-key, mixed> $data
     *
     * @return array<string, mixed>
     */
    public static function object(array $data, string $key): array
    {
        $value = self::required($data, $key);
        if (!\is_array($value) || ([] !== $value && array_is_list($value))) {
            throw InvalidPayloadException::invalid($key, 'object', $value);
        }

        return $value;
    }

    /**
     * @param array<array-key, mixed> $data
     *
     * @return array<string, mixed>|null
     */
    public static function optionalObject(array $data, string $key): ?array
    {
        return null === ($data[$key] ?? null) ? null : self::object($data, $key);
    }

    /**
     * @param array<array-key, mixed> $data
     *
     * @return list<array<string, mixed>>
     */
    public static function objectList(array $data, string $key): array
    {
        $value = self::required($data, $key);
        if (!\is_array($value) || !array_is_list($value) || array_filter($value, static fn ($v) => !\is_array($v))) {
            throw InvalidPayloadException::invalid($key, 'list<object>', $value);
        }

        return $value;
    }

    /**
     * @param array<array-key, mixed> $data
     *
     * @return list<array<string, mixed>>|null
     */
    public static function optionalObjectList(array $data, string $key): ?array
    {
        return null === ($data[$key] ?? null) ? null : self::objectList($data, $key);
    }

    /**
     * Reads an object and builds a model from it. A failure inside the factory is rethrown
     * with the key prepended to its path.
     *
     * @template T
     *
     * @param array<array-key, mixed>           $data
     * @param \Closure(array<string, mixed>): T $factory
     *
     * @return T
     */
    public static function nested(array $data, string $key, \Closure $factory): mixed
    {
        $object = self::object($data, $key);

        return self::prefixed($key, static fn () => $factory($object));
    }

    /**
     * @template T
     *
     * @param array<array-key, mixed>           $data
     * @param \Closure(array<string, mixed>): T $factory
     *
     * @return T|null
     */
    public static function optionalNested(array $data, string $key, \Closure $factory): mixed
    {
        return null === ($data[$key] ?? null) ? null : self::nested($data, $key, $factory);
    }

    /**
     * Reads a list of objects and builds a model from each. A failure inside the factory is
     * rethrown with "key[index]" prepended to its path.
     *
     * @template T
     *
     * @param array<array-key, mixed>           $data
     * @param \Closure(array<string, mixed>): T $factory
     *
     * @return list<T>
     */
    public static function nestedList(array $data, string $key, \Closure $factory): array
    {
        $models = [];
        foreach (self::objectList($data, $key) as $index => $object) {
            $models[] = self::prefixed(\sprintf('%s[%d]', $key, $index), static fn () => $factory($object));
        }

        return $models;
    }

    /**
     * @template T
     *
     * @param array<array-key, mixed>           $data
     * @param \Closure(array<string, mixed>): T $factory
     *
     * @return list<T>|null
     */
    public static function optionalNestedList(array $data, string $key, \Closure $factory): ?array
    {
        return null === ($data[$key] ?? null) ? null : self::nestedList($data, $key, $factory);
    }

    /**
     * A JSON object whose values are string lists, such as SES message tags.
     *
     * Unlike object(), a list-shaped array is accepted: json_decode(assoc) turns {"0":["a"]}
     * into [0 => ['a']], which is indistinguishable from a JSON array. Keys are cast to string,
     * but PHP turns numeric-string array keys back into ints, so a tag named "1" comes back
     * as int 1 at runtime.
     *
     * A value that is not a string list is reported under its own name, e.g. "tags.campaign".
     * Names are untrusted, so one that is overlong or has characters SES does not use in tag names
     * is reported as "<invalid name>"; the returned map always keeps the original name.
     *
     * @param array<array-key, mixed> $data
     *
     * @return array<array-key, list<string>>
     */
    public static function stringListMap(array $data, string $key): array
    {
        $map = [];
        $value = self::required($data, $key);
        if (!\is_array($value)) {
            throw InvalidPayloadException::invalid($key, 'object', $value);
        }

        foreach ($value as $name => $values) {
            $name = (string) $name;
            $label = 1 === preg_match('/^[A-Za-z0-9_:.-]{1,256}$/D', $name) ? $name : '<invalid name>';
            $map[$name] = self::prefixed($key, static fn () => self::stringList([$label => $values], $label));
        }

        return $map;
    }

    /**
     * @param array<array-key, mixed> $data
     *
     * @return array<string, list<string>>|null
     */
    public static function optionalStringListMap(array $data, string $key): ?array
    {
        return null === ($data[$key] ?? null) ? null : self::stringListMap($data, $key);
    }

    /**
     * @param array<array-key, mixed> $data
     */
    private static function required(array $data, string $key): mixed
    {
        if (!\array_key_exists($key, $data)) {
            throw InvalidPayloadException::missing($key);
        }

        return $data[$key];
    }

    /**
     * @template T
     *
     * @param \Closure(): T $build
     *
     * @return T
     */
    private static function prefixed(string $segment, \Closure $build): mixed
    {
        try {
            return $build();
        } catch (InvalidPayloadException $e) {
            throw $e->withPrefix($segment);
        }
    }

    private static function strictParse(string $format, string $value): ?\DateTimeImmutable
    {
        $date = \DateTimeImmutable::createFromFormat($format, $value);
        $errors = \DateTimeImmutable::getLastErrors();
        if (false === $date || (false !== $errors && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            return null;
        }

        return $date;
    }
}
