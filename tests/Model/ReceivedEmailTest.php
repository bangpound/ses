<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Model\Action;
use Bangpound\Ses\Model\CommonHeaders;
use Bangpound\Ses\Model\Header;
use Bangpound\Ses\Model\Mail;
use Bangpound\Ses\Model\Receipt;
use Bangpound\Ses\Model\ReceivedEmail;
use Bangpound\Ses\Model\Verdict;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ReceivedEmail::class)]
#[UsesClass(Action::class)]
#[UsesClass(InvalidPayloadException::class)]
#[UsesClass(\Bangpound\Ses\Payload::class)]
#[UsesClass(CommonHeaders::class)]
#[UsesClass(Header::class)]
#[UsesClass(Mail::class)]
#[UsesClass(Receipt::class)]
#[UsesClass(Verdict::class)]
final class ReceivedEmailTest extends TestCase
{
    public function testComposesReceiptMailAndContent(): void
    {
        $receipt = Fixtures::receipt();
        $mail = Fixtures::mail();

        $email = new ReceivedEmail('Received', $receipt, $mail, "From: sender@example.com\r\n\r\nBody");

        self::assertSame('Received', $email->notificationType);
        self::assertSame($receipt, $email->receipt);
        self::assertSame($mail, $email->mail);
        self::assertSame("From: sender@example.com\r\n\r\nBody", $email->content);
    }

    public function testContentIsNullWhenNotIncluded(): void
    {
        $email = new ReceivedEmail('Received', Fixtures::receipt(), Fixtures::mail(), null);

        self::assertNull($email->content);
    }

    public function testFromArrayBuildsEmailWithContentFromAwsExample(): void
    {
        $email = ReceivedEmail::fromArray(Fixtures::json('receiving/received-with-content'));

        self::assertSame('Received', $email->notificationType);
        self::assertSame('SNS', $email->receipt->action->type);
        self::assertSame(222, $email->receipt->processingTimeMillis);
        self::assertSame('d6iitobk75ur44p8kdnnp7g2n800', $email->mail->messageId);
        self::assertSame('Example subject', $email->mail->commonHeaders?->subject);
        self::assertNotNull($email->content);
        self::assertStringStartsWith('Return-Path: <', $email->content);
    }

    public function testFromArrayLeavesContentNullWhenAbsent(): void
    {
        $email = ReceivedEmail::fromArray(Fixtures::json('receiving/received'));

        self::assertSame('S3', $email->receipt->action->type);
        self::assertNull($email->content);
    }

    public function testFromArrayRequiresReceipt(): void
    {
        $data = Fixtures::json('receiving/received');
        unset($data['receipt']);

        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('receipt');

        ReceivedEmail::fromArray($data);
    }

    public function testFromArrayRejectsOtherNotificationType(): void
    {
        $data = Fixtures::json('receiving/received');
        $data['notificationType'] = 'Bounce';

        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('notificationType must be "Received"');

        ReceivedEmail::fromArray($data);
    }
}
