<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Model\CommonHeaders;
use Bangpound\Ses\Model\Header;
use Bangpound\Ses\Model\Mail;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Mail::class)]
#[UsesClass(InvalidPayloadException::class)]
#[UsesClass(\Bangpound\Ses\Payload::class)]
#[UsesClass(CommonHeaders::class)]
#[UsesClass(Header::class)]
final class MailTest extends TestCase
{
    public function testExposesMessageMetadata(): void
    {
        $mail = Fixtures::mail();

        self::assertSame(['recipient@example.com'], $mail->destination);
        self::assertSame('o3vrnil0e2ic28trm7dfhrc2v0clambda4nbp0g1', $mail->messageId);
        self::assertSame('sender@example.com', $mail->source);
        self::assertEquals(new \DateTimeImmutable('2015-09-11T20:32:33.936Z'), $mail->timestamp);
        self::assertCount(2, $mail->headers);
        self::assertSame('Return-Path', $mail->headers[0]->name);
        self::assertSame('Test Subject', $mail->commonHeaders?->subject);
        self::assertFalse($mail->headersTruncated);
    }

    public function testSendingFieldsDefaultToNullForReceivedMail(): void
    {
        $mail = Fixtures::mail();

        self::assertNull($mail->sourceArn);
        self::assertNull($mail->sendingAccountId);
        self::assertNull($mail->tags);
    }

    public function testExposesEventPublishingSendingFields(): void
    {
        $mail = new Mail(
            destination: ['recipient@example.com'],
            messageId: 'EXAMPLE7c191be45-e9aedb9a-02f9-4d12-a87d-dd0099a07f8a-000000',
            source: 'sender@example.com',
            timestamp: new \DateTimeImmutable('2017-08-05T00:41:02.669Z'),
            headers: [],
            commonHeaders: Fixtures::commonHeaders(),
            headersTruncated: false,
            sourceArn: 'arn:aws:ses:us-east-1:123456789012:identity/sender@example.com',
            sendingAccountId: '123456789012',
            tags: ['ses:configuration-set' => ['ConfigSet'], 'ses:source-ip' => ['192.0.2.0']],
        );

        self::assertSame('arn:aws:ses:us-east-1:123456789012:identity/sender@example.com', $mail->sourceArn);
        self::assertSame('123456789012', $mail->sendingAccountId);
        self::assertSame(['ses:configuration-set' => ['ConfigSet'], 'ses:source-ip' => ['192.0.2.0']], $mail->tags);
    }

    public function testCommonHeadersAreOptionalBecauseSomeEventsOmitThem(): void
    {
        $mail = new Mail(
            destination: ['recipient@example.com'],
            messageId: 'EXAMPLE7c191be45-e9aedb9a-02f9-4d12-a87d-dd0099a07f8a-000000',
            source: 'sender@example.com',
            timestamp: new \DateTimeImmutable('2020-06-16T00:15:40.641Z'),
            headers: [],
            commonHeaders: null,
            headersTruncated: false,
        );

        self::assertSame([], $mail->headers);
        self::assertNull($mail->commonHeaders);
    }

    public function testFromArrayWithEventPublishingPayload(): void
    {
        $data = Fixtures::json('events/bounce');
        \assert(\is_array($data['mail']));

        $mail = Mail::fromArray($data['mail']);

        self::assertSame('EXAMPLE7c191be45-e9aedb9a-02f9-4d12-a87d-dd0099a07f8a-000000', $mail->messageId);
        self::assertSame('Sender Name <sender@example.com>', $mail->source);
        self::assertEquals(new \DateTimeImmutable('2017-08-05T00:40:02.012Z'), $mail->timestamp);
        self::assertSame(['recipient@example.com'], $mail->destination);
        self::assertFalse($mail->headersTruncated);
        self::assertCount(5, $mail->headers);
        self::assertEquals(new Header('Subject', 'Message sent from Amazon SES'), $mail->headers[2]);
        self::assertSame('Message sent from Amazon SES', $mail->commonHeaders?->subject);
        self::assertSame('arn:aws:ses:us-east-1:123456789012:identity/sender@example.com', $mail->sourceArn);
        self::assertSame('123456789012', $mail->sendingAccountId);
        self::assertSame(['ConfigSet'], $mail->tags['ses:configuration-set'] ?? null);
    }

