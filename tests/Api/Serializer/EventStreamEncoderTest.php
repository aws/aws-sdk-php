<?php
namespace Aws\Test\Api\Serializer;

use Aws\Api\Parser\DecodingEventStreamIterator;
use Aws\Api\Serializer\EventStreamEncoder;
use GuzzleHttp\Psr7\Utils;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(EventStreamEncoder::class)]
class EventStreamEncoderTest extends TestCase
{
    public function testMatchesReferenceEncoding()
    {
        // Same message encoded by @smithy/eventstream-codec.
        $expected = '000000770000004bcfde7bae0b3a6576656e742d747970650700056368756e6b0d3a636f6e74656e742d747970650700106170706c69636174696f6e2f6a736f6e0d3a6d6573736167652d747970650700056576656e747b226279746573223a2265794a6c646d56756443493665333139227d1a75916f';

        $this->assertSame($expected, bin2hex(EventStreamEncoder::encode([
            ':event-type' => ['string', 'chunk'],
            ':content-type' => ['string', 'application/json'],
            ':message-type' => ['string', 'event'],
        ], '{"bytes":"eyJldmVudCI6e319"}')));
    }

    public function testRoundTripsThroughDecoder()
    {
        $encoded = EventStreamEncoder::encode([
            'str' => ['string', 'value'],
            'bin' => ['bytes', "\x00\xff"],
            'ts' => ['timestamp', 1700000000123],
        ], 'payload');

        $event = (new DecodingEventStreamIterator(Utils::streamFor($encoded)))->current();

        $this->assertSame('value', $event['headers']['str']);
        $this->assertSame("\x00\xff", $event['headers']['bin']);
        $this->assertSame('1700000000', $event['headers']['ts']->format('U'));
        $this->assertSame('payload', (string) $event['payload']);
    }
}
