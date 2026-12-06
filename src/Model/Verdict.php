<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

abstract readonly class Verdict
{
    /**
     * @param Verdicts $status the verdict SES reported
     */
    public function __construct(public Verdicts $status)
    {
    }
}