    public function testFromArrayAcceptsNumericTagNames(): void
    {
        $data = Fixtures::json('events/send');
        $data['mail']['tags'] = json_decode('{"0":["a"],"1":["b"]}', true, flags: \JSON_THROW_ON_ERROR);

        self::assertSame([0 => ['a'], 1 => ['b']], Mail::fromArray($data['mail'])->tags);
    }

    #[DataProvider('invalidTags')]
    public function testInvalidTagErrorPathNamesTheTag(string $tags, string $path, string $message): void
    {
        $data = Fixtures::json('events/bounce');
        $data['mail']['tags'] = json_decode($tags, true, flags: \JSON_THROW_ON_ERROR);

        try {
            Mail::fromArray($data['mail']);
            self::fail('Expected InvalidPayloadException');
        } catch (InvalidPayloadException $e) {
            self::assertSame($path, $e->path);
            self::assertSame($message, $e->getMessage());
        }
    }

    /**
     * @return iterable<string, array{string, string, string}>
     */
    public static function invalidTags(): iterable
    {
        yield 'non-string in list' => ['{"ok":["a"],"campaign":[1]}', 'tags.campaign', 'tags: Key "campaign" must be list<string>, array given.'];
        yield 'numeric tag name' => ['{"42":"x"}', 'tags.42', 'tags: Key "42" must be list<string>, string given.'];
        yield 'SES tag name' => ['{"ses:from-domain":"x"}', 'tags.ses:from-domain', 'tags: Key "ses:from-domain" must be list<string>, string given.'];
        yield 'longest name' => ['{"'.str_repeat('a', 256).'":"x"}', 'tags.'.str_repeat('a', 256), 'tags: Key "'.str_repeat('a', 256).'" must be list<string>, string given.'];
        $invalid = 'tags: Key "<invalid name>" must be list<string>, string given.';
        yield 'newline in name' => ['{"x\\n[CRITICAL] forged":"x"}', 'tags.<invalid name>', $invalid];
        yield 'trailing newline in name' => ['{"x\\n":"x"}', 'tags.<invalid name>', $invalid];
        yield 'overlong name' => ['{"'.str_repeat('a', 257).'":"x"}', 'tags.<invalid name>', $invalid];
        yield 'empty name' => ['{"":"x"}', 'tags.<invalid name>', $invalid];
    }

    public function testFromArrayWithoutHeaders(): void
    {
        $data = Fixtures::json('events/delivery-delay');
        \assert(\is_array($data['mail']));

        $mail = Mail::fromArray($data['mail']);

        self::assertSame([], $mail->headers);
        self::assertNull($mail->commonHeaders);
    }

    public function testFromArrayWithReceivingPayload(): void
    {
        $data = Fixtures::json('receiving/received');
        \assert(\is_array($data['mail']));

        $mail = Mail::fromArray($data['mail']);

        self::assertSame('Example subject', $mail->commonHeaders?->subject);
        self::assertNull($mail->sourceArn);
        self::assertNull($mail->sendingAccountId);
        self::assertNull($mail->tags);
    }

    public function testFromArrayRejectsMissingRequiredKey(): void
    {
        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('Missing required key "messageId"');

        $data = Fixtures::json('events/bounce');
        \assert(\is_array($data['mail']));
        unset($data['mail']['messageId']);

        Mail::fromArray($data['mail']);
    }

    public function testFromArrayReadsNotificationOnlyFields(): void
    {
        $data = Fixtures::json('notifications/bounce');
        \assert(\is_array($data['mail']));

        $mail = Mail::fromArray($data['mail']);

        self::assertSame('127.0.3.0', $mail->sourceIp);
        self::assertSame('IAM_user_or_role_name', $mail->callerIdentity);
    }

    public function testNotificationOnlyFieldsAreNullForEventPublishing(): void
    {
        $data = Fixtures::json('events/bounce');
        \assert(\is_array($data['mail']));

        $mail = Mail::fromArray($data['mail']);

        self::assertNull($mail->sourceIp);
        self::assertNull($mail->callerIdentity);
    }

    public function testNotificationWithoutHeadersParses(): void
    {
        $data = Fixtures::json('notifications/delivery');
        \assert(\is_array($data['mail']));
        unset($data['mail']['headers'], $data['mail']['commonHeaders'], $data['mail']['headersTruncated']);

        $mail = Mail::fromArray($data['mail']);

        self::assertNull($mail->headersTruncated);
        self::assertSame([], $mail->headers);
        self::assertNull($mail->commonHeaders);
    }
}
