<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests\Exception;

use Bangpound\Ses\Exception\InvalidPayloadException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(InvalidPayloadException::class)]
final class InvalidPayloadExceptionTest extends TestCase
{
    public function testUnknownValueNamesKeyAndExpectedWithoutRawValue(): void
    {
        $e = InvalidPayloadException::unknownValue('status', 'PASS, FAIL');

        self::assertSame('Key "status" must be one of PASS, FAIL.', $e->getMessage());
    }
}
