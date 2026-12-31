<?php
namespace Aws\Test\S3;

use Aws\S3\ApplyChecksumMiddleware;
use Aws\Test\UsesServiceTrait;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Utils;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(ApplyChecksumMiddleware::class)]
class ApplyChecksumMiddlewareTest extends TestCase
{
    use UsesServiceTrait;

    #[DataProvider('getFlexibleChecksumUseCases')]
    public function testFlexibleChecksums(
        $operation,
        $config,
        $commandArgs,
        $body,
        $headerAdded,
        $headerValue
    ): void{
        if (isset($commandArgs['ChecksumAlgorithm'])
            && $commandArgs['ChecksumAlgorithm'] === 'crc32c'
            && !extension_loaded('awscrt')
        ) {
            $this->markTestSkipped("Cannot test crc32c without the CRT");
        }

        $client = $this->getTestClient('s3');
        $nextHandler = function ($cmd, $request) use ($headerAdded, $headerValue, $commandArgs): void {
            $checksumName = $commandArgs['ChecksumAlgorithm'] ?? "crc32";
            if ($headerAdded) {
                $this->assertTrue( $request->hasHeader("x-amz-checksum-{$checksumName}"));
            }
            $this->assertEquals($headerValue, $request->getHeaderLine("x-amz-checksum-{$checksumName}"));
        };
        $service = $client->getApi();
        $mw = new ApplyChecksumMiddleware($nextHandler, $service, $config);
        $command = $client->getCommand($operation, $commandArgs);
        $request = new Request(
            $operation === 'getObject'
                ? 'GET'
                : 'PUT',
            'https://foo.bar',
            [],
            $body
        );

        $mw($command, $request);
    }

    public static function getFlexibleChecksumUseCases(): array
    {
        return [
            'http_checksum_not_modeled' => [
                'operation' => 'GetObject',
                'config' => [],
                'command_args' => [
                    'Bucket' => 'foo',
                    'Key' => 'bar',
                    'ChecksumMode' => 'ENABLED'
                ],
                'body' => null,
                'headers_added' => false,
                'header_value' => ''
            ],
            'default_when_supported_defaults_to_crc32' => [
                'operation' => 'PutObject',
                'config' => [],
                'command_args' => [
                    'Bucket' => 'foo',
                    'Key' => 'bar',
                    'Body' => 'abc'
                ],
                'body' => 'abc',
                'headers_added' => true,
                'header_value' => 'NSRBwg=='
            ],
            'when_required_when_not_required_and_no_requested_algorithm' => [
                'operation' => 'PutObject',
                'config' => ['request_checksum_calculation' => 'when_required'],
                'command_args' => [],
                'body' => 'abc',
                'headers_added' => false,
                'header_value' => ''
            ],
            'when_required_when_required_and_no_requested_algorithm' => [
                'operation' => 'PutObjectLockConfiguration',
                'config' => ['request_checksum_calculation' => 'when_required'],
                'command_args' => [
                    'Bucket' => 'foo',
                    'Key' => 'bar',
                    'ObjectLockConfiguration' => 'blah'
                ],
                'body' => 'blah',
                'headers_added' => true,
                'header_value' => 'zilhXA=='
            ],
            'when_required_when_not_required_and_requested_algorithm' => [
                'operation' => 'PutObject',
                'config' => ['request_checksum_calculation' => 'when_required'],
                'command_args' => [
                    'Bucket' => 'foo',
                    'Key' => 'bar',
                    'Body' => 'blah',
                    'ChecksumAlgorithm' => 'crc32',
                ],
                'body' => 'blah',
                'headers_added' => true,
                'header_value' => 'zilhXA=='
            ],
            'when_supported_and_requested_algorithm_1' => [
                'operation' => 'PutObject',
                'config' => [],
                'command_args' => [
                    'Bucket' => 'foo',
                    'Key' => 'bar',
                    'ChecksumAlgorithm' => 'crc32c',
                    'Body' => 'abc'
                ],
                'body' => 'abc',
                'headers_added' => true,
                'header_value' => 'Nks/tw=='
            ],
            'when_supported_and_requested_algorithm_2' => [
                'operation' => 'PutObject',
                'config' => [],
                'command_args' => [
                    'Bucket' => 'foo',
                    'Key' => 'bar',
                    'ChecksumAlgorithm' => 'sha256'
                ],
                'body' => '',
                'headers_added' => true,
                'header_value' => '47DEQpj8HBSa+/TImW+5JCeuQeRkm5NMpJWZG3hSuFU='
            ],
            'when_supported_and_requested_algorithm_3' => [
                'operation' => 'PutObject',
                'config' => [],
                'command_args' => [
                    'Bucket' => 'foo',
                    'Key' => 'bar',
                    'ChecksumAlgorithm' => 'SHA1'
                ],
                'body' => '',
                'headers_added' => true,
                'header_value' => '2jmj7l5rSw0yVb/vlWAYkK/YBwk='
            ],
            'when_required_when_not_required_and_no_requested_algorithm_from_command_args' => [
                'operation' => 'PutObject',
                'config' => [],
                'command_args' => [
                    '@context' => [
                        'request_checksum_calculation' => 'when_required'
                    ]
                ],
                'body' => 'abc',
                'headers_added' => false,
                'header_value' => ''
            ],
            'when_required_when_required_and_no_requested_algorithm_from_command_args' => [
                'operation' => 'PutObjectLockConfiguration',
                'config' => [],
                'command_args' => [
                    'Bucket' => 'foo',
                    'Key' => 'bar',
                    'ObjectLockConfiguration' => 'blah',
                    '@context' => [
                        'request_checksum_calculation' => 'when_required'
                    ]
                ],
                'body' => 'blah',
                'headers_added' => true,
                'header_value' => 'zilhXA=='
            ],
            'when_required_when_not_required_and_requested_algorithm_from_command_args' => [
                'operation' => 'PutObject',
                'config' => [],
                'command_args' => [
                    'Bucket' => 'foo',
                    'Key' => 'bar',
                    'Body' => 'blah',
                    'ChecksumAlgorithm' => 'crc32',
                    '@context' => [
                        'request_checksum_calculation' => 'when_required'
                    ]
                ],
                'body' => 'blah',
                'headers_added' => true,
                'header_value' => 'zilhXA=='
            ]
        ];
    }

