<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Model\Action;
use Bangpound\Ses\Model\CommonHeaders;
use Bangpound\Ses\Model\DkimVerdict;
use Bangpound\Ses\Model\DmarcVerdict;
use Bangpound\Ses\Model\Header;
use Bangpound\Ses\Model\Mail;
use Bangpound\Ses\Model\Receipt;
use Bangpound\Ses\Model\SpamVerdict;
use Bangpound\Ses\Model\SpfVerdict;
use Bangpound\Ses\Model\Verdicts;
use Bangpound\Ses\Model\VirusVerdict;

/**
 * Model instances built from the example payloads in the Amazon SES documentation.
 */
final class Fixtures
{
    public static function commonHeaders(): CommonHeaders
    {
        return new CommonHeaders(
            messageId: '<CAJ1example@mail.gmail.com>',
            date: new \DateTimeImmutable('Wed, 7 Oct 2015 12:34:56 -0700'),
            to: ['recipient@example.com'],
            cc: null,
            bcc: null,
            from: ['Jane Doe <sender@example.com>'],
            sender: null,
            returnPath: 'sender@example.com',
            replyTo: null,
            subject: 'Test Subject',
        );
    }

    public static function mail(): Mail
    {
        return new Mail(
            destination: ['recipient@example.com'],
            messageId: 'o3vrnil0e2ic28trm7dfhrc2v0clambda4nbp0g1',
            source: 'sender@example.com',
            timestamp: new \DateTimeImmutable('2015-09-11T20:32:33.936Z'),
            headers: [
                new Header('Return-Path', '<sender@example.com>'),
                new Header('Subject', 'Test Subject'),
            ],
            commonHeaders: self::commonHeaders(),
            headersTruncated: false,
        );
    }

    public static function action(): Action
    {
        return new Action(
            type: 'S3',
            topicArn: 'arn:aws:sns:us-east-1:012345678912:example-topic',
            bucketName: 'my-S3-bucket',
            objectKey: '\\email',
        );
    }

    public static function receipt(): Receipt
    {
        return new Receipt(
            action: self::action(),
            dkimVerdict: new DkimVerdict(Verdicts::PASS),
            dmarcPolicy: 'reject',
            dmarcVerdict: new DmarcVerdict(Verdicts::GRAY),
            processingTimeMillis: 574,
            recipients: ['recipient@example.com'],
            spamVerdict: new SpamVerdict(Verdicts::PASS),
            spfVerdict: new SpfVerdict(Verdicts::PASS),
            timestamp: new \DateTimeImmutable('2015-09-11T20:32:33.936Z'),
            virusVerdict: new VirusVerdict(Verdicts::PASS),
        );
    }

    /**
     * Decoded AWS example payload from tests/fixtures, e.g. "events/bounce".
     *
     * @return array<string, mixed>
     */
    public static function json(string $name): array
    {
        $data = json_decode((string) file_get_contents(__DIR__.'/../fixtures/'.$name.'.json'), true, flags: \JSON_THROW_ON_ERROR);
        \assert(\is_array($data));

        /* @var array<string, mixed> $data */
        return $data;
    }
}
