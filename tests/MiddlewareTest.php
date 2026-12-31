<?php
namespace Aws\Test;

use Aws;
use Aws\Api\ApiProvider;
use Aws\Api\Service;
use Aws\Command;
use Aws\CommandInterface;
use Aws\Credentials\Credentials;
use Aws\Credentials\CredentialProvider;
use Aws\Exception\AwsException;
use Aws\HandlerList;
use Aws\Middleware;
use Aws\MockHandler;
use Aws\Result;
use Aws\ResultInterface;
use Aws\Signature\DpopSignature;
use Aws\Signature\SignatureV4;
use GuzzleHttp\Psr7;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Promise;
use Psr\Http\Message\RequestInterface;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\CoversClass;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Response;

#[CoversClass(Middleware::class)]
class MiddlewareTest extends TestCase
{
    public function set_up()
    {
        Promise\Utils::queue()->run();
    }

    public function testCanTapIntoHandlerList(): void
    {
        $list = new HandlerList();
        $list->setHandler(new MockHandler([new Result()]));
        $list->appendSign(Middleware::tap(function () use (&$called): void {
            $called = func_get_args();
        }));
        $handler = $list->resolve();
        $handler(new Command('foo'), new Request('GET', 'http://example.com'));
        Promise\Utils::queue()->run();
        $this->assertCount(2, $called);
        $this->assertInstanceOf(CommandInterface::class, $called[0]);
        $this->assertInstanceOf(RequestInterface::class, $called[1]);
    }

    public function testWrapsWithRetryMiddleware(): void
    {
        $list = new HandlerList();
        $list->setHandler(new MockHandler([new Result()]));
        $list->appendSign(Middleware::retry(function () use (&$called): void {
            $called = true;
        }));
        $handler = $list->resolve();
        $handler(new Command('foo'), new Request('GET', 'http://exmaple.com'));
        Promise\Utils::queue()->run();
        $this->assertTrue($called);
    }

    public function testAddsRetrySubscriber(): void
    {
        $list = new HandlerList();
        $mock = new MockHandler([
            new Result(['@metadata' => ['statusCode' => 500]]),
            new Result(['@metadata' => ['statusCode' => 200]]),
        ]);
        $this->assertCount(2, $mock);
        $list->setHandler($mock);
        $list->appendSign(Middleware::retry());
        $handler = $list->resolve();
        $handler(new Command('foo'), new Request('GET', 'http://127.0.0.1'))->wait();
        $this->assertCount(0, $mock);
    }

    public function testAddInvocationId(): void
    {
        $list = new HandlerList();
        $mock = function ($command, $request): PromiseInterface {
            $this->assertTrue($request->hasHeader('amz-sdk-invocation-id'));
            return Promise\Create::promiseFor(
                new Result(['@metadata' => ['statusCode' => 200]])
            );
        };
        $list->setHandler($mock);
        $list->prependSign(Middleware::invocationId());
        $handler = $list->resolve();
        $handler(new Command('foo'), new Request('GET', 'http://exmaple.com'));
    }

    public function testAddsSigner(): void
    {
        $list = new HandlerList();
        $mock = function ($command, $request) use (&$req): PromiseInterface {
            $req = $request;
            return Promise\Create::promiseFor(
                new Result(['@metadata' => ['statusCode' => 200]])
            );
        };
        $list->setHandler($mock);
        $creds = CredentialProvider::fromCredentials(new Credentials('foo', 'bar'));
        $signature = new SignatureV4('a', 'b');
        $list->appendSign(Middleware::signer($creds, Aws\constantly($signature)));
        $handler = $list->resolve();
        $handler(new Command('foo'), new Request('GET', 'http://exmaple.com'));
        Promise\Utils::queue()->run();
        $this->assertTrue($req->hasHeader('Authorization'));
    }

