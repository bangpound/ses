<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

readonly class Subscription
{
    public function __construct(
        public string $contactList,
        public \DateTimeInterface $timestamp,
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
            newTopicPreferences: TopicPreferences::fromArray(Payload::object($data, 'newTopicPreferences')),
            oldTopicPreferences: TopicPreferences::fromArray(Payload::object($data, 'oldTopicPreferences')),
        );
    }
}
