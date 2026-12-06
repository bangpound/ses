<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

readonly class TopicSubscriptionStatus
{
    public function __construct(
        public string $topicName,
        public string $subscriptionStatus,
        public ?string $topicDefaultSubscriptionStatus = null,
    ) {
    }
}
