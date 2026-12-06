<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

readonly class ReceivedEmail
{
    public function __construct(
        public string $notificationType,
        public Receipt $receipt,
        public Mail $mail,
        public ?string $content,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the receiving notification
     */
    public static function fromArray(array $data): self
    {
        return new self(
            notificationType: Payload::string($data, 'notificationType'),
            receipt: Receipt::fromArray(Payload::object($data, 'receipt')),
            mail: Mail::fromArray(Payload::object($data, 'mail')),
            content: Payload::optionalString($data, 'content'),
        );
    }
}
