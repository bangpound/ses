<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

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
}
