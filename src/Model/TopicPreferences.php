<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * The newTopicPreferences or oldTopicPreferences object of a Subscription event: the contact's
 * preferences after or before the change.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 */
readonly class TopicPreferences
{
    /**
     * @param bool                               $unsubscribeAll                 whether the contact unsubscribed from all topics in the list
     * @param list<TopicSubscriptionStatus>      $topicSubscriptionStatus
     * @param list<TopicSubscriptionStatus>|null $topicDefaultSubscriptionStatus
     */
    public function __construct(
        public bool $unsubscribeAll,
        public array $topicSubscriptionStatus,
        public ?array $topicDefaultSubscriptionStatus = null,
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
            topicDefaultSubscriptionStatus: null === ($default = Payload::optionalObjectList($data, 'topicDefaultSubscriptionStatus')) ? null : array_map(TopicSubscriptionStatus::fromArray(...), $default),
        );
    }
}
