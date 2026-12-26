<?php

namespace Aws\Tests\Api\Parser;

use Aws\Api\ApiProvider;
use Aws\Api\Parser\CompleteBodyStream;
use Aws\Api\Parser\RestXmlParser;
use Aws\Api\Serializer\RestXmlSerializer;
use Aws\Api\Service;
use Aws\Command;
use Aws\CommandInterface;
use GuzzleHttp\Psr7\NoSeekStream;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use GuzzleHttp\Psr7\FnStream;
use GuzzleHttp\Psr7\Utils;
use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use Psr\Http\Message\StreamInterface;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;

#[CoversClass(RestXmlParser::class)]
class RestXmlParserTest extends TestCase
{
    public function testParsesFalsyHeaderValues(): void
    {
        $shape = [
            'type' => 'structure',
            'members' => [
                'ContentLength' => [
                    'shape' => 'ContentLengthShape',
                    'location' => 'header',
                    'locationName' => 'Content-Length'
                ],
                'Count' => [
                    'shape' => 'IntegerShape',
                    'location' => 'header',
                    'locationName' => 'X-Count'
                ],
                'Enabled' => [
                    'shape' => 'BooleanShape',
                    'location' => 'header',
                    'locationName' => 'X-Enabled'
                ],
                'Ratio' => [
                    'shape' => 'FloatShape',
                    'location' => 'header',
                    'locationName' => 'X-Ratio'
                ],
                'Tags' => [
                    'shape' => 'ListShape',
                    'location' => 'header',
                    'locationName' => 'X-Tags'
                ],
                'Empty' => [
                    'shape' => 'StringShape',
                    'location' => 'header',
                    'locationName' => 'X-Empty'
                ]
            ]
        ];
        $shapes = [
            'ContentLengthShape' => ['type' => 'long'],
            'IntegerShape' => ['type' => 'integer'],
            'BooleanShape' => ['type' => 'boolean'],
            'FloatShape' => ['type' => 'float'],
            'ListShape' => [
                'type' => 'list',
                'member' => ['shape' => 'StringShape']
            ],
            'StringShape' => ['type' => 'string']
        ];

        $api = new Service([
            'metadata' => [
                'protocol' => 'rest-xml'
            ],
            'operations' => [
                'TestOperation' => [
                    'http' => ['method' => 'GET'],
                    'output' => $shape
                ]
            ],
            'shapes' => $shapes
        ], function (): void {});

        $parser = new RestXmlParser($api);

        $response = new Response(200, [
            'Content-Length' => '0',
            'X-Count' => '0',
            'X-Enabled' => 'false',
            'X-Ratio' => '0.0',
            'X-Empty' => ''
        ], '<?xml version="1.0" encoding="UTF-8"?><response/>');

        $command = $this->createMock(CommandInterface::class);
        $command->method('getName')->willReturn('TestOperation');

        $result = $parser($command, $response);

        // Zero/false values should be preserved
        $this->assertArrayHasKey('ContentLength', $result);
        $this->assertSame(0, $result['ContentLength']);

        $this->assertArrayHasKey('Count', $result);
        $this->assertSame(0, $result['Count']);

        $this->assertArrayHasKey('Enabled', $result);
        $this->assertFalse($result['Enabled']);

        $this->assertArrayHasKey('Ratio', $result);
        $this->assertSame(0.0, $result['Ratio']);

        // Null values should still be skipped
        $this->assertArrayNotHasKey('Tags', $result);

        // Empty string should still be skipped
        $this->assertArrayNotHasKey('Empty', $result);
    }

    #[DoesNotPerformAssertions]
    public function testParsesEmptyResponseOnNonSeekableStream(): void
    {
        $shape = [
            'type' => 'structure',
            'members' => [
                'TestMember' => [
                    'type' => 'string',
                ]
            ]
        ];

        $api = new Service([
            'metadata' => [
                'protocol' => 'rest-xml'
            ],
            'operations' => [
                'TestOperation' => [
                    'http' => ['method' => 'GET'],
                    'output' => $shape
                ]
            ],
            'shapes' => []
        ], function (): void {});

        $parser = new RestXmlParser($api);
        $response = new Response(
            200,
            [],
            new NoSeekStream(
                Utils::streamFor()
            )
        );
        $command = $this->createMock(
            CommandInterface::class
        );
        $command->method('getName')->willReturn('TestOperation');

        $parser($command, $response);
    }

    public function testStreamedPayloadFailsWhenCutShort(): void
    {
        $body = $this->parseObject($this->httpBody('foo'), '6');

        $this->assertSame('', $body->read(0));
        $this->assertSame('foo', $body->read(10));
        $this->assertFalse($body->eof());
        for ($i = 0; $i < 2; $i++) {
            try {
                $body->read(10);
                $this->fail('Expected the read to fail');
            } catch (\RuntimeException $e) {
                $this->assertSame(
                    'The response body ended after 3 of 6 bytes',
                    $e->getMessage()
                );
            }
            $this->assertTrue($body->eof());
        }
    }

