<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Model\Bounce;
use Bangpound\Ses\Model\BouncedRecipient;
use Bangpound\Ses\Model\Click;
use Bangpound\Ses\Model\CommonHeaders;
use Bangpound\Ses\Model\ComplainedRecipient;
use Bangpound\Ses\Model\Complaint;
use Bangpound\Ses\Model\DelayedRecipient;
use Bangpound\Ses\Model\Delivery;
use Bangpound\Ses\Model\DeliveryDelay;
use Bangpound\Ses\Model\Event;
use Bangpound\Ses\Model\Header;
use Bangpound\Ses\Model\Mail;
use Bangpound\Ses\Model\Open;
use Bangpound\Ses\Model\Reject;
use Bangpound\Ses\Model\RenderingFailure;
use Bangpound\Ses\Model\Send;
use Bangpound\Ses\Model\Subscription;
use Bangpound\Ses\Model\TopicPreferences;
use Bangpound\Ses\Model\TopicSubscriptionStatus;
use Bangpound\Ses\Payload;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Event::class)]
#[UsesClass(InvalidPayloadException::class)]
#[UsesClass(Payload::class)]
#[UsesClass(Bounce::class)]
#[UsesClass(BouncedRecipient::class)]
#[UsesClass(Click::class)]
#[UsesClass(CommonHeaders::class)]
#[UsesClass(ComplainedRecipient::class)]
#[UsesClass(Complaint::class)]
#[UsesClass(DelayedRecipient::class)]
#[UsesClass(Delivery::class)]
#[UsesClass(DeliveryDelay::class)]
#[UsesClass(Header::class)]
#[UsesClass(Mail::class)]
#[UsesClass(Open::class)]
#[UsesClass(Reject::class)]
#[UsesClass(RenderingFailure::class)]
#[UsesClass(Send::class)]
#[UsesClass(Subscription::class)]
#[UsesClass(TopicPreferences::class)]
#[UsesClass(TopicSubscriptionStatus::class)]
final class EventFromArrayTest extends TestCase
{
    private const TYPE_PROPERTIES = ['bounce', 'complaint', 'delivery', 'send', 'reject', 'open', 'click', 'failure', 'deliveryDelay', 'subscription'];

    /**
     * @return iterable<string, array{string, string, string, class-string}>
     */
    public static function awsExamples(): iterable
    {
        yield 'Bounce' => ['events/bounce', 'Bounce', 'bounce', Bounce::class];
        yield 'Complaint' => ['events/complaint', 'Complaint', 'complaint', Complaint::class];
        yield 'Delivery' => ['events/delivery', 'Delivery', 'delivery', Delivery::class];
        yield 'Send' => ['events/send', 'Send', 'send', Send::class];
        yield 'Reject' => ['events/reject', 'Reject', 'reject', Reject::class];
        yield 'Open' => ['events/open', 'Open', 'open', Open::class];
        yield 'Click' => ['events/click', 'Click', 'click', Click::class];
        yield 'Rendering Failure' => ['events/rendering-failure', 'Rendering Failure', 'failure', RenderingFailure::class];
        yield 'DeliveryDelay' => ['events/delivery-delay', 'DeliveryDelay', 'deliveryDelay', DeliveryDelay::class];
        yield 'Subscription' => ['events/subscription', 'Subscription', 'subscription', Subscription::class];
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('awsExamples')]
    public function testFromArrayBuildsOnlyTheObjectForItsEventType(string $fixture, string $eventType, string $property, string $class): void
    {
        $this->assertBuildsOnlyTheObjectForItsType($fixture, $eventType, $property, $class);
    }

    /**
     * @param class-string $class
     */
    private function assertBuildsOnlyTheObjectForItsType(string $fixture, string $type, string $property, string $class): void
    {
        $event = Event::fromArray(Fixtures::json($fixture));

        self::assertSame($type, $event->eventType);
        self::assertInstanceOf(Mail::class, $event->mail);
        foreach (self::TYPE_PROPERTIES as $name) {
            if ($name === $property) {
                self::assertInstanceOf($class, $event->{$name}, $name);
            } else {
                self::assertNull($event->{$name}, $name);
            }
        }
    }