    #[DataProvider('getContentSha256UseCases')]
    public function testAddsContentSHA256($operation, $args, $hashAdded, $hashValue): void
    {
        $client = $this->getTestClient('s3');
        $nextHandler = function ($cmd, $request) use ($hashAdded, $hashValue): void {
            $this->assertSame($hashAdded, $request->hasHeader('x-amz-content-sha256'));
            $this->assertEquals($hashValue, $request->getHeaderLine('x-amz-content-sha256'));
        };
        $service = $client->getApi();
        $mw = new ApplyChecksumMiddleware($nextHandler, $service);
        $command = $client->getCommand($operation, $args);
        $request = new Request('PUT', 'foo');

        $mw($command, $request);
    }

    public static function getContentSha256UseCases(): array
    {
        $hash = 'SHA256HASH';

        return [
            // Do nothing if ContentSHA256 was not provided.
            [
                'PutObject',
                ['Bucket' => 'foo', 'Key' => 'bar', 'Body' => 'baz'],
                false,
                ''
            ],
            // Gets added for operations that allow it.
            [
                'PutObject',
                ['Bucket' => 'foo', 'Key' => 'bar', 'Body' => 'baz', 'ContentSHA256' => $hash],
                true,
                $hash
            ],
            // Not added for operations that do not allow it.
            [
                'GetObject',
                ['Bucket' => 'foo', 'Key' => 'bar', 'ContentSHA256' => $hash],
                false,
                '',
            ],
        ];
    }

