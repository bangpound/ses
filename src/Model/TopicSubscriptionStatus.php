<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

readonly class TopicSubscriptionStatus
{
    public function __construct(
        public string $topicName,
        public string $subscriptionStatus,
        public ?string $topicDefaultSubscriptionStatus = null,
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
            topicDefaultSubscriptionStatus: Payload::optionalString($data, 'topicDefaultSubscriptionStatus'),
        );
    }
}
