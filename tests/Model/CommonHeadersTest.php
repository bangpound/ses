<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Model\CommonHeaders;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(CommonHeaders::class)]
#[UsesClass(\Bangpound\Ses\Payload::class)]
#[UsesClass(\Bangpound\Ses\Exception\InvalidPayloadException::class)]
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

    public function testFromArrayWithReceivingPayload(): void
    {
        $data = Fixtures::json('receiving/received');
        \assert(\is_array($data['mail']) && \is_array($data['mail']['commonHeaders']));

        $headers = CommonHeaders::fromArray($data['mail']['commonHeaders']);

        self::assertSame('<61967230-7A45-4A9D-BEC9-87CBCF2211C9@example.com>', $headers->messageId);
        self::assertEquals(new \DateTimeImmutable('2015-09-11T20:32:32Z'), $headers->date);
        self::assertSame(['recipient@example.com'], $headers->to);
        self::assertSame(['sender@example.com'], $headers->from);
        self::assertSame('0000014fbe1c09cf-7cb9f704-7531-4e53-89a1-5fa9744f5eb6-000000@amazonses.com', $headers->returnPath);
        self::assertSame('Example subject', $headers->subject);
        self::assertNull($headers->cc);
        self::assertNull($headers->bcc);
        self::assertNull($headers->sender);
        self::assertNull($headers->replyTo);
    }

    public function testFromArrayWithoutDate(): void
    {
        $data = Fixtures::json('events/bounce');
        \assert(\is_array($data['mail']) && \is_array($data['mail']['commonHeaders']));

        $headers = CommonHeaders::fromArray($data['mail']['commonHeaders']);

        self::assertNull($headers->date);
        self::assertSame('Message sent from Amazon SES', $headers->subject);
    }

    public function testSparseCommonHeaders(): void
    {
        $headers = CommonHeaders::fromArray(['from' => ['a@example.com']]);

        self::assertNull($headers->messageId);
        self::assertNull($headers->subject);
        self::assertNull($headers->date);
        self::assertSame([], $headers->to);
        self::assertSame(['a@example.com'], $headers->from);
    }

    public function testUnparseableDateBecomesNull(): void
    {
        self::assertNull(CommonHeaders::fromArray(['date' => '13 Dec 26 10:00 GMT'])->date);
    }

    public function testNonStringDateStillThrows(): void
    {
        $this->expectException(\Bangpound\Ses\Exception\InvalidPayloadException::class);

        CommonHeaders::fromArray(['date' => 5]);
    }
}