    public function testAddContentMd5EmitsDeprecationWarning(): void
    {
        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        });
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('S3 no longer supports MD5 checksums.');
        try {
            $client = $this->getTestClient('s3');
            $nextHandler = function ($cmd, $request): void {
                $this->assertTrue($request->hasHeader('x-amz-checksum-crc32'));
            };
            $service = $client->getApi();
            $mw = new ApplyChecksumMiddleware($nextHandler, $service);
            $command = $client->getCommand('putObject', ['AddContentMD5' => true]);
            $request = new Request('PUT', 'foo');

            $mw($command, $request);
        } finally {
            restore_error_handler();
        }
    }

    public function testInvalidChecksumThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'Unsupported algorithm supplied for input variable ChecksumAlgorithm'
        );
        $client = $this->getTestClient('s3');
        $nextHandler = function ($cmd, $request): void {
            $this->assertTrue($request->hasHeader('x-amz-checksum-crc32'));
        };
        $service = $client->getApi();
        $mw = new ApplyChecksumMiddleware($nextHandler, $service);
        $command = $client->getCommand('putObject', ['ChecksumAlgorithm' => 'NotAnAlgorithm']);
        $request = new Request('PUT', 'foo');

        $mw($command, $request);
    }

    public function testDoesNotCalculateChecksumIfHeaderProvided(): void
    {
        $client = $this->getTestClient('s3');
        $nextHandler = function ($cmd, $request): void {
            $this->assertTrue($request->hasHeader('x-amz-checksum-crc32c'));
            $this->assertEquals('foo', $request->getHeaderLine('x-amz-checksum-crc32c'));
        };
        $service = $client->getApi();
        $mw = new ApplyChecksumMiddleware($nextHandler, $service);
        $command = $client->getCommand('putObject');
        $request = new Request('PUT', 'foo', ['x-amz-checksum-crc32c' => 'foo']);

        $mw($command, $request);
    }

    public function testEnablesModeledResponseChecksumValidationByDefault(): void
    {
        $client = $this->getTestClient('s3');
        $nextHandler = function ($command, $request): void {
            $this->assertSame('ENABLED', $command['ChecksumMode']);
            $this->assertSame(
                'ENABLED',
                $request->getHeaderLine('x-amz-checksum-mode')
            );
        };
        $middleware = new ApplyChecksumMiddleware(
            $nextHandler,
            $client->getApi()
        );
        $command = $client->getCommand('GetObject', [
            'Bucket' => 'foo',
            'Key' => 'bar',
        ]);

        $middleware(
            $command,
            new Request('GET', 'https://foo.bar')
        );
    }

    public function testDoesNotEnableResponseChecksumValidationWhenRequired(): void
    {
        $client = $this->getTestClient('s3');
        $nextHandler = function ($command, $request): void {
            $this->assertNull($command['ChecksumMode']);
            $this->assertFalse(
                $request->hasHeader('x-amz-checksum-mode')
            );
        };
        $middleware = new ApplyChecksumMiddleware(
            $nextHandler,
            $client->getApi(),
            ['response_checksum_validation' => 'when_required']
        );
        $command = $client->getCommand('GetObject', [
            'Bucket' => 'foo',
            'Key' => 'bar',
        ]);

        $middleware(
            $command,
            new Request('GET', 'https://foo.bar')
        );
    }

    public function testPreservesExplicitResponseChecksumValidationMode(): void
    {
        $client = $this->getTestClient('s3');
        $nextHandler = function ($command, $request): void {
            $this->assertSame('enabled', $command['ChecksumMode']);
            $this->assertSame(
                'enabled',
                $request->getHeaderLine('x-amz-checksum-mode')
            );
        };
        $middleware = new ApplyChecksumMiddleware(
            $nextHandler,
            $client->getApi(),
            ['response_checksum_validation' => 'when_required']
        );
        $command = $client->getCommand('GetObject', [
            'Bucket' => 'foo',
            'Key' => 'bar',
            'ChecksumMode' => 'enabled',
        ]);

        $middleware(
            $command,
            new Request('GET', 'https://foo.bar')
        );
    }

    public function testDoesNotEnableResponseValidationForUnsupportedAlgorithms(): void
    {
        $client = $this->getTestClient('s3');
        $definition = $client->getApi()->getDefinition();
        $definition['operations']['GetObject']['httpChecksum']['responseAlgorithms'] = [
            'CRC64NVME',
            'MD5',
        ];
        $client->getApi()->setDefinition($definition);

        $nextHandler = function ($command, $request): void {
            $this->assertNull($command['ChecksumMode']);
            $this->assertFalse(
                $request->hasHeader('x-amz-checksum-mode')
            );
        };
        $middleware = new ApplyChecksumMiddleware(
            $nextHandler,
            $client->getApi()
        );
        $command = $client->getCommand('GetObject', [
            'Bucket' => 'foo',
            'Key' => 'bar',
        ]);

        $middleware(
            $command,
            new Request('GET', 'https://foo.bar')
        );
    }

    #[DataProvider('nonChecksumValueHeaderProvider')]
    public function testNonChecksumValueHeadersDoNotSuppressCalculation(
        string $header
    ): void {
        $client = $this->getTestClient('s3');
        $nextHandler = function ($command, $request): void {
            $this->assertSame(
                'NSRBwg==',
                $request->getHeaderLine('x-amz-checksum-crc32')
            );
        };
        $middleware = new ApplyChecksumMiddleware(
            $nextHandler,
            $client->getApi()
        );
        $command = $client->getCommand('PutObject', [
            'Bucket' => 'foo',
            'Key' => 'bar',
            'Body' => 'abc',
        ]);
        $request = new Request(
            'PUT',
            'https://foo.bar',
            [$header => 'value'],
            'abc'
        );

        $middleware($command, $request);
    }

    public static function nonChecksumValueHeaderProvider(): array
    {
        return [
            ['x-amz-checksum-algorithm'],
            ['x-amz-checksum-mode'],
            ['x-amz-checksum-type'],
        ];
    }

    public function testUnknownChecksumHeaderSuppressesCalculation(): void
    {
        $client = $this->getTestClient('s3');
        $nextHandler = function ($command, $request): void {
            $this->assertSame(
                'custom-value',
                $request->getHeaderLine('x-amz-checksum-emoji')
            );
            $this->assertFalse(
                $request->hasHeader('x-amz-checksum-crc32')
            );
        };
        $middleware = new ApplyChecksumMiddleware(
            $nextHandler,
            $client->getApi()
        );
        $command = $client->getCommand('PutObject', [
            'Bucket' => 'foo',
            'Key' => 'bar',
            'Body' => 'abc',
        ]);
        $request = new Request(
            'PUT',
            'https://foo.bar',
            ['x-amz-checksum-emoji' => 'custom-value'],
            'abc'
        );

        $middleware($command, $request);
    }

    #[DataProvider('crtChecksumAlgorithmProvider')]
    public function testCrtChecksumCalculationPreservesStreamPosition(
        string $algorithm
    ): void {
        if (!extension_loaded('awscrt')) {
            $this->markTestSkipped('Cannot test CRT checksums without awscrt');
        }

        $stream = Utils::streamFor('testing!');
        $stream->seek(2);

        ApplyChecksumMiddleware::getEncodedValue($algorithm, $stream);

        $this->assertSame(2, $stream->tell());
        $this->assertSame('sting!', $stream->getContents());
    }

    public static function crtChecksumAlgorithmProvider(): array
    {
        return [
            ['crc32'],
            ['crc32c'],
        ];
    }
}
