<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Model\Reject;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Reject::class)]
#[UsesClass(InvalidPayloadException::class)]
#[UsesClass(\Bangpound\Ses\Payload::class)]
final class RejectTest extends TestCase
{
    public function testExposesRejectReason(): void
    {
        $reject = new Reject(reason: 'Bad content');

        self::assertSame('Bad content', $reject->reason);
    }

    public function testFromArrayBuildsFromFixture(): void
    {
        $reject = Reject::fromArray(Fixtures::json('events/reject')['reject']);

        self::assertSame('Bad content', $reject->reason);
    }

    public function testFromArrayRequiresReason(): void
    {
        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('Missing required key "reason"');

        Reject::fromArray([]);
    }
}
