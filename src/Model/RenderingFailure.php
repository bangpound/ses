<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

readonly class RenderingFailure
{
    public function __construct(
        public string $templateName,
        public string $errorMessage,
    ) {
    }
}
