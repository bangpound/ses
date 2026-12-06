<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Model\Bounce;
use Bangpound\Ses\Model\BouncedRecipient;
use Bangpound\Ses\Model\CommonHeaders;
use Bangpound\Ses\Model\Event;
use Bangpound\Ses\Model\Header;
use Bangpound\Ses\Model\Mail;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Event::class)]
#[UsesClass(Bounce::class)]
#[UsesClass(BouncedRecipient::class)]
#[UsesClass(CommonHeaders::class)]
#[UsesClass(Header::class)]
#[UsesClass(Mail::class)]
final class EventTest extends TestCase
{
    public function testCarriesOnlyTheObjectForItsEventType(): void
    {
        $mail = Fixtures::mail();
        $bounce = new Bounce(
            bounceType: 'Permanent',
            bounceSubType: 'General',
            bouncedRecipients: [new BouncedRecipient(emailAddress: 'recipient@example.com')],
            timestamp: new \DateTimeImmutable('2017-08-05T00:41:02.669Z'),
            feedbackId: 'feedback-id',
        );

        $event = new Event(eventType: 'Bounce', mail: $mail, bounce: $bounce);

        self::assertSame('Bounce', $event->eventType);
        self::assertSame($mail, $event->mail);
        self::assertSame($bounce, $event->bounce);
        self::assertNull($event->complaint);
        self::assertNull($event->delivery);
        self::assertNull($event->send);
        self::assertNull($event->reject);
        self::assertNull($event->open);
        self::assertNull($event->click);
        self::assertNull($event->failure);
        self::assertNull($event->deliveryDelay);
        self::assertNull($event->subscription);
    }
}
