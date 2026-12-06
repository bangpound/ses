<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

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
}
