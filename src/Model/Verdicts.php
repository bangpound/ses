<?php

declare(strict_types=1);

namespace Bangpound\Ses\Model;

/**
 * The possible status values of a receipt verdict. What GRAY means depends on the verdict, so see
 * the AWS page for each one.
 *
 * @see https://docs.aws.amazon.com/ses/latest/dg/receiving-email-notifications-contents.html
 */
enum Verdicts: string
{
    case PASS = 'PASS';
    case FAIL = 'FAIL';
    case GRAY = 'GRAY';
    case PROCESSING_FAILED = 'PROCESSING_FAILED';
}
