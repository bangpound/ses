<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Payload;

/**
 * An Amazon SES email sending event: the top-level JSON object of an event-publishing record
 * or of an identity feedback notification (bounce, complaint or delivery).
 *
 * Exactly the per-type object matching eventType is set; the others are null. The type field is
 * named eventType when event publishing is set up and notificationType for identity feedback
 * notifications.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 * @see https://docs.aws.amazon.com/ses/latest/dg/notification-contents.html
 */
readonly class Event
{
    public function __construct(
        public string $eventType,
        public Mail $mail,
        public ?Bounce $bounce = null,
        public ?Complaint $complaint = null,
        public ?Delivery $delivery = null,
        public ?Send $send = null,
        public ?Reject $reject = null,
        public ?Open $open = null,
        public ?Click $click = null,
        public ?RenderingFailure $failure = null,
        public ?DeliveryDelay $deliveryDelay = null,
        public ?Subscription $subscription = null,
    ) {
    }

    /**
     * Builds an event from a decoded SES event-publishing record, or from an
     * identity feedback notification, which names the type field notificationType.
     *
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            eventType: self::type($data),
            mail: Mail::fromArray(Payload::object($data, 'mail')),
            bounce: self::optional($data, 'bounce', Bounce::fromArray(...)),
            complaint: self::optional($data, 'complaint', Complaint::fromArray(...)),
            delivery: self::optional($data, 'delivery', Delivery::fromArray(...)),
            send: self::optional($data, 'send', Send::fromArray(...)),
            reject: self::optional($data, 'reject', Reject::fromArray(...)),
            open: self::optional($data, 'open', Open::fromArray(...)),
            click: self::optional($data, 'click', Click::fromArray(...)),
            failure: self::optional($data, 'failure', RenderingFailure::fromArray(...)),
            deliveryDelay: self::optional($data, 'deliveryDelay', DeliveryDelay::fromArray(...)),
            subscription: self::optional($data, 'subscription', Subscription::fromArray(...)),
        );
    }

    /**
     * @template T
     *
     * @param array<array-key, mixed>           $data
     * @param \Closure(array<string, mixed>): T $factory
     *
     * @return T|null
     */
    private static function optional(array $data, string $key, \Closure $factory): mixed
    {
        $object = Payload::optionalObject($data, $key);

        return null === $object ? null : $factory($object);
    }

    /**
     * @param array<array-key, mixed> $data
     */
    private static function type(array $data): string
    {
        foreach (['eventType', 'notificationType'] as $key) {
            if (\array_key_exists($key, $data)) {
                return Payload::string($data, $key);
            }
        }

        throw new InvalidPayloadException('Missing required key "eventType" (or "notificationType").');
    }
}
