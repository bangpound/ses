<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

abstract class Verdict
{
    /**
     * @param Verdicts $status the verdict SES reported
     *
     * @todo Use an enum instead of string. Symfony Serializer tries to instantiate an enum.
     */
    public function __construct(public readonly Verdicts $status)
    {
    }
}
