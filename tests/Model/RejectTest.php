<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Model\Reject;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Reject::class)]
final class RejectTest extends TestCase
{
    public function testExposesRejectReason(): void
    {
        $reject = new Reject(reason: 'Bad content');

        self::assertSame('Bad content', $reject->reason);
    }
}
