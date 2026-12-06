<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

/**
 * The dmarcVerdict object of an email receiving notification: the DMARC result.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/receiving-email-notifications-contents.html
 */
readonly class DmarcVerdict extends Verdict
{
}
