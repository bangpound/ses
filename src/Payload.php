<?php

declare(strict_types=1);

namespace Bangpound\Ses;

use Bangpound\Ses\Exception\InvalidPayloadException;

/**
 * Typed access to decoded SES JSON. Required readers throw when the key is
 * missing or has the wrong type; optional readers return null for a missing
 * or null key.
 *
 * @internal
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
    public static function dateTime(array $data, string $key): \DateTimeImmutable
    {
        $value = self::string($data, $key);
        try {
            return new \DateTimeImmutable($value);
        } catch (\Exception) {
            throw new InvalidPayloadException(\sprintf('Key "%s" must be a date, "%s" given.', $key, $value));
        }
    }

    /**
     * @param array<array-key, mixed> $data
     */
    public static function optionalDateTime(array $data, string $key): ?\DateTimeImmutable
    {
        return null === ($data[$key] ?? null) ? null : self::dateTime($data, $key);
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

        /* @var list<string> $value */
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

        /* @var array<string, mixed> $value */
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

        /* @var list<array<string, mixed>> $value */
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
     * A JSON object whose values are string lists, such as SES message tags.
     *
     * @param array<array-key, mixed> $data
     *
     * @return array<string, list<string>>
     */
    public static function stringListMap(array $data, string $key): array
    {
        $map = [];
        foreach (self::object($data, $key) as $name => $values) {
            $map[(string) $name] = self::stringList([$key => $values], $key);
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
}