    public function testSignerRejectsDpopWithoutValidKey(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'A valid DPoP key must be present for DPoP signatures'
        );
        $list = new HandlerList();
        $mock = function ($command, $request) use (&$req): PromiseInterface {
            $req = $request;
            return Promise\Create::promiseFor(
                new Result(['@metadata' => ['statusCode' => 200]])
            );
        };
        $list->setHandler($mock);
        // Equivalent to `'credentials' => false`
        $creds = CredentialProvider::fromCredentials(new Credentials('', ''));
        $signature = new DpopSignature('signin');
        $list->appendSign(Middleware::signer($creds, Aws\constantly($signature)));
        $handler = $list->resolve();
        $handler(new Command('foo'), new Request('GET', 'http://exmaple.com'));
        Promise\Utils::queue()->run();
    }

    public function testBuildsRequests(): void
    {
        $r = new Request('GET', 'http://www.foo.com');
        $serializer = function (CommandInterface $command) use ($r, &$called): Request {
            $called = true;
            return $r;
        };
        $list = new HandlerList();
        $list->setHandler(new MockHandler([new Result()]));
        $list->appendSign(Middleware::requestBuilder($serializer));
        $handler = $list->resolve();
        $handler(new Command('foo'));
        $this->assertTrue($called);
    }

    public function testValidatesCommands(): void
    {
        $this->expectExceptionMessage("[a] is missing and is a required parameter");
        $this->expectException(\InvalidArgumentException::class);
        $list = new HandlerList();
        $list->setHandler(new MockHandler([new Result()]));
        $api = new Service(
            [
                'metadata' => [
                    'endpointPrefix' => 'a',
                    'apiVersion'     => 'b'
                ],
                'operations' => [
                    'foo' => [
                        'input' => ['shape'=> 'foo']
                    ]
                ],
                'shapes' => [
                    'foo' => [
                        'type' => 'structure',
                        'required' => ['a'],
                        'members' => [
                            'a' => ['shape' => 'a']
                        ]
                    ],
                    'a' => ['type' => 'string']
                ]
            ],
            function (): array { return []; }
        );
        $list->appendValidate(Middleware::validation($api));
        $handler = $list->resolve();

        try {
            $handler(new Command('foo', ['a' => 'b']), new Request('GET', 'http://foo.com'));
        } catch (\InvalidArgumentException) {
            $this->fail();
        }

        $handler(new Command('foo'));
    }

    public function testHandlesModifiedServiceModel(): void
    {
        $list = new HandlerList();
        $list->setHandler(new MockHandler([new Result()]));
        $api = new Service(
            [
                'metadata' => [
                    'endpointPrefix' => 'a',
                    'apiVersion'     => 'b'
                ],
                'operations' => [
                    'foo' => [
                        'input' => ['shape'=> 'foo']
                    ]
                ],
                'shapes' => [
                    'foo' => [
                        'type' => 'structure',
                        'required' => ['a'],
                        'members' => [
                            'a' => ['shape' => 'a']
                        ]
                    ],
                    'a' => ['type' => 'string']
                ]
            ],
            function (): array { return []; }
        );
        $list->appendValidate(Middleware::validation($api));
        $api->setDefinition(
            [
                'metadata' => [
                    'endpointPrefix' => 'a',
                    'apiVersion'     => 'b'
                ],
                'operations' => [
                    'foo' => [
                        'input' => ['shape'=> 'foo']
                    ]
                ],
                'shapes' => [
                    'foo' => [
                        'type' => 'structure',
                        'members' => [
                            'a' => ['shape' => 'a']
                        ]
                    ],
                    'a' => ['type' => 'string']
                ]
            ]
        );
        $handler = $list->resolve();
        $result = $handler(new Command('foo', []), new Request('GET', 'http://foo.com'))->wait();
        $this->assertInstanceOf(
            Aws\Result::class,
            $result
        );
    }

    public function testExtractsSourceFileIntoBody(): void
    {
        $list = new HandlerList();
        $list->setHandler(function ($command, $request) use (&$called): void {
            $called = true;
            $this->assertNotNull($command['Body']);
            $this->assertNull($command['SourceFile']);
        });
        $provider = ApiProvider::defaultProvider();
        $data = $provider('api', 's3', 'latest');
        $service = new Service($data, $provider);
        $list->appendInit(Middleware::sourceFile($service));
        $handler = $list->resolve();
        $handler(new Command('PutObject', [
            'Bucket'     => 'test',
            'Key'        => 'key',
            'SourceFile' => __FILE__
        ]), new Request('PUT', 'http://foo.com'));
        Promise\Utils::queue()->run();
        $this->assertTrue($called);
    }

    public function testAppliesHistory(): void
    {
        $h = new Aws\History();
        $mock = new MockHandler([new Result()]);
        $list = new HandlerList($mock);
        $list->appendSign(Middleware::history($h));
        $handler = $list->resolve();
        $req = new Request('GET', 'http://www.foo.com');
        $cmd = new Command('foo');
        $handler($cmd, $req);
        Promise\Utils::queue()->run();
        $this->assertCount(1, $h);
    }

    public function testCanSetContentTypeOfCommandsWithPayloads(): void
    {
        $h = new Aws\History();
        $list = new HandlerList();
        $list->setHandler(new MockHandler([new Result()]));
        $list->appendBuild(Middleware::contentType(['Foo']));
        $list->appendSign(Middleware::history($h));
        $handler = $list->resolve();
        $payload = Psr7\Utils::streamFor(fopen(__DIR__ . '/static/test.png', 'r'));
        $request = new Request('PUT', 'http://exmaple.com', [], $payload);
        $handler(new Command('Foo'), $request);

        $this->assertSame(
            'image/png',
            $h->getLastRequest()->getHeaderLine('Content-Type')
        );
    }

    public function testCanMapCommands(): void
    {
        $list = new HandlerList();
        $mock = new MockHandler([new Result()]);
        $list->setHandler($mock);
        $list->appendInit(Middleware::mapCommand(function (CommandInterface $c): CommandInterface {
            $c['Hi'] = 'test';
            return $c;
        }));
        $handler = $list->resolve();
        $request = new Request('GET', 'http://exmaple.com');
        $handler(new Command('Foo'), $request);
        $this->assertSame('test', $mock->getLastCommand()->offsetGet('Hi'));
    }

    public function testCanMapRequests(): void
    {
        $list = new HandlerList();
        $mock = new MockHandler([new Result()]);
        $list->setHandler($mock);
        $list->appendInit(Middleware::mapRequest(function (RequestInterface $r) {
            return $r->withHeader('X-Foo', 'Bar');
        }));
        $handler = $list->resolve();
        $request = new Request('GET', 'http://exmaple.com');
        $handler(new Command('Foo'), $request);
        $this->assertEquals(['Bar'], $mock->getLastRequest()->getHeader('X-Foo'));
    }

    public function testCanMapResults(): void
    {
        $list = new HandlerList();
        $mock = new MockHandler([new Result()]);
        $list->setHandler($mock);
        $list->appendSign(Middleware::mapResult(function (ResultInterface $r): ResultInterface {
            $r['Test'] = 'hi';
            return $r;
        }));
        $handler = $list->resolve();
        $request = new Request('GET', 'http://exmaple.com');
        $result = $handler(new Command('Foo'), $request)->wait();
        $this->assertSame('hi', $result['Test']);
    }

    public function testCanTimeSuccessfulHandlers(): void
    {
        $list = new HandlerList();
        $list->setHandler(function (): PromiseInterface {
            usleep(1000);
            return Promise\Create::promiseFor(new Result);
        });
        $list->prependInit(Middleware::timer());
        $handler = $list->resolve();
        $request = new Request('GET', 'http://exmaple.com');
        $result = $handler(new Command('Foo'), $request)->wait();
        $this->assertArrayHasKey('total_time', $result['@metadata']['transferStats']);
        // Windows with JIT may report timing differently
        $minTime = PHP_OS_FAMILY === 'Windows' ? 0.0001 : 0.001;
        $this->assertGreaterThanOrEqual(
            $minTime,
            $result['@metadata']['transferStats']['total_time']
        );
    }

    public function testCanTimeUnsuccessfulHandlers(): void
    {
        $command = new Command('Foo');
        $list = new HandlerList();
        $list->setHandler(function () use ($command): PromiseInterface {
            usleep(1000); // wait for a millisecond
            return Promise\Create::rejectionFor(new AwsException('foo', $command));
        });
        $list->prependInit(Middleware::timer());
        $handler = $list->resolve();
        $request = new Request('GET', 'http://exmaple.com');
        $promise = $handler($command, $request)->then(
            function (): void {
                $this->fail('Success handler should not have been invoked');
            },
            function (AwsException $e): bool {
                $this->assertNotNull($e->getTransferInfo('total_time'));
                // Windows with JIT may report timing differently for rejected promises
                $minTime = PHP_OS_FAMILY === 'Windows' ? 0.0001 : 0.001;
                $this->assertGreaterThanOrEqual($minTime, $e->getTransferInfo('total_time'));

                return true;
            }
        );

        $promise->wait();
    }

    #[DataProvider('recursionDetectionProvider')]
    public function testRecursionDetection(
        ?string $functionName,
        ?string $traceId,
        bool $traceHeaderExpected,
        string $traceHeaderExpectedValue,
    ): void
    {
        $mockHandler = function (CommandInterface $command, RequestInterface $request)
            use ($traceHeaderExpected, $traceHeaderExpectedValue): PromiseInterface {
            static $traceHeaderName = 'X-Amzn-Trace-Id';
            if ($traceHeaderExpected) {
                $this->assertTrue($request->hasHeader($traceHeaderName));
                $this->assertEquals(
                    $traceHeaderExpectedValue,
                    $request->getHeaderLine($traceHeaderName)
                );
            } else {
                $this->assertNotTrue($request->hasHeader($traceHeaderName));
            }

            return Promise\Create::promiseFor(
                new Result(['@metadata' => ['statusCode' => 200]])
            );
        };

        if ($functionName !== null) {
            putenv("AWS_LAMBDA_FUNCTION_NAME={$functionName}");
        }
        if ($traceId !== null) {
            putenv("_X_AMZN_TRACE_ID={$traceId}");
        }

        $list = new HandlerList();
        $list->setHandler($mockHandler);
        $list->appendBuild(Middleware::recursionDetection());
        $handler = $list->resolve();
        $handler(new Command('foo'), new Request('GET', 'http://exmaple.com'));
        putenv('AWS_LAMBDA_FUNCTION_NAME');
        putenv('_X_AMZN_TRACE_ID');
    }

    public static function recursionDetectionProvider(): \Generator
    {
        $cases = [
            'add_header' => [
                'function_name' => 'foo',
                'trace_id' => 'bar',
                'trace_header_expected' => true,
                'trace_header_expected_value' => 'bar',
            ],
            'add_header_with_encoding' => [
                'function_name' => 'foo',
                'trace_id' => 'bar\ebaz',
                'trace_header_expected' => true,
                'trace_header_expected_value' => 'bar%1Bbaz',
            ],
            'add_header_with_no_encoding' => [
                'function_name' => 'foo',
                'trace_id' => 'bar=;:+&[]{}"\',baz',
                'trace_header_expected' => true,
                'trace_header_expected_value' => 'bar=;:+&[]{}"\',baz',
            ],
            'dont_add_header' => [
                'function_name' => '',
                'trace_id' => 'bar',
                'trace_header_expected' => false,
                'trace_header_expected_value' => '',
            ],
            'dont_add_header_2' => [
                'function_name' => 'foo',
                'trace_id' => '',
                'trace_header_expected' => false,
                'trace_header_expected_value' => '',
            ],
            'dont_add_header_3' => [
                'function_name' => '',
                'trace_id' => '',
                'trace_header_expected' => false,
                'trace_header_expected_value' => '',
            ],
            'dont_add_header_4' => [
                'function_name' => null,
                'trace_id' => 'bar',
                'trace_header_expected' => false,
                'trace_header_expected_value' => '',
            ],
            'dont_add_header_5' => [
                'function_name' => 'foo',
                'trace_id' => null,
                'trace_header_expected' => false,
                'trace_header_expected_value' => '',
            ],
            'dont_add_header_6' => [
                'function_name' => null,
                'trace_id' => null,
                'trace_header_expected' => false,
                'trace_header_expected_value' => '',
            ],
        ];

        foreach ($cases as $key => $case) {
            yield $key => $case;
        }
    }

    public function testRecursionDetectionNotOverrideTraceHeaderIfExists(): void
    {
        $mockHandler = function (CommandInterface $command, RequestInterface $request): PromiseInterface {
            static $traceHeaderName = 'X-Amzn-Trace-Id';
            $this->assertTrue($request->hasHeader($traceHeaderName));
            $this->assertEquals(
                'already_exists',
                $request->getHeaderLine($traceHeaderName)
            );

            return Promise\Create::promiseFor(
                new Result(['@metadata' => ['statusCode' => 200]])
            );
        };

        putenv("AWS_LAMBDA_FUNCTION_NAME=foo");
        putenv("_X_AMZN_TRACE_ID=bazz");

        $list = new HandlerList();
        $list->setHandler($mockHandler);
        $list->appendBuild(function (callable $handler): \Closure {
            return function (CommandInterface $command, RequestInterface $request)
            use ($handler) {
                $request = $request->withHeader('X-Amzn-Trace-Id', 'already_exists');
                return $handler($command, $request);
            };
        });
        $list->appendBuild(Middleware::recursionDetection());
        $handler = $list->resolve();
        $handler(new Command('foo'), new Request('GET', 'http://exmaple.com'));
        putenv('AWS_LAMBDA_FUNCTION_NAME');
        putenv('_X_AMZN_TRACE_ID');
    }

    /**
     * Tests the lazy open stream created when the body of a put object
     * operation is populated from a `SourceFile parameter`.
     */
    public function testStreamIsClosedAtSourceFileMiddleware(): void {
        $tempDir = sys_get_temp_dir() . "/test-source-file-middleware";
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0777, true);
        }

        $sourceFile = $tempDir . '/test-file.txt';
        file_put_contents($sourceFile, 'fooData');
        try {
            $client = new Aws\S3\S3Client([
                'region' => 'us-west-2',
                'http_handler' => function ($command, $request): Response {
                    return new Psr7\Response(200);
                }
            ]);
            $client->putObject([
                'Bucket' => 'test-bucket',
                'Key' => 'test-file.txt',
                'SourceFile' => $sourceFile,
            ]);
            $streams = get_resources('stream');
            foreach ($streams as $stream) {
                $metadata = stream_get_meta_data($stream);
                if (isset($metadata['uri'])) {
                    $this->assertNotEquals($sourceFile, $metadata['uri']);
                }
            }
        } finally {
            unlink($sourceFile);
            rmdir($tempDir);
        }
    }
}
