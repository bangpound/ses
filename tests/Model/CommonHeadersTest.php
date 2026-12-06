<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Model\CommonHeaders;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(CommonHeaders::class)]
final class CommonHeadersTest extends TestCase
{
    public function testExposesParsedHeaders(): void
    {
        $headers = Fixtures::commonHeaders();

        self::assertSame('<CAJ1example@mail.gmail.com>', $headers->messageId);
        self::assertEquals(new \DateTimeImmutable('2015-10-07T19:34:56Z'), $headers->date);
        self::assertSame(['recipient@example.com'], $headers->to);
        self::assertNull($headers->cc);
        self::assertNull($headers->bcc);
        self::assertSame(['Jane Doe <sender@example.com>'], $headers->from);
        self::assertNull($headers->sender);
        self::assertSame('sender@example.com', $headers->returnPath);
        self::assertNull($headers->replyTo);
        self::assertSame('Test Subject', $headers->subject);
    }

    public function testDateIsOptionalBecauseEventPublishingOmitsIt(): void
    {
        $headers = new CommonHeaders(
            messageId: 'EXAMPLE7c191be45-e9aedb9a-02f9-4d12-a87d-dd0099a07f8a-000000',
            date: null,
            to: ['recipient@example.com'],
            cc: null,
            bcc: null,
            from: ['Sender Name <sender@example.com>'],
            sender: null,
            returnPath: null,
            replyTo: null,
            subject: 'Message sent from Amazon SES',
        );

        self::assertNull($headers->date);
    }
}