    public function testFromArrayReadsNestedValues(): void
    {
        $event = Event::fromArray(Fixtures::json('events/bounce'));

        self::assertSame('Permanent', $event->bounce?->bounceType);
        self::assertSame('Message sent from Amazon SES', $event->mail->commonHeaders?->subject);
    }

    public function testFromArrayRejectsMissingEventType(): void
    {
        $data = Fixtures::json('events/bounce');
        unset($data['eventType']);

        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('Missing required key "eventType"');

        Event::fromArray($data);
    }

    /**
     * Identity feedback notifications (no event publishing) name the type field notificationType.
     *
     * @return iterable<string, array{string, string, string, class-string}>
     */
    public static function awsNotificationExamples(): iterable
    {
        yield 'Bounce with DSN' => ['notifications/bounce-with-dsn', 'Bounce', 'bounce', Bounce::class];
        yield 'Bounce' => ['notifications/bounce', 'Bounce', 'bounce', Bounce::class];
        yield 'Complaint with feedback report' => ['notifications/complaint-with-feedback-report', 'Complaint', 'complaint', Complaint::class];
        yield 'Complaint' => ['notifications/complaint', 'Complaint', 'complaint', Complaint::class];
        yield 'Delivery' => ['notifications/delivery', 'Delivery', 'delivery', Delivery::class];
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('awsNotificationExamples')]
    public function testFromArrayAcceptsNotificationTypeInPlaceOfEventType(string $fixture, string $type, string $property, string $class): void
    {
        $this->assertBuildsOnlyTheObjectForItsType($fixture, $type, $property, $class);
    }

    public function testEventTypeWinsWhenBothKeysArePresent(): void
    {
        $data = Fixtures::json('events/bounce');
        $data['notificationType'] = 'Something else';

        self::assertSame('Bounce', Event::fromArray($data)->eventType);
    }

    public function testFromArrayRejectsMissingTypeNamingBothKeys(): void
    {
        $data = Fixtures::json('notifications/bounce');
        unset($data['notificationType']);

        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('Missing required key "eventType" (or "notificationType")');

        Event::fromArray($data);
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('awsExamples')]
    public function testFromArrayRejectsKnownEventTypeWithoutItsObject(string $fixture, string $eventType, string $property, string $class): void
    {
        $data = Fixtures::json($fixture);
        unset($data[$property]);

        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage(\sprintf('eventType "%s" requires key "%s"', $eventType, $property));

        Event::fromArray($data);
    }

    #[DataProvider('awsExamples')]
    public function testFromArrayRejectsKnownEventTypeWithNullObject(string $fixture, string $eventType, string $property, string $class): void
    {
        $data = Fixtures::json($fixture);
        $data[$property] = null;

        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage(\sprintf('eventType "%s" requires key "%s"', $eventType, $property));

        Event::fromArray($data);
    }

    #[DataProvider('awsNotificationExamples')]
    public function testFromArrayRejectsKnownNotificationTypeWithoutItsObject(string $fixture, string $type, string $property, string $class): void
    {
        $data = Fixtures::json($fixture);
        unset($data[$property]);

        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage(\sprintf('notificationType "%s" requires key "%s"', $type, $property));

        Event::fromArray($data);
    }

    public function testFromArrayAcceptsUnknownEventTypeWithoutAnyTypeObject(): void
    {
        $data = Fixtures::json('events/bounce');
        unset($data['bounce']);
        $data['eventType'] = 'SomethingNew';

        $event = Event::fromArray($data);

        self::assertSame('SomethingNew', $event->eventType);
        foreach (self::TYPE_PROPERTIES as $name) {
            self::assertNull($event->{$name}, $name);
        }
    }

    public function testFromArrayRejectsReceivedNotification(): void
    {
        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('notificationType "Received" is an email receiving notification');

        Event::fromArray(Fixtures::json('receiving/received'));
    }
}
