<?php
namespace Aws\Test\Api\Parser;

use Aws\Api\Parser\Exception\ParserException;
use Aws\Api\Parser\JsonRpcParser;
use Aws\Api\Parser\JsonParser;
use Aws\Api\Shape;
use Aws\Api\ShapeMap;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * This class tests the custom functionality of the JsonParser;
 * generic testing is done in ComplianceTest.php
 */
#[CoversClass(JsonRpcParser::class)]
#[CoversClass(JsonParser::class)]
class JsonParserTest extends TestCase
{
    use ParserTestServiceTrait;

    public static function timeStampModelProvider(): array
    {
        return [
            [932169600, "ParseIso8601", "1999-07-17T00:00:00+00:00"],
            [932169600, "ParseUnix", "1999-07-17T00:00:00+00:00"],
            [932169600, "ParseUnknown", "1999-07-17T00:00:00+00:00"],
            [-10000000, "ParseIso8601", "1969-09-07T06:13:20+00:00"],
            [-10000000, "ParseUnix", "1969-09-07T06:13:20+00:00"],
            [-10000000, "ParseUnknown", "1969-09-07T06:13:20+00:00"],
            ["-10000000", "ParseUnix", "1969-09-07T06:13:20+00:00"],
            ["-10000000", "ParseIso8601", "1969-09-07T06:13:20+00:00"],
            ["-10000000", "ParseUnknown", "1969-09-07T06:13:20+00:00"],
            ["-10000000.0", "ParseUnix", "1969-09-07T06:13:20+00:00"],
            ["-10000000.0", "ParseIso8601", "1969-09-07T06:13:20+00:00"],
            ["-10000000.0", "ParseUnknown", "1969-09-07T06:13:20+00:00"],
            ["July 17th, 1999", "ParseIso8601", "1999-07-17T00:00:00+00:00"],
            ["July 17th, 1999", "ParseUnix", "1999-07-17T00:00:00+00:00"],
            ["July 17th, 1999", "ParseUnknown", "1999-07-17T00:00:00+00:00"],
            ["1999-07-17T00:00:00", "ParseIso8601", "1999-07-17T00:00:00+00:00"],
            ["1999-07-17T00:00:00", "ParseUnix", "1999-07-17T00:00:00+00:00"],
            ["1999-07-17T00:00:00", "ParseUnknown", "1999-07-17T00:00:00+00:00"],
            ["1999-07-17T00:00:00.5", "ParseIso8601", "1999-07-17T00:00:00+00:00"],
            ["1999-07-17T00:00:00.5", "ParseUnix", "1999-07-17T00:00:00+00:00"],
            ["1999-07-17T00:00:00.5", "ParseUnknown", "1999-07-17T00:00:00+00:00"],
            [[], "ParseIso8601", "1970-01-01T00:00:00+00:00"],
            [[], "ParseUnix", "1970-01-01T00:00:00+00:00"],
            [[], "ParseUnknown", '1970-01-01T00:00:00+00:00'],
            [(float) 0, "ParseIso8601", "1970-01-01T00:00:00+00:00"],
            [(float) 0, "ParseUnix", "1970-01-01T00:00:00+00:00"],
            [(float) 0, "ParseUnknown", '1970-01-01T00:00:00+00:00'],
            ['2024-07-31T19:05:47.1234567Z', 'ParseIso8601', '2024-07-31T19:05:47+00:00'],
            ['2024-07-31T19:05:47.12345678Z', 'ParseIso8601', '2024-07-31T19:05:47+00:00'],
            ['2024-07-31T19:05:47.123456789Z', 'ParseIso8601', '2024-07-31T19:05:47+00:00'],
            ['2024-07-31T19:05:47.1234567+02:00', 'ParseIso8601', '2024-07-31T19:05:47+02:00'],
            ['2024-07-31T19:05:47.12345678+02:00', 'ParseIso8601', '2024-07-31T19:05:47+02:00'],
            ['2024-07-31T19:05:47.123456789+02:00', 'ParseIso8601', '2024-07-31T19:05:47+02:00'],
            ['2024-07-31T19:05:47.1234567-05:00', 'ParseIso8601', '2024-07-31T19:05:47-05:00'],
            ['2024-07-31T19:05:47.12345678-05:00', 'ParseIso8601', '2024-07-31T19:05:47-05:00'],
            ['2024-07-31T19:05:47.123456789-05:00', 'ParseIso8601', '2024-07-31T19:05:47-05:00'],
            ['2024-07-31T19:05:47.1234567', 'ParseIso8601', '2024-07-31T19:05:47+00:00'],
            ['2024-07-31T19:05:47.12345678', 'ParseIso8601', '2024-07-31T19:05:47+00:00'],
            ['2024-07-31T19:05:47.123456789', 'ParseIso8601', '2024-07-31T19:05:47+00:00']
        ];
    }

