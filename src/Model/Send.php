<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

/**
 * The send object of a Send event (event publishing only).
 *
 * SES documents this object as always empty: the event type itself says everything, so there are
 * no fields to model. It exists so that Event::$send is non-null exactly when a send object was present.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 */
readonly class Send
{
    /**
     * @param array<array-key, mixed> $data the send object
     */
    public static function fromArray(array $data): self
    {
        return new self();
    }
}
