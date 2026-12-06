<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Model\Action;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Action::class)]
#[UsesClass(InvalidPayloadException::class)]
#[UsesClass(\Bangpound\Ses\Payload::class)]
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

    public function testFromArrayBuildsS3ActionFromAwsExample(): void
    {
        $data = Fixtures::json('receiving/received');
        $action = Action::fromArray($data['receipt']['action']);

        self::assertSame('S3', $action->type);
        self::assertSame('arn:aws:sns:us-east-1:012345678912:example-topic', $action->topicArn);
        self::assertSame('my-S3-bucket', $action->bucketName);
        self::assertSame('d6iitobk75ur44p8kdnnp7g2n800', $action->objectKey);
        self::assertNull($action->message);
    }

    public function testFromArrayReadsEveryOptionalField(): void
    {
        $action = Action::fromArray([
            'type' => 'Bounce',
            'topicArn' => 'topic',
            'encoding' => 'UTF-8',
            'bucketName' => 'bucket',
            'objectKey' => 'key',
            'objectKeyPrefix' => 'prefix',
            'smtpReplyCode' => '550',
            'statusCode' => '5.1.1',
            'message' => 'Mailbox does not exist',
            'sender' => 'postmaster@example.com',
            'functionArn' => 'fn',
            'invocationType' => 'Event',
            'organizationArn' => 'org',
        ]);

        self::assertEquals(new Action('Bounce', 'topic', 'UTF-8', 'bucket', 'key', 'prefix', '550', '5.1.1', 'Mailbox does not exist', 'postmaster@example.com', 'fn', 'Event', 'org'), $action);
    }

    public function testFromArrayRequiresType(): void
    {
        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('type');

        Action::fromArray(['topicArn' => 'topic']);
    }
}