    public function testCompletePayloadIsReturnedWhenConnectionStaysOpen(): void
    {
        // A read after the last byte then waits until it times out.
        $body = FnStream::decorate($this->httpBody('foobar'), [
            'read' => fn () => throw new \RuntimeException('Timed out'),
        ]);

        $this->assertSame(
            'foobar',
            (new CompleteBodyStream($body, 6))->getContents()
        );
    }

    public function testRemainingPayloadFailsWhenCutShort(): void
    {
        $body = $this->parseObject($this->httpBody('foo'), '6');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'The response body ended after 3 of 6 bytes'
        );
        $body->getContents();
    }

    public function testStreamedPayloadCountsBytesReadBeforeParsing(): void
    {
        $body = $this->httpBody('foobar');
        $body->read(3);
        $payload = $this->parseObject($body, '6');

        $this->assertSame('bar', $payload->getContents());
        $this->assertTrue($payload->eof());
    }

    public static function uncheckedPayloadProvider(): array
    {
        return [
            'not an HTTP stream' => [Utils::streamFor('foo'), '6'],
            'decorated' => [new NoSeekStream(self::httpBody('foo')), '6'],
            'no length' => [self::httpBody('foo'), ''],
            'invalid length' => [self::httpBody('foo'), '6, 6'],
            'length above the integer limit' => [
                self::httpBody('foo'),
                '99999999999999999999',
            ],
        ];
    }

    #[DataProvider('uncheckedPayloadProvider')]
    public function testLeavesOtherPayloadsUnchecked(
        StreamInterface $body,
        string $length
    ): void {
        $this->assertSame($body, $this->parseObject($body, $length));
    }

    private static function httpBody(string $received): StreamInterface
    {
        return Utils::streamFor(
            $received,
            ['metadata' => ['wrapper_type' => 'http']]
        );
    }

    private function parseObject(
        StreamInterface $body,
        string $length
    ): StreamInterface {
        $response = new Response(200, ['Content-Length' => $length], $body);
        $parser = new RestXmlParser($this->getS3Service());

        return $parser(new Command('GetObject'), $response)['Body'];
    }

    private function getS3Service(): Service
    {
        $provider = ApiProvider::defaultProvider();

        return new Service(
            ApiProvider::resolve($provider, 'api', 's3', 'latest'),
            $provider
        );
    }

    private function parseS3(string $operation, string $body): array
    {
        $command = $this->getMockBuilder(CommandInterface::class)->getMock();
        $command->method('getName')->willReturn($operation);
        $result = (new RestXmlParser($this->getS3Service()))(
            $command,
            new Response(200, [], $body)
        );

        return $result->toArray();
    }

    public static function inventoryEncryptionProvider(): array
    {
        return [
            'SSE-KMS' => [
                '<SSE-KMS><KeyId>key-id</KeyId></SSE-KMS>',
                ['SSEKMS' => ['KeyId' => 'key-id']],
            ],
            'SSE-S3' => ['<SSE-S3/>', ['SSES3' => []]],
        ];
    }

    #[DataProvider('inventoryEncryptionProvider')]
    public function testParsesMemberLocationNameEqualToTargetLocationName(
        string $element,
        array $expected
    ): void {
        // The members of InventoryEncryption name their elements, and their
        // target structures carry the same names at the structure level.
        $result = $this->parseS3(
            'GetBucketInventoryConfiguration',
            '<?xml version="1.0" encoding="UTF-8"?>'
            . '<InventoryConfiguration xmlns="http://s3.amazonaws.com/doc/2006-03-01/">'
            . '<Destination><S3BucketDestination><Format>CSV</Format>'
            . '<Bucket>arn:aws:s3:::destination</Bucket>'
            . '<Encryption>' . $element . '</Encryption>'
            . '</S3BucketDestination></Destination><IsEnabled>true</IsEnabled>'
            . '<Id>inventory-id</Id><IncludedObjectVersions>All</IncludedObjectVersions>'
            . '<Schedule><Frequency>Daily</Frequency></Schedule></InventoryConfiguration>'
        );

        $this->assertSame(
            $expected,
            $result['InventoryConfiguration']['Destination']['S3BucketDestination']['Encryption']
        );
    }

    public function testMemberLocationNameRoundTrip(): void
    {
        $service = $this->getS3Service();
        $configuration = [
            'Destination' => [
                'S3BucketDestination' => [
                    'Format' => 'CSV',
                    'Bucket' => 'arn:aws:s3:::destination',
                    'Encryption' => ['SSEKMS' => ['KeyId' => 'key-id']],
                ],
            ],
            'IsEnabled' => true,
            'Id' => 'inventory-id',
            'IncludedObjectVersions' => 'All',
            'Schedule' => ['Frequency' => 'Daily'],
        ];
        $request = (new RestXmlSerializer($service, 'https://s3.amazonaws.com'))(
            new Command('PutBucketInventoryConfiguration', [
                'Bucket' => 'foo',
                'Id' => 'inventory-id',
                'InventoryConfiguration' => $configuration,
            ])
        );

        $result = $this->parseS3(
            'GetBucketInventoryConfiguration',
            (string) $request->getBody()
        );

        $this->assertEquals($configuration, $result['InventoryConfiguration']);
    }
}
