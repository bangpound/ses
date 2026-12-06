<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * One topic and its subscription status inside TopicPreferences.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 */
readonly class TopicSubscriptionStatus
{
    /**
     * @param string $subscriptionStatus OptIn (subscribed) or OptOut (unsubscribed)
     */
    public function __construct(
        public string $topicName,
        public string $subscriptionStatus,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the topic subscription status object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            topicName: Payload::string($data, 'topicName'),
            subscriptionStatus: Payload::string($data, 'subscriptionStatus'),
        );
    }
}
