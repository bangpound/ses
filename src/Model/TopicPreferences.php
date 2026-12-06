<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

readonly class TopicPreferences
{
    /**
     * @param list<TopicSubscriptionStatus> $topicSubscriptionStatus
     */
    public function __construct(
        public bool $unsubscribeAll,
        public array $topicSubscriptionStatus,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the topic preferences object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            unsubscribeAll: Payload::bool($data, 'unsubscribeAll'),
            topicSubscriptionStatus: array_map(TopicSubscriptionStatus::fromArray(...), Payload::objectList($data, 'topicSubscriptionStatus')),
        );
    }
}
