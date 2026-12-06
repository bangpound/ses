<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Model\Subscription;
use Bangpound\Ses\Model\TopicPreferences;
use Bangpound\Ses\Model\TopicSubscriptionStatus;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Subscription::class)]
#[CoversClass(TopicPreferences::class)]
#[CoversClass(TopicSubscriptionStatus::class)]
#[UsesClass(InvalidPayloadException::class)]
#[UsesClass(\Bangpound\Ses\Payload::class)]
final class SubscriptionTest extends TestCase
{
    public function testExposesSubscriptionEventFields(): void
    {
        $subscription = new Subscription(
            contactList: 'ContactListName',
            timestamp: new \DateTimeImmutable('2022-01-12T01:00:17.910Z'),
            source: 'UnsubscribeHeader',
            newTopicPreferences: new TopicPreferences(
                unsubscribeAll: true,
                topicSubscriptionStatus: [
                    new TopicSubscriptionStatus(topicName: 'ExampleTopicName', subscriptionStatus: 'OptOut'),
                ],
            ),
            oldTopicPreferences: new TopicPreferences(
                unsubscribeAll: false,
                topicSubscriptionStatus: [
                    new TopicSubscriptionStatus(
                        topicName: 'ExampleTopicName',
                        subscriptionStatus: 'OptOut',
                        topicDefaultSubscriptionStatus: 'OptIn',
                    ),
                ],
            ),
        );

        self::assertSame('ContactListName', $subscription->contactList);
        self::assertEquals(new \DateTimeImmutable('2022-01-12T01:00:17.910Z'), $subscription->timestamp);
        self::assertSame('UnsubscribeHeader', $subscription->source);

        self::assertTrue($subscription->newTopicPreferences->unsubscribeAll);
        self::assertCount(1, $subscription->newTopicPreferences->topicSubscriptionStatus);
        $new = $subscription->newTopicPreferences->topicSubscriptionStatus[0];
        self::assertSame('ExampleTopicName', $new->topicName);
        self::assertSame('OptOut', $new->subscriptionStatus);
        self::assertNull($new->topicDefaultSubscriptionStatus);

        self::assertFalse($subscription->oldTopicPreferences->unsubscribeAll);
        $old = $subscription->oldTopicPreferences->topicSubscriptionStatus[0];
        self::assertSame('OptIn', $old->topicDefaultSubscriptionStatus);
    }

    public function testFromArrayBuildsFromFixture(): void
    {
        $subscription = Subscription::fromArray(Fixtures::json('events/subscription')['subscription']);

        self::assertSame('ContactListName', $subscription->contactList);
        self::assertEquals(new \DateTimeImmutable('2022-01-12T01:00:17.910Z'), $subscription->timestamp);
        self::assertSame('UnsubscribeHeader', $subscription->source);

        self::assertTrue($subscription->newTopicPreferences->unsubscribeAll);
        self::assertCount(1, $subscription->newTopicPreferences->topicSubscriptionStatus);
        $new = $subscription->newTopicPreferences->topicSubscriptionStatus[0];
        self::assertSame('ExampleTopicName', $new->topicName);
        self::assertSame('OptOut', $new->subscriptionStatus);
        self::assertNull($new->topicDefaultSubscriptionStatus);

        self::assertFalse($subscription->oldTopicPreferences->unsubscribeAll);
        self::assertCount(1, $subscription->oldTopicPreferences->topicSubscriptionStatus);
        self::assertSame('OptOut', $subscription->oldTopicPreferences->topicSubscriptionStatus[0]->subscriptionStatus);
    }

    public function testTopicSubscriptionStatusReadsOptionalDefault(): void
    {
        $status = TopicSubscriptionStatus::fromArray([
            'topicName' => 'T',
            'subscriptionStatus' => 'OptOut',
            'topicDefaultSubscriptionStatus' => 'OptIn',
        ]);

        self::assertSame('OptIn', $status->topicDefaultSubscriptionStatus);
    }

    public function testTopicPreferencesRequiresUnsubscribeAll(): void
    {
        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('Missing required key "unsubscribeAll"');

        TopicPreferences::fromArray(['topicSubscriptionStatus' => []]);
    }

    public function testFromArrayRequiresContactList(): void
    {
        $data = Fixtures::json('events/subscription')['subscription'];
        unset($data['contactList']);

        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('Missing required key "contactList"');

        Subscription::fromArray($data);
    }
}
