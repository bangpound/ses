<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Model;

use Bangpound\Ses\Model\Header;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Header::class)]
final class HeaderTest extends TestCase
{
    public function testExposesNameAndValue(): void
    {
        $header = new Header('Subject', 'Test Subject');

        self::assertSame('Subject', $header->name);
        self::assertSame('Test Subject', $header->value);
    }
}
