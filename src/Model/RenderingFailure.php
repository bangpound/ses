<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

use Bangpound\Ses\Payload;

/**
 * The failure object of a "Rendering Failure" event (event publishing only); Event::$failure.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/event-publishing-retrieving-sns-contents.html
 */
readonly class RenderingFailure
{
    public function __construct(
        public string $templateName,
        public string $errorMessage,
    ) {
    }

    /**
     * @param array<array-key, mixed> $data the failure object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            templateName: Payload::string($data, 'templateName'),
            errorMessage: Payload::string($data, 'errorMessage'),
        );
    }
}
