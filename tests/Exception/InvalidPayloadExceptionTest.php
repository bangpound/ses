<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Exception;

use Bangpound\Ses\Exception\InvalidPayloadException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(InvalidPayloadException::class)]
final class InvalidPayloadExceptionTest extends TestCase
{
    public function testUnknownValueNamesKeyAndExpectedWithoutRawValue(): void
    {
        $e = InvalidPayloadException::unknownValue('status', 'PASS, FAIL');

        self::assertSame('Key "status" must be one of PASS, FAIL.', $e->getMessage());
    }

    public function testMissingNamesKey(): void
    {
        self::assertSame('Missing required key "mail".', InvalidPayloadException::missing('mail')->getMessage());
    }

    public function testInvalidNamesKeyExpectedAndGivenType(): void
    {
        self::assertSame('Key "size" must be int, string given.', InvalidPayloadException::invalid('size', 'int', 'x')->getMessage());
    }

    public function testInvalidFormatNamesKeyAndExpectedWithoutRawValue(): void
    {
        self::assertSame('Key "timestamp" must be a date: ISO 8601.', InvalidPayloadException::invalidFormat('timestamp', 'ISO 8601')->getMessage());
    }

    public function testTypeRequiresNamesTypeFieldValueAndMissingKey(): void
    {
        self::assertSame(
            'eventType "Bounce" requires key "bounce".',
            InvalidPayloadException::typeRequires('eventType', 'Bounce', 'bounce')->getMessage(),
        );
    }

    public function testReceivedNotificationPointsToReceivedEmail(): void
    {
        self::assertSame(
            'notificationType "Received" is an email receiving notification; use ReceivedEmail::fromArray().',
            InvalidPayloadException::receivedNotification()->getMessage(),
        );
    }

    public function testNotificationTypeMismatchNamesExpectedType(): void
    {
        self::assertSame('notificationType must be "Received".', InvalidPayloadException::notificationTypeMismatch('Received')->getMessage());
    }
}
