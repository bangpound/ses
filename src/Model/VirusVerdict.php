<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

/**
 * The virusVerdict object of an email receiving notification: the virus scan result.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/receiving-email-notifications-contents.html
 */
readonly class VirusVerdict extends Verdict
{
}
