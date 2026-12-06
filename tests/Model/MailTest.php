<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Model\CommonHeaders;
use Bangpound\Ses\Model\Header;
use Bangpound\Ses\Model\Mail;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Mail::class)]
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
        self::assertSame('Test Subject', $mail->commonHeaders->subject);
        self::assertFalse($mail->headersTruncated);
    }
}
