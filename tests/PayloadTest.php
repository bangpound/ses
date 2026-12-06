<?php

declare(strict_types=1);

namespace Bangpound\Ses\Tests;

use Bangpound\Ses\Exception\InvalidPayloadException;
use Bangpound\Ses\Payload;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Payload::class)]
#[CoversClass(InvalidPayloadException::class)]
final class PayloadTest extends TestCase
{
    public function testReadsTypedValues(): void
    {
        $data = [
            'name' => 'From',
            'count' => 406,
            'flag' => false,
            'at' => '2017-08-05T00:40:02.012Z',
            'list' => ['a@example.com', 'b@example.com'],
            'obj' => ['k' => 'v'],
            'objs' => [['k' => 1], ['k' => 2]],
            'map' => ['ses:configuration-set' => ['ConfigSet']],
        ];

        self::assertSame('From', Payload::string($data, 'name'));
        self::assertSame(406, Payload::int($data, 'count'));
        self::assertFalse(Payload::bool($data, 'flag'));
        self::assertEquals(new \DateTimeImmutable('2017-08-05T00:40:02.012Z'), Payload::dateTime($data, 'at'));
        self::assertSame(['a@example.com', 'b@example.com'], Payload::stringList($data, 'list'));
        self::assertSame(['k' => 'v'], Payload::object($data, 'obj'));
        self::assertSame([['k' => 1], ['k' => 2]], Payload::objectList($data, 'objs'));
        self::assertSame([['k' => 1], ['k' => 2]], Payload::optionalObjectList($data, 'objs'));
        self::assertSame(['ses:configuration-set' => ['ConfigSet']], Payload::stringListMap($data, 'map'));
    }

    public function testOptionalReadersReturnNullForMissingOrNullKeys(): void
    {
        $data = ['present' => null];

        self::assertNull(Payload::optionalString($data, 'missing'));
        self::assertNull(Payload::optionalString($data, 'present'));
        self::assertNull(Payload::optionalDateTime($data, 'missing'));
        self::assertNull(Payload::optionalStringList($data, 'missing'));
        self::assertNull(Payload::optionalObject($data, 'missing'));
        self::assertNull(Payload::optionalObjectList($data, 'missing'));
        self::assertNull(Payload::optionalObjectList($data, 'present'));
        self::assertNull(Payload::optionalStringListMap($data, 'missing'));
    }

    public function testBoolAcceptsSesStringBooleans(): void
    {
        self::assertTrue(Payload::bool(['v' => 'true'], 'v'));
        self::assertFalse(Payload::bool(['v' => 'false'], 'v'));
    }

    public function testMissingRequiredKeyThrows(): void
    {
        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('Missing required key "messageId"');

        Payload::string([], 'messageId');
    }

    public function testWrongTypeThrows(): void
    {
        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('Key "count" must be int, string given');

        Payload::int(['count' => '406'], 'count');
    }

    public function testListWithWrongElementTypeThrows(): void
    {
        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('Key "to" must be list<string>');

        Payload::stringList(['to' => ['a@example.com', 3]], 'to');
    }

    public function testUnparseableDateThrows(): void
    {
        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('Key "timestamp" must be a date');

        Payload::dateTime(['timestamp' => 'not a date'], 'timestamp');
    }

    public function testExceptionIsAnInvalidArgumentException(): void
    {
        self::assertInstanceOf(\InvalidArgumentException::class, InvalidPayloadException::missing('k'));
    }

    /**
     * @return iterable<string, array{string, mixed, string}>
     */
    public static function invalidValues(): iterable
    {
        yield 'string given int' => ['string', 42, 'Key "k" must be string, int given'];
        yield 'object given list' => ['object', ['a', 'b'], 'Key "k" must be object, array given'];
        yield 'object given string' => ['object', 'x', 'Key "k" must be object, string given'];
        yield 'objectList given scalars' => ['objectList', ['a'], 'Key "k" must be list<object>'];
        yield 'optionalObjectList given scalars' => ['optionalObjectList', ['a'], 'Key "k" must be list<object>'];
        yield 'bool given int' => ['bool', 1, 'Key "k" must be bool, int given'];
        yield 'stringListMap given non-list value' => ['stringListMap', ['tag' => 'v'], 'Key "k" must be list<string>'];
    }

    #[DataProvider('invalidValues')]
    public function testRejectsWrongTypes(string $reader, mixed $value, string $message): void
    {
        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage($message);

        Payload::{$reader}(['k' => $value], 'k');
    }
}
