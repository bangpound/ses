<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

/**
 * The spamVerdict object of an email receiving notification: the spam scan result.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/receiving-email-notifications-contents.html
 */
readonly class SpamVerdict extends Verdict
{
}
