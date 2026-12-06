<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Model\Send;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Send::class)]
final class SendTest extends TestCase
{
    public function testFromArrayAcceptsTheEmptySendObject(): void
    {
        $data = Fixtures::json('events/send')['send'];

        self::assertSame([], $data);
        self::assertEquals(new Send(), Send::fromArray($data));
    }
}
