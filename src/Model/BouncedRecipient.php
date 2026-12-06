<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

readonly class BouncedRecipient
{
    public function __construct(
        public string $emailAddress,
        public ?string $action = null,
        public ?string $status = null,
        public ?string $diagnosticCode = null,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the bounced recipient object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            emailAddress: Payload::string($data, 'emailAddress'),
            action: Payload::optionalString($data, 'action'),
            status: Payload::optionalString($data, 'status'),
            diagnosticCode: Payload::optionalString($data, 'diagnosticCode'),
        );
    }
}
