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

    public function testLeafErrorPathIsTheKey(): void
    {
        $e = InvalidPayloadException::missing('timestamp');

        self::assertSame('timestamp', $e->path);
        self::assertSame('Missing required key "timestamp".', $e->getMessage());
        self::assertNull($e->getPrevious());
    }

    public function testWithPrefixQualifiesPathAndMessageAndKeepsPrevious(): void
    {
        $leaf = InvalidPayloadException::missing('emailAddress');
        $inner = $leaf->withPrefix('bouncedRecipients[1]');
        $outer = $inner->withPrefix('bounce');

        self::assertSame('bounce.bouncedRecipients[1].emailAddress', $outer->path);
        self::assertSame('bounce.bouncedRecipients[1]: Missing required key "emailAddress".', $outer->getMessage());
        self::assertSame($inner, $outer->getPrevious());
        self::assertSame($leaf, $inner->getPrevious());
    }

    public function testTypeErrorsCarryThePathOfTheOffendingKey(): void
    {
        self::assertSame('bounce', InvalidPayloadException::typeRequires('eventType', 'Bounce', 'bounce')->path);
        self::assertSame('notificationType', InvalidPayloadException::receivedNotification()->path);
        self::assertSame('notificationType', InvalidPayloadException::notificationTypeMismatch('Received')->path);
    }
}
