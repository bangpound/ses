<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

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
}
