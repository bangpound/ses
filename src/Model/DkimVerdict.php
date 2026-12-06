<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

/**
 * The dkimVerdict object of an email receiving notification: the DKIM result.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/receiving-email-notifications-contents.html
 */
readonly class DkimVerdict extends Verdict
{
}
