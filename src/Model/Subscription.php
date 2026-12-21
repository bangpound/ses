<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * The subscription object of a Subscription event (event publishing only): a change to a contact's
 * topic subscription preferences.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 */
readonly class Subscription
{
    public function __construct(
        public string $contactList,
        public \DateTimeImmutable $timestamp,
        public string $source,
        public TopicPreferences $newTopicPreferences,
        public TopicPreferences $oldTopicPreferences,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the subscription object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            contactList: Payload::string($data, 'contactList'),
            timestamp: Payload::dateTime($data, 'timestamp'),
            source: Payload::string($data, 'source'),
            newTopicPreferences: Payload::nested($data, 'newTopicPreferences', TopicPreferences::fromArray(...)),
            oldTopicPreferences: Payload::nested($data, 'oldTopicPreferences', TopicPreferences::fromArray(...)),
        );
    }
}
