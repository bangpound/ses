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

    public function testStringListMapAcceptsNumericTagNames(): void
    {
        $data = json_decode('{"tags":{"0":["a"],"1":["b"]},"sparse":{"42":["c"],"x":["d"]}}', true, flags: \JSON_THROW_ON_ERROR);

        self::assertSame([0 => ['a'], 1 => ['b']], Payload::stringListMap($data, 'tags'));
        self::assertSame([42 => ['c'], 'x' => ['d']], Payload::stringListMap($data, 'sparse'));
        self::assertSame([], Payload::stringListMap(['tags' => []], 'tags'));
    }

    public function testStringListMapRejectsNonArray(): void
    {
        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage('Key "k" must be object');

        Payload::stringListMap(['k' => 'x'], 'k');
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

    public function testOptionalBool(): void
    {
        self::assertNull(Payload::optionalBool([], 'v'));
        self::assertNull(Payload::optionalBool(['v' => null], 'v'));
        self::assertTrue(Payload::optionalBool(['v' => 'true'], 'v'));
        self::assertFalse(Payload::optionalBool(['v' => false], 'v'));
    }

    public function testOptionalBoolRejectsWrongType(): void
    {
        $this->expectException(InvalidPayloadException::class);

        Payload::optionalBool(['v' => 5], 'v');
    }

    public function testLenientRfc2822DateTime(): void
    {
        self::assertNull(Payload::lenientRfc2822DateTime([], 'd'));
        self::assertNull(Payload::lenientRfc2822DateTime(['d' => '13 Dec 26 10:00 GMT'], 'd'));
        self::assertNull(Payload::lenientRfc2822DateTime(['d' => 'Mon, 11 Sep 2015 20:32:32 +0000'], 'd'));
        self::assertSame('2015-09-11', Payload::lenientRfc2822DateTime(['d' => 'Fri, 11 Sep 2015 20:32:32 +0000'], 'd')?->format('Y-m-d'));
    }

    public function testLenientRfc2822DateTimeStillRejectsNonString(): void
    {
        $this->expectException(InvalidPayloadException::class);

        Payload::lenientRfc2822DateTime(['d' => 5], 'd');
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

    #[DataProvider('rejectedTimestamps')]
    public function testDateTimeRejectsNonIso8601(string $value): void
    {
        $this->expectException(InvalidPayloadException::class);

        Payload::dateTime(['at' => $value], 'at');
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function rejectedTimestamps(): iterable
    {
        yield 'now' => ['now'];
        yield 'empty' => [''];
        yield 'relative' => ['+1 year'];
        yield 'tomorrow' => ['tomorrow'];
        yield 'unix' => ['@0'];
        yield 'no offset' => ['2015-09-11 20:32:33'];
        yield 'two spaces before offset' => ['2018-10-08T14:05:45  +0000'];
        yield 'space before Z fraction junk' => ['2018-10-08T14:05:45 +00'];
        yield 'T but no offset' => ['2015-09-11T20:32:33'];
        yield 'month 13' => ['2015-13-01T00:00:00Z'];
        yield 'day 32' => ['2015-01-32T00:00:00Z'];
        yield 'feb 30' => ['2015-02-30T00:00:00Z'];
        yield 'too many fraction digits' => ['2015-09-11T20:32:33.1234567Z'];
        yield 'trailing newline' => ["2015-09-11T20:32:33Z\n"];
    }

    #[DataProvider('acceptedTimestamps')]
    public function testDateTimeAcceptsIso8601(string $value, string $instant): void
    {
        $parsed = Payload::dateTime(['at' => $value], 'at');

        self::assertSame($instant, $parsed->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d\TH:i:s.u'));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function acceptedTimestamps(): iterable
    {
        yield 'millis' => ['2016-10-19T23:20:52.240Z', '2016-10-19T23:20:52.240000'];
        yield 'no fraction' => ['2016-10-19T23:20:52Z', '2016-10-19T23:20:52.000000'];
        yield 'offset' => ['2016-10-19T23:20:52+02:00', '2016-10-19T21:20:52.000000'];
        yield 'negative offset' => ['2016-10-19T23:20:52.5-07:00', '2016-10-20T06:20:52.500000'];
        yield 'aws notification example' => ['2018-10-08T14:05:45 +0000', '2018-10-08T14:05:45.000000'];
        yield 'aws complaint arrivalDate' => ['2009-12-03T04:24:21.000-05:00', '2009-12-03T09:24:21.000000'];
        yield 'compact offset' => ['2016-10-19T23:20:52+0200', '2016-10-19T21:20:52.000000'];
        yield 'micros' => ['2016-10-19T23:20:52.123456Z', '2016-10-19T23:20:52.123456'];
    }

    public function testDateTimeExceptionDoesNotEchoTheValue(): void
    {
        try {
            Payload::dateTime(['at' => "x\n[CRITICAL] forged"], 'at');
            self::fail('Expected InvalidPayloadException');
        } catch (InvalidPayloadException $e) {
            self::assertStringNotContainsString('forged', $e->getMessage());
            self::assertStringNotContainsString("\n", $e->getMessage());
            self::assertStringContainsString('Key "at"', $e->getMessage());
        }
    }

    public function testOptionalDateTimeRejectsGarbage(): void
    {
        $this->expectException(InvalidPayloadException::class);

        Payload::optionalDateTime(['at' => 'now'], 'at');
    }

    public function testRfc2822DateTimeParsesHeaderDates(): void
    {
        $data = ['a' => 'Fri, 11 Sep 2015 20:32:32 +0000', 'b' => 'Wed, 7 Oct 2015 12:34:56 -0700', 'c' => '7 Oct 2015 12:34:56 -0700 (PDT)', 'd' => 'Fri, 11 Sep 2015 20:32:32 +0000 (UTC)'];

        self::assertSame('2015-09-11T20:32:32+00:00', Payload::rfc2822DateTime($data, 'a')->format(DATE_ATOM));
        self::assertSame('2015-10-07T12:34:56-07:00', Payload::rfc2822DateTime($data, 'b')->format(DATE_ATOM));
        self::assertSame('2015-10-07T12:34:56-07:00', Payload::rfc2822DateTime($data, 'c')->format(DATE_ATOM));
        self::assertSame('2015-09-11T20:32:32+00:00', Payload::rfc2822DateTime($data, 'd')->format(DATE_ATOM));
        self::assertNull(Payload::optionalRfc2822DateTime($data, 'missing'));
    }

    #[DataProvider('rejectedRfc2822')]
    public function testRfc2822DateTimeRejects(string $value): void
    {
        $this->expectException(InvalidPayloadException::class);

        Payload::rfc2822DateTime(['at' => $value], 'at');
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function rejectedRfc2822(): iterable
    {
        yield 'now' => ['now'];
        yield 'empty' => [''];
        yield 'wrong weekday' => ['Mon, 11 Sep 2015 20:32:32 +0000'];
        yield 'overflow day' => ['Fri, 32 Sep 2015 20:32:32 +0000'];
        yield 'feb 30' => ['30 Feb 2015 20:32:32 +0000'];
        yield 'iso' => ['2015-09-11T20:32:32Z'];
    }

    public function testRfc2822ExceptionDoesNotEchoTheValue(): void
    {
        try {
            Payload::rfc2822DateTime(['at' => "x\n[CRITICAL] forged"], 'at');
            self::fail('Expected InvalidPayloadException');
        } catch (InvalidPayloadException $e) {
            self::assertStringNotContainsString('forged', $e->getMessage());
        }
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
        yield 'bool given TRUE string' => ['bool', 'TRUE', 'Key "k" must be bool, string given'];
        yield 'bool given 0' => ['bool', 0, 'Key "k" must be bool, int given'];
        yield 'optionalString given int' => ['optionalString', 42, 'Key "k" must be string, int given'];
        yield 'optionalBool given int' => ['optionalBool', 1, 'Key "k" must be bool, int given'];
        yield 'optionalBool given TRUE string' => ['optionalBool', 'TRUE', 'Key "k" must be bool, string given'];
        yield 'optionalDateTime given int' => ['optionalDateTime', 42, 'Key "k" must be string, int given'];
        yield 'optionalRfc2822DateTime given int' => ['optionalRfc2822DateTime', 42, 'Key "k" must be string, int given'];
        yield 'optionalStringList given string' => ['optionalStringList', 'a', 'Key "k" must be list<string>'];
        yield 'optionalObject given list' => ['optionalObject', ['a'], 'Key "k" must be object'];
        yield 'optionalStringListMap given string' => ['optionalStringListMap', 'x', 'Key "k" must be object'];
        yield 'stringListMap given non-list value' => ['stringListMap', ['tag' => 'v'], 'k: Key "tag" must be list<string>, string given.'];
    }

    #[DataProvider('invalidValues')]
    public function testRejectsWrongTypes(string $reader, mixed $value, string $message): void
    {
        $this->expectException(InvalidPayloadException::class);
        $this->expectExceptionMessage($message);

        Payload::{$reader}(['k' => $value], 'k');
    }

    public function testNestedPrefixesTheKeyOntoFailures(): void
    {
        $factory = static fn (array $o): string => Payload::string($o, 'name');

        try {
            Payload::nested(['obj' => ['x' => 1]], 'obj', $factory);
            self::fail('Expected InvalidPayloadException');
        } catch (InvalidPayloadException $e) {
            self::assertSame('obj.name', $e->path);
            self::assertSame('obj: Missing required key "name".', $e->getMessage());
        }
    }

    public function testNestedListPrefixesKeyAndIndex(): void
    {
        $factory = static fn (array $o): string => Payload::string($o, 'name');

        try {
            Payload::nestedList(['objs' => [['name' => 'a'], []]], 'objs', $factory);
            self::fail('Expected InvalidPayloadException');
        } catch (InvalidPayloadException $e) {
            self::assertSame('objs[1].name', $e->path);
        }
    }

    public function testOptionalNestedHelpers(): void
    {
        $factory = static fn (array $o): string => Payload::string($o, 'name');

        self::assertNull(Payload::optionalNested([], 'obj', $factory));
        self::assertNull(Payload::optionalNestedList(['objs' => null], 'objs', $factory));
        self::assertSame('a', Payload::optionalNested(['obj' => ['name' => 'a']], 'obj', $factory));
        self::assertSame(['a', 'b'], Payload::nestedList(['objs' => [['name' => 'a'], ['name' => 'b']]], 'objs', $factory));
        self::assertSame(['a'], Payload::optionalNestedList(['objs' => [['name' => 'a']]], 'objs', $factory));
    }

    public function testNestedWrongTypeIsNotDoublyPrefixed(): void
    {
        try {
            Payload::nested(['obj' => 'x'], 'obj', static fn (array $o): array => $o);
            self::fail('Expected InvalidPayloadException');
        } catch (InvalidPayloadException $e) {
            self::assertSame('obj', $e->path);
            self::assertNull($e->getPrevious());
        }
    }
}
