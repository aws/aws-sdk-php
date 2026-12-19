<?php

namespace Aws\Test\Api\Parser;

use Aws\Api\Parser\NonSeekableStreamDecodingEventStreamIterator;
use GuzzleHttp\Psr7\BufferStream;
use GuzzleHttp\Psr7\NoSeekStream;
use GuzzleHttp\Psr7\StreamDecoratorTrait;
use GuzzleHttp\Psr7\Utils;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\StreamInterface;

#[CoversClass(NonSeekableStreamDecodingEventStreamIterator::class)]
class NonSeekableStreamDecodingEventStreamIteratorTest extends TestCase
{
    const EVENT_STREAMS_DIR = __DIR__ . '/event-streams/';
    const CASES_FILE = self::EVENT_STREAMS_DIR . 'cases.json';

    public function testFailOnNonSeekableStream()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('The stream provided must be not seekable.');

        $stream = Utils::streamFor('Foo');
        new NonSeekableStreamDecodingEventStreamIterator($stream);
    }

    public function testParseEventFromNonSeekableStream()
    {
        $encodedEvent = <<<EOF
AAAAhQAAAExjTu0wDTptZXNzYWdlLXR5cGUHAAVldmVudAs6ZXZlbnQtdHlwZQcABnBlcnNvbg06Y29udGVudC10eXBlBwAQYXBwbGljYXRpb24vanNvbnsibmFtZSI6ImZvbyIsImxhc3ROYW1lIjo
iZnV6eiIsImFnZSI6Mjh9+hfixw==
EOF;
        $stream = new NoSeekStream(
            Utils::streamFor(
                base64_decode($encodedEvent)
            )
        );
        $iterator = new NonSeekableStreamDecodingEventStreamIterator($stream);
        $iterator->rewind();
        $expected = [
            'headers' => [
                ':message-type' => 'event',
                ':event-type' => 'person',
                ':content-type' => 'application/json'
            ],
            'payload' => Utils::streamFor("{\"name\":\"foo\",\"lastName\":\"fuzz\",\"age\":28}")
        ];
        $event = $iterator->current();

        $this->assertEquals($expected['headers'], $event['headers']);
        $this->assertEquals($expected['payload']->getContents(), $event['payload']->getContents());
    }

    /**
     * This test will provide a single event, which means a next event can't be parsed.
     * Therefore, valid should return false once that single event gets parsed.
     *
     * @return void
     */
    public function testValidReturnsTrueOnEOF()
    {
        $encodedEvent = <<<EOF
AAAAhQAAAExjTu0wDTptZXNzYWdlLXR5cGUHAAVldmVudAs6ZXZlbnQtdHlwZQcABnBlcnNvbg06Y29udGVudC10eXBlBwAQYXBwbGljYXRpb24vanNvbnsibmFtZSI6ImZvbyIsImxhc3ROYW1lIjo
iZnV6eiIsImFnZSI6Mjh9+hfixw==
EOF;
        $stream = new NoSeekStream(
            Utils::streamFor(
                base64_decode($encodedEvent)
            )
        );
        $iterator = new NonSeekableStreamDecodingEventStreamIterator($stream);
        $iterator->rewind();
        $iterator->next();
        $this->assertFalse($iterator->valid());
    }

    public function testValidReturnsTrueWhenFinalEventReachesEOF()
    {
        $encodedEvent = <<<EOF
AAAAhQAAAExjTu0wDTptZXNzYWdlLXR5cGUHAAVldmVudAs6ZXZlbnQtdHlwZQcABnBlcnNvbg06Y29udGVudC10eXBlBwAQYXBwbGljYXRpb24vanNvbnsibmFtZSI6ImZvbyIsImxhc3ROYW1lIjo
iZnV6eiIsImFnZSI6Mjh9+hfixw==
EOF;
        $stream = new BufferStream();
        $stream->write(base64_decode($encodedEvent));
        $iterator = new NonSeekableStreamDecodingEventStreamIterator($stream);
        $iterator->rewind();
        $this->assertTrue($stream->eof());
        $this->assertTrue($iterator->valid());
        $this->assertSame('person', $iterator->current()['headers'][':event-type']);
        $iterator->next();
        $this->assertFalse($iterator->valid());
    }

    #[DataProvider('readAndHashBytesHandlesPartialReadsProvider')]
    public function testReadAndHashBytesHandlesPartialReads(
        string $eventName,
        array $expected
    ): void
    {
        $eventPath = self::EVENT_STREAMS_DIR . "events/$eventName";
        $eventStream = Utils::streamFor(
            base64_decode(
                file_get_contents($eventPath)
            )
        );
        $partialReadStream = $this->createMock(StreamInterface::class);
        $partialReadStream->method('isSeekable')->willReturn(false);
        $partialReadStream->method('isReadable')->willReturn(true);
        $partialReadStream->method('read')
            ->willReturnCallback(function ($length) use ($eventStream): string {
                if ($eventStream->eof()) {
                    return '';
                }

                $readLength = min($length, 20);
                return $eventStream->read($readLength);
            });
        $noSeekStreamDecodingEventStreamIterator = new NonSeekableStreamDecodingEventStreamIterator(
            $partialReadStream
        );
        $noSeekStreamDecodingEventStreamIterator->next();
        $event = $noSeekStreamDecodingEventStreamIterator->current();
        $this->assertEquals(
            $expected['headers'],
            $event['headers']
        );
        $decodedPayload = json_decode(
            $event['payload']->getContents(),
            true
        );
        $this->assertEquals(
            $expected['payload'],
            $decodedPayload
        );
    }

    #[DataProvider('readAndHashBytesHandlesPartialReadsProvider')]
    public function testParseEventHandlesPartialChecksumReads(
        string $eventName,
        array $expected
    ): void
    {
        $eventPath = self::EVENT_STREAMS_DIR . "events/$eventName";
        $eventStream = Utils::streamFor(
            base64_decode(
                file_get_contents($eventPath)
            )
        );
        $partialReadStream = $this->createMock(StreamInterface::class);
        $partialReadStream->method('isSeekable')->willReturn(false);
        $partialReadStream->method('isReadable')->willReturn(true);
        $partialReadStream->method('read')
            ->willReturnCallback(function ($length) use ($eventStream): string {
                return $eventStream->read(min($length, 1));
            });
        $iterator = new NonSeekableStreamDecodingEventStreamIterator(
            $partialReadStream
        );
        $iterator->rewind();
        $event = $iterator->current();
        $this->assertEquals(
            $expected['headers'],
            $event['headers']
        );
        $this->assertEquals(
            $expected['payload'],
            json_decode($event['payload']->getContents(), true)
        );
    }

    public static function readAndHashBytesHandlesPartialReadsProvider(): \Generator
    {
        $cases = json_decode(
            file_get_contents(self::CASES_FILE),
            true
        );
        foreach ($cases as $case) {
            yield $case['eventName'] => [
                'eventName' => $case['eventName'],
                'expected' => $case['expected'],
            ];
        }
    }

    public function testEmptyFirstReadIsNotBuffered(): void
    {
        $encodedEvent = <<<EOF
AAAAhQAAAExjTu0wDTptZXNzYWdlLXR5cGUHAAVldmVudAs6ZXZlbnQtdHlwZQcABnBlcnNvbg06Y29udGVudC10eXBlBwAQYXBwbGljYXRpb24vanNvbnsibmFtZSI6ImZvbyIsImxhc3ROYW1lIjo
iZnV6eiIsImFnZSI6Mjh9+hfixw==
EOF;
        $eventStream = Utils::streamFor(base64_decode($encodedEvent));
        $firstRead = true;
        $stream = $this->createMock(StreamInterface::class);
        $stream->method('isSeekable')->willReturn(false);
        $stream->method('eof')->willReturnCallback(function () use ($eventStream): bool {
            return $eventStream->eof();
        });
        $stream->method('read')->willReturnCallback(function ($length) use ($eventStream, &$firstRead): string {
            if ($firstRead) {
                // The first read gives no data, but the stream is not at its end.
                $firstRead = false;
                return '';
            }

            return $eventStream->read($length);
        });
        $iterator = new NonSeekableStreamDecodingEventStreamIterator($stream);
        $events = [];
        foreach ($iterator as $event) {
            $events[] = $event;
        }

        $this->assertCount(1, $events);
        $this->assertSame('person', $events[0]['headers'][':event-type']);
    }

    #[DataProvider('emptyStreamProvider')]
    public function testEmptyStreamHasNoEvents(StreamInterface $stream): void
    {
        $iterator = new NonSeekableStreamDecodingEventStreamIterator($stream);
        $events = [];
        foreach ($iterator as $event) {
            $events[] = $event;
        }

        $this->assertSame([], $events);
        $this->assertFalse($iterator->valid());
    }

    public static function emptyStreamProvider(): array
    {
        return [
            'no seek stream' => [new NoSeekStream(Utils::streamFor(''))],
            'buffer stream' => [new BufferStream()],
        ];
    }
}
