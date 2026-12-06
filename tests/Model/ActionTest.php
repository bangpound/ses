<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Model\Action;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Action::class)]
final class ActionTest extends TestCase
{
    public function testExposesGivenFieldsAndDefaultsTheRestToNull(): void
    {
        $action = Fixtures::action();

        self::assertSame('S3', $action->type);
        self::assertSame('arn:aws:sns:us-east-1:012345678912:example-topic', $action->topicArn);
        self::assertSame('my-S3-bucket', $action->bucketName);
        self::assertSame('\\email', $action->objectKey);
        self::assertNull($action->encoding);
        self::assertNull($action->objectKeyPrefix);
        self::assertNull($action->smtpReplyCode);
        self::assertNull($action->statusCode);
        self::assertNull($action->message);
        self::assertNull($action->sender);
        self::assertNull($action->functionArn);
        self::assertNull($action->invocationType);
        self::assertNull($action->organizationArn);
    }
}
