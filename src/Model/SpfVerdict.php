<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

/**
 * The spfVerdict object of an email receiving notification: the SPF result.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/receiving-email-notifications-contents.html
 */
readonly class SpfVerdict extends Verdict
{
}