    public static function timeStampExceptionModelProvider(): array
    {
        return [
            ["this text is not a date", "ParseIso8601", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            ["this text is not a date", "ParseUnix", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            ["this text is not a date", "ParseUnknown", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            ["false", "ParseIso8601", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            ["false", "ParseUnix", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            ["false", "ParseUnknown", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            ["true", "ParseIso8601", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            ["true", "ParseUnix", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            ["true", "ParseUnknown", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            ["932169600abc", "ParseIso8601", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            ["932169600abc", "ParseUnix", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            ["932169600abc", "ParseUnknown", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            [[932169600], "ParseIso8601", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            [[932169600], "ParseUnix", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            [[932169600], "ParseUnknown", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            [";", "ParseIso8601", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            [";", "ParseUnix", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            [";", "ParseUnknown", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            ["[]", "ParseIso8601", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            ["[]", "ParseUnix", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            ["[]", "ParseUnknown", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            ["null", "ParseIso8601", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            ["null", "ParseUnix", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            ["null", "ParseUnknown", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            [true, "ParseIso8601", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            [true, "ParseUnix", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
            [true, "ParseUnknown", ParserException::class, "Invalid timestamp value passed to DateTimeResult::fromTimestamp"],
        ];
    }

    #[DataProvider('timeStampModelProvider')]
    public function testHandlesTimeStamps(
        $timestamp,
        $commandName,
        $expectedValue
    ): void
    {
        $service = $this->generateTestService('json');
        $client = $this->generateTestClient(
            $service,
            json_encode(['Timestamp' => $timestamp])
        );
        $command = $client->getCommand($commandName);
        $list = $client->getHandlerList();
        $handler = $list->resolve();
        $result = $handler($command)->wait()['Timestamp']->__toString();
        self::assertEquals($expectedValue, $result);
    }

    #[DataProvider('timeStampExceptionModelProvider')]
    public function testTimeStampExceptions(
        $timestamp,
        $commandName,
        $expectedException,
        $expectedMessage
    ): void
    {
        $service = $this->generateTestService('json');
        $client = $this->generateTestClient(
            $service,
            json_encode(['Timestamp' => $timestamp])
        );
        $command = $client->getCommand($commandName);
        $list = $client->getHandlerList();
        $handler = $list->resolve();
        $this->expectException($expectedException, $expectedMessage);
        $handler($command)->wait();
    }

    public static function sparseListProvider(): array
    {
        return [
            'blob'      => [['type' => 'blob'], [null, 'Zm9v'], [null, 'foo']],
            'timestamp' => [['type' => 'timestamp'], [null], [null]],
            'string'    => [['type' => 'string'], ['a', null, 'b'], ['a', null, 'b']],
            'integer'   => [['type' => 'integer'], [null, 1], [null, 1]],
            'boolean'   => [['type' => 'boolean'], [null, false], [null, false]],
            'structure' => [
                ['type' => 'structure', 'members' => ['A' => ['type' => 'string']]],
                [null, ['A' => 'x']],
                [null, ['A' => 'x']],
            ],
            'list'      => [
                ['type' => 'list', 'member' => ['type' => 'blob']],
                [null, [null, 'Zm9v']],
                [null, [null, 'foo']],
            ],
            'map'       => [
                ['type' => 'map', 'key' => ['type' => 'string'], 'value' => ['type' => 'string']],
                [null, ['k' => 'v']],
                [null, ['k' => 'v']],
            ],
        ];
    }

    #[DataProvider('sparseListProvider')]
    public function testNullListElementsStayNull(
        array $memberDef,
        array $input,
        array $expected
    ): void {
        $shape = Shape::create(
            ['type' => 'list', 'member' => $memberDef],
            new ShapeMap([])
        );

        $result = (new JsonParser())->parse($shape, $input);

        $this->assertSame($expected, $result);
    }

    public function testNullListElementsStayNullInsideStructure(): void
    {
        $shape = Shape::create([
            'type' => 'structure',
            'members' => [
                'Blobs' => ['type' => 'list', 'member' => ['type' => 'blob']],
                'Times' => ['type' => 'list', 'member' => ['type' => 'timestamp']],
            ],
        ], new ShapeMap([]));

        $result = (new JsonParser())->parse($shape, [
            'Blobs' => [null, 'Zm9v'],
            'Times' => [null],
        ]);

        $this->assertSame([null, 'foo'], $result['Blobs']);
        $this->assertSame([null], $result['Times']);
    }
}
