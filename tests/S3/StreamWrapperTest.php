<?php
namespace Aws\Test\S3;

use Aws\CommandInterface;
use Aws\History;
use Aws\LruArrayCache;
use Aws\Middleware;
use Aws\Result;
use Aws\S3\Exception\S3Exception;
use Aws\S3\S3Client;
use Aws\S3\StreamWrapper;
use Aws\Test\UsesServiceTrait;
use GuzzleHttp\Psr7;
use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use Psr\Http\Message\RequestInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\CoversClass;
use GuzzleHttp\Promise\Create;
use GuzzleHttp\Promise\PromiseInterface;

#[CoversClass(StreamWrapper::class)]
class StreamWrapperTest extends TestCase
{
    use UsesServiceTrait;

    /** @var S3Client */
    private $client;

    /** @var LruArrayCache */
    private $cache;

    public function set_up()
    {
        // use a fresh LRU cache for each test.
        $this->cache = new LruArrayCache();
        stream_context_set_default(['s3' => ['cache' => $this->cache]]);
        $this->client = $this->getTestClient('S3', ['region' => 'us-east-1']);
        $this->client->registerStreamWrapper();
    }

    public function tear_down()
    {
        stream_wrapper_unregister('s3');
        $this->client = null;
        restore_error_handler(); // In case it was not restored
    }

    public function testRegistersStreamWrapperOnlyOnce()
    {
        StreamWrapper::register($this->client);
        $this->assertContains('s3', stream_get_wrappers());
        StreamWrapper::register($this->client);
    }

    public function testCannotOpenBuckets()
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Cannot open a bucket");

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        try {
            fopen('s3://bucket', 'r');
        } finally {
            restore_error_handler();
        }
    }

    public function testSupportsOnlyReadWriteXA()
    {
        $this->expectExceptionMessage("Mode not supported");
        $this->expectException(\RuntimeException::class);

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        try {
            fopen('s3://bucket/key', 'c');
        } finally {
            restore_error_handler();
        }
    }

    public function testValidatesXMode()
    {
        $this->expectExceptionMessage("s3://bucket/key already exists on Amazon S3");
        $this->expectException(\RuntimeException::class);

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        try {
            $this->addMockResults($this->client, [new Result()]);
            fopen('s3://bucket/key', 'x');
        } finally {
            restore_error_handler();
        }
    }

    public function testValidatesArn()
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            "Invalid ARN: Unrecognized format:" .
            " arn:aws:s3:us-east-1:123456789012:foo:myaccess (type: foo)"
        );

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        try {
            fopen('s3://arn:aws:s3:us-east-1:123456789012:foo:myaccess/test_key', 'r');
        } finally {
            restore_error_handler();
        }
    }

    #[DoesNotPerformAssertions]
    public function testSuccessfulXMode()
    {
        $this->addMockResults(
            $this->client,
            [
                function ($cmd, $request): S3Exception {
                    return new S3Exception('404', $cmd);
                },
                new Result()
            ]
        );
        $r = fopen('s3://bucket/key', 'x');
        fclose($r);
    }

    public function testOpensNonSeekableReadStream()
    {
        $stream = fopen('php://temp', 'r+');
        fwrite($stream, 'foo');
        fseek($stream, 0);

        $this->addMockResults($this->client, [
            new Result([
                'Body' => new Psr7\NoSeekStream(new Psr7\Stream($stream))
            ])
        ]);

        $s = fopen('s3://bucket/key', 'r');
        $this->assertSame(0, ftell($s));
        $this->assertFalse(feof($s));
        $this->assertSame('foo', fread($s, 4));
        $this->assertSame(3, ftell($s));
        $this->assertSame(-1, fseek($s, 0));
        $this->assertSame('', stream_get_contents($s));
        $this->assertTrue(feof($s));
        $this->assertTrue(fclose($s));
    }

    public function testOpensSeekableReadStream()
    {
        $stream = fopen('php://temp', 'r+');
        fwrite($stream, 'testing 123');
        fseek($stream, 0);

        $this->addMockResults($this->client, [
            new Result([
                'Body' => new Psr7\NoSeekStream(new Psr7\Stream($stream))
            ])
        ]);

        $s = fopen('s3://bucket/ket', 'r', false, stream_context_create([
            's3' => ['seekable' => true]
        ]));

        $this->assertSame(0, ftell($s));
        $this->assertFalse(feof($s));
        $this->assertSame('test', fread($s, 4));
        $this->assertSame(4, ftell($s));
        $this->assertSame(0, fseek($s, 0));
        $this->assertSame('testing 123', stream_get_contents($s));
        $this->assertTrue(feof($s));
        $this->assertTrue(fclose($s));
    }

    public function testOpensNonSeekableReadStreamWithAccessPointArn()
    {
        $stream = fopen('php://temp', 'r+');
        fwrite($stream, 'foo');
        fseek($stream, 0);

        $this->client->getHandlerList()->appendSign(
            Middleware::tap(
                function (CommandInterface $cmd, RequestInterface $req): void {
                    $this->assertSame(
                        'myaccess-123456789012.s3-accesspoint.us-east-1.amazonaws.com',
                        $req->getUri()->getHost()
                    );
                    $this->assertSame(
                        '/test_key',
                        $req->getUri()->getPath()
                    );
                }
            ),
            'tap_middleware'
        );

        $this->addMockResults($this->client, [
            new Result([
                'Body' => new Psr7\NoSeekStream(new Psr7\Stream($stream))
            ])
        ]);

        $s = fopen('s3://arn:aws:s3:us-east-1:123456789012:accesspoint:myaccess/test_key', 'r');
        $this->assertSame(0, ftell($s));
        $this->assertFalse(feof($s));
        $this->assertSame('foo', fread($s, 4));
        $this->assertSame(3, ftell($s));
        $this->assertSame(-1, fseek($s, 0));
        $this->assertSame('', stream_get_contents($s));
        $this->assertTrue(feof($s));
        $this->assertTrue(fclose($s));
    }

    public function testOpensSeekableReadStreamWithAccessPointArn()
    {
        $stream = fopen('php://temp', 'r+');
        fwrite($stream, 'testing 123');
        fseek($stream, 0);

        $this->client->getHandlerList()->appendSign(
            Middleware::tap(
                function (CommandInterface $cmd, RequestInterface $req): void {
                    $this->assertSame(
                        'myaccess-123456789012.s3-accesspoint.us-east-1.amazonaws.com',
                        $req->getUri()->getHost()
                    );
                    $this->assertSame(
                        '/test_key',
                        $req->getUri()->getPath()
                    );
                }
            ),
            'tap_middleware'
        );

        $this->addMockResults($this->client, [
            new Result([
                'Body' => new Psr7\NoSeekStream(new Psr7\Stream($stream))
            ])
        ]);

        $s = fopen(
            's3://arn:aws:s3:us-east-1:123456789012:accesspoint:myaccess/test_key',
            'r',
            false,
            stream_context_create([
                's3' => ['seekable' => true]
            ])
        );

        $this->assertSame(0, ftell($s));
        $this->assertFalse(feof($s));
        $this->assertSame('test', fread($s, 4));
        $this->assertSame(4, ftell($s));
        $this->assertSame(0, fseek($s, 0));
        $this->assertSame('testing 123', stream_get_contents($s));
        $this->assertTrue(feof($s));
        $this->assertTrue(fclose($s));
    }

    public function testAttemptsToGuessTheContentType()
    {
        $h = [];
        $this->client->getHandlerList()->setHandler(function ($c, $r) use (&$h): PromiseInterface {
            $h[] = [$c, $r];
            return \GuzzleHttp\Promise\Create::promiseFor(new Result());
        });
        file_put_contents('s3://foo/bar.xml', 'test');
        $this->assertCount(1, $h);
        $this->assertSame('application/xml', $h[0][1]->getHeaderLine('Content-Type'));
    }

    public function testCanOpenWriteOnlyStreams()
    {
        $history = new History();
        $this->client->getHandlerList()->appendSign(Middleware::history($history));
        $this->addMockResults($this->client, [new Result()]);
        $s = fopen('s3://bucket/key', 'w');
        $this->assertSame(4, fwrite($s, 'test'));
        $this->assertTrue(fclose($s));

        // Ensure that the stream was flushed and sent the upload
        $this->assertCount(1, $history);
        $cmd = $history->getLastCommand();
        $this->assertSame('PutObject', $cmd->getName());
        $this->assertSame('bucket', $cmd['Bucket']);
        $this->assertSame('key', $cmd['Key']);
        $this->assertSame('test', (string) $cmd['Body']);
    }

    public function testCanWriteEmptyFileToStream()
    {
        $history = new History();
        $this->client->getHandlerList()->appendSign(Middleware::history($history));
        $this->addMockResults($this->client, [new Result()]);
        $s = fopen('s3://bucket/key', 'w');
        $this->assertSame(0, fwrite($s, ''));
        $this->assertTrue(fclose($s));

        // Ensure that the stream was flushed even with zero characters, and
        // that it only executed PutObject once.
        $this->assertCount(1, $history);
        $cmd = $history->getLastCommand();
        $this->assertSame('PutObject', $cmd->getName());
        $this->assertSame('bucket', $cmd['Bucket']);
        $this->assertSame('key', $cmd['Key']);
        $this->assertSame('', (string) $cmd['Body']);
    }

    public function testTriggersErrorInsteadOfExceptionWhenWriteFlushFails()
    {
        $this->expectExceptionMessage("403 Forbidden");
        $this->expectException(\RuntimeException::class);

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        try {
            $this->addMockResults($this->client, [
                function ($cmd, $req): S3Exception { return new S3Exception('403 Forbidden', $cmd); }
            ]);
            $s = fopen('s3://bucket/key', 'w');
            fwrite($s, 'test');
            fclose($s);
        } finally {
            restore_error_handler();
        }
    }

    public function testCanOpenAppendStreamsWithOriginalFile()
    {
        $history = new History();
        $this->client->getHandlerList()->appendSign(Middleware::history($history));

        // Queue the 200 response that will load the original, and queue the
        // 204 flush response
        $this->addMockResults($this->client, [
            new Result(['Body' => Psr7\Utils::streamFor('test')]),
            new Result(['@metadata' => ['statusCode' => 204, 'effectiveUri' => 'http://foo.com']])
        ]);

        $s = fopen('s3://bucket/key', 'a');
        $this->assertSame(4, ftell($s));
        $this->assertSame(3, fwrite($s, 'ing'));
        $this->assertTrue(fclose($s));

        // Ensure that the stream was flushed and sent the upload
        $this->assertCount(2, $history);
        $entries = $history->toArray();
        $c1 = $entries[0]['command'];
        $this->assertSame('GetObject', $c1->getName());
        $this->assertSame('bucket', $c1['Bucket']);
        $this->assertSame('key', $c1['Key']);
        $c2 = $entries[1]['command'];
        $this->assertSame('PutObject', $c2->getName());
        $this->assertSame('key', $c2['Key']);
        $this->assertSame('testing', (string) $c2['Body']);
    }

    #[DataProvider('missingObjectErrorProvider')]
    public function testCanOpenAppendStreamsWithMissingFile(array $context)
    {
        $this->addMockResults($this->client, [
            function ($cmd, $r) use ($context): S3Exception {
                return new S3Exception('err', $cmd, $context);
            },
            new Result(['@metadata' => ['statusCode' => 204, 'effectiveUri' => 'http://foo.com']])
        ]);

        $s = fopen('s3://bucket/key', 'a');
        $this->assertSame(0, ftell($s));
        $this->assertTrue(fclose($s));
    }

    #[DataProvider('appendAfterFailedReadProvider')]
    public function testAppendAfterFailedReadOnlyCreatesTheObject(
        array $responses,
        array $expectedFlushes,
        array $expectedUploads,
        array $context = []
    ) {
        $uploads = [];
        $this->client->getHandlerList()->appendSign(Middleware::tap(
            function ($cmd, $request) use (&$uploads): void {
                if ($cmd->getName() === 'PutObject') {
                    $uploads[] = [
                        $request->getHeaderLine('If-None-Match'),
                        $request->getBody()->getContents(),
                    ];
                }
            }
        ));
        $this->addMockResults($this->client, $responses);

        set_error_handler(fn (): bool => true);
        try {
            $s = fopen('s3://bucket/key', 'a', false, stream_context_create(['s3' => $context]));
            fwrite($s, 'one');
            $first = fflush($s);
            fwrite($s, 'two');
            $second = fflush($s);
            fclose($s);
        } finally {
            restore_error_handler();
        }

        $this->assertSame($expectedFlushes, [$first, $second]);
        $this->assertSame($expectedUploads, $uploads);
    }

    /**
     * Responses of S3, results of both flushes, and If-None-Match header and
     * body of each upload.
     */
    public static function appendAfterFailedReadProvider(): array
    {
        $ok = new Result();
        $denied = self::s3Error(403, 'AccessDenied');
        $exists = self::s3Error(412, 'PreconditionFailed');
        // Services send this code with status 501 or 400
        $refused = self::s3Error(501, 'NotImplemented');
        $refused400 = self::s3Error(400, 'NotImplemented');
        $one = self::s3Object('one');
        $two = self::s3Object('two');

        return [
            // The second upload replaces the object of the first
            'denied, object is missing' => [
                [$denied, $ok, $ok], [true, true],
                [['*', 'one'], ['', 'onetwo']],
            ],
            // After each refused upload, the size and content are compared
            'denied, object exists' => [
                [$denied, $exists, $denied, $exists, $denied], [false, false],
                [['*', 'one'], ['*', 'onetwo']],
            ],
            'denied, object of another writer' => [
                [$denied, $exists, $two, $two, $exists, $two],
                [false, false],
                [['*', 'one'], ['*', 'onetwo']],
            ],
            'denied, response to the upload is lost' => [
                [$denied, $exists, $one, $one, $ok], [true, true],
                [['*', 'one'], ['', 'onetwo']],
                // The comparison needs a seekable body all the same
                ['@http' => ['stream' => true]],
            ],
            'denied, service refuses the header' => [
                [$denied, $refused, $ok, $ok], [true, true],
                [['*', 'one'], ['', 'one'], ['', 'onetwo']],
            ],
            'denied, service refuses the header with status 400' => [
                [$denied, $refused400, $ok, $ok], [true, true],
                [['*', 'one'], ['', 'one'], ['', 'onetwo']],
            ],
            'denied, header from the context is refused' => [
                [$denied, $refused, $refused], [false, false],
                [['*', 'one'], ['*', 'onetwo']],
                ['IfNoneMatch' => '*'],
            ],
            'not found' => [
                [self::s3Error(404, 'NoSuchKey'), $ok, $ok], [true, true],
                [['', 'one'], ['', 'onetwo']],
            ],
        ];
    }

    private static function s3Object(string $content): \Closure
    {
        return function ($cmd) use ($content): Result {
            // The SDK inflates the body unless the command turns decoding off
            $inflated = isset($cmd['@context']['inflate_response_body']);
            $body = Psr7\Utils::streamFor($inflated ? 'inflated' : $content);

            return new Result([
                'ContentLength' => strlen($content),
                'Body' => empty($cmd['@http']['stream']) ? $body : new Psr7\NoSeekStream($body),
            ]);
        };
    }

    private static function s3Error(int $status, string $code): \Closure
    {
        return function ($cmd, $request) use ($status, $code): S3Exception {
            if ($status === 412) {
                // S3 may answer before it has read the body
                $request->getBody()->rewind();
            }

            return new S3Exception($code, $cmd, [
                'response' => new Psr7\Response($status),
                'code' => $code,
            ]);
        };
    }

    public static function missingObjectErrorProvider(): array
    {
        return [
            'not found' => [['response' => new Psr7\Response(404)]],
            'may not list the bucket' => [
                ['response' => new Psr7\Response(403), 'code' => 'AccessDenied']
            ],
        ];
    }

    #[DataProvider('failedReadContextProvider')]
    public function testAppendDoesNotReplaceObjectWhenReadFails(array $context)
    {
        $history = new History();
        $this->client->getHandlerList()->appendSign(Middleware::history($history));
        $this->addMockResults($this->client, [
            function ($cmd, $r) use ($context): S3Exception {
                return new S3Exception('read failed', $cmd, $context);
            },
            new Result(),
        ]);

        set_error_handler(fn (): bool => true);
        try {
            $written = file_put_contents('s3://bucket/key', 'line', FILE_APPEND);
        } finally {
            restore_error_handler();
        }

        $this->assertFalse($written);
        $this->assertCount(1, $history);
    }

    public static function failedReadContextProvider(): array
    {
        return [
            'throttled' => [['response' => new Psr7\Response(503)]],
            'archived' => [
                ['response' => new Psr7\Response(403), 'code' => 'InvalidObjectState']
            ],
            'connection lost' => [['connection_error' => true]],
        ];
    }

    public function testCanUnlinkFiles()
    {
        $history = new History();
        $this->client->getHandlerList()->appendSign(Middleware::history($history));
        $this->addMockResults($this->client, [
            new Result(['@metadata' => ['statusCode' => 204]])
        ]);
        $this->assertTrue(unlink('s3://bucket/key'));
        $this->assertCount(1, $history);
        $entries = $history->toArray();
        $this->assertSame('DELETE', $entries[0]['request']->getMethod());
        $this->assertSame('/key', $entries[0]['request']->getUri()->getPath());
        $this->assertSame('bucket.s3.amazonaws.com', $entries[0]['request']->getUri()->getHost());
    }

    public function testThrowsErrorsWhenUnlinkFails()
    {
        $this->expectExceptionMessage("403 Forbidden");
        $this->expectException(\RuntimeException::class);

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        try {
            $this->addMockResults($this->client, [
                function ($cmd, $r): S3Exception { return new S3Exception('403 Forbidden', $cmd); },
            ]);
            $this->assertFalse(unlink('s3://bucket/key'));
        } finally {
            restore_error_handler();
        }
    }

    public function testCreatingBucketWithNoBucketReturnsFalse()
    {
        $this->assertFalse(mkdir('s3://'));
    }

    public function testCreatingAlreadyExistingBucketRaisesError()
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Bucket already exists: s3://already-existing-bucket");

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        try {
            $this->addMockResults($this->client, [new Result()]);
            mkdir('s3://already-existing-bucket');
        } finally {
            restore_error_handler();
        }
    }

    public function testCreatingAlreadyExistingBucketForKeyRaisesError()
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Subfolder already exists: s3://already-existing-bucket/key");

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        try {
            $this->addMockResults($this->client, [new Result()]);
            mkdir('s3://already-existing-bucket/key');
        } finally {
            restore_error_handler();
        }
    }

    public function testCreatingBucketsDoesNotSetAcl()
    {
        $history = new History();
        $this->client->getHandlerList()->appendSign(Middleware::history($history));

        $this->addMockResults($this->client, [
            function ($cmd, $r): S3Exception { return new S3Exception('404', $cmd); },
            new Result(),
            function ($cmd, $r): S3Exception { return new S3Exception('404', $cmd); },
            new Result(),
            function ($cmd, $r): S3Exception { return new S3Exception('404', $cmd); },
            new Result(),
        ]);

        $this->assertTrue(mkdir('s3://bucket', 0777));
        $this->assertTrue(mkdir('s3://bucket', 0601));
        $this->assertTrue(mkdir('s3://bucket', 0500));

        $this->assertCount(6, $history);
        $entries = $history->toArray();

        $this->assertSame('HEAD', $entries[0]['request']->getMethod());
        $this->assertSame('HEAD', $entries[2]['request']->getMethod());
        $this->assertSame('HEAD', $entries[4]['request']->getMethod());

        $this->assertSame('PUT', $entries[1]['request']->getMethod());
        $this->assertSame('/', $entries[1]['request']->getUri()->getPath());
        $this->assertSame('bucket.s3.amazonaws.com', $entries[1]['request']->getUri()->getHost());
        $this->assertSame('', (string) $entries[1]['request']->getHeaderLine('x-amz-acl'));
        $this->assertSame('', (string) $entries[3]['request']->getHeaderLine('x-amz-acl'));
        $this->assertSame('', (string) $entries[5]['request']->getHeaderLine('x-amz-acl'));
    }

    public function testCreatesNestedSubfolder()
    {
        $history = new History();
        $this->client->getHandlerList()->appendSign(Middleware::history($history));

        $this->addMockResults($this->client, [
            function ($cmd, $r): S3Exception { return new S3Exception('404', $cmd); },
            new Result() // 204
        ]);

        $this->assertTrue(mkdir('s3://bucket/key/', 0777));
        $this->assertCount(2, $history);
        $entries = $history->toArray();
        $this->assertSame('HEAD', $entries[0]['request']->getMethod());
        $this->assertSame('PUT', $entries[1]['request']->getMethod());
        $this->assertStringContainsString('public-read', $entries[1]['request']->getHeaderLine('x-amz-acl'));
    }

    public function testCannotDeleteS3()
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("specify a bucket");
        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        try {
            rmdir('s3://');
        } finally {
            restore_error_handler();
        }
    }

    public function testRmDirWithExceptionTriggersError()
    {
        $this->expectExceptionMessage("403 Forbidden");
        $this->expectException(\RuntimeException::class);

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        try {
            $this->addMockResults($this->client, [
                function ($cmd, $r): S3Exception { return new S3Exception('403 Forbidden', $cmd); },
            ]);
            rmdir('s3://bucket');
        } finally {
            restore_error_handler();
        }
    }

    public function testCanDeleteBucketWithRmDir()
    {
        $history = new History();
        $this->client->getHandlerList()->appendSign(Middleware::history($history));
        $this->addMockResults($this->client, [new Result()]);
        $this->assertTrue(rmdir('s3://bucket'));
        $this->assertCount(1, $history);
        $entries = $history->toArray();
        $this->assertSame('DELETE', $entries[0]['request']->getMethod());
        $this->assertSame('/', $entries[0]['request']->getUri()->getPath());
        $this->assertSame('bucket.s3.amazonaws.com', $entries[0]['request']->getUri()->getHost());
    }

    public static function rmdirProvider(): array
    {
        return [
            ['s3://bucket/object/'],
            ['s3://bucket/object'],
        ];
    }

    #[DataProvider('rmdirProvider')]
    public function testCanDeleteObjectWithRmDir($path)
    {
        $history = new History();
        $this->client->getHandlerList()->appendSign(Middleware::history($history));
        $this->addMockResults($this->client, [new Result(), new Result()]);
        $this->assertTrue(rmdir($path));
        $this->assertCount(1, $history);
        $entries = $history->toArray();
        $this->assertSame('GET', $entries[0]['request']->getMethod());
        $this->assertStringContainsString('prefix=object%2F', $entries[0]['request']->getUri()->getQuery());
    }

    public function testCanDeleteNestedFolderWithRmDir()
    {
        $history = new History();
        $this->client->getHandlerList()->appendSign(Middleware::history($history));
        $this->addMockResults($this->client, [
            new Result([
                'Name' => 'foo',
                'Delimiter' => '/',
                'IsTruncated' => false,
                'Contents' => [['Key' => 'bar/']]
            ]),
            new Result()
        ]);
        $this->assertTrue(rmdir('s3://foo/bar'));
        $this->assertCount(2, $history);
        $entries = $history->toArray();
        $this->assertSame('GET', $entries[0]['request']->getMethod());
        $this->assertStringContainsString('prefix=bar%2F', $entries[0]['request']->getUri()->getQuery());
        $this->assertSame('DELETE', $entries[1]['request']->getMethod());
        $this->assertSame('/bar/', $entries[1]['request']->getUri()->getPath());
        $this->assertStringContainsString('foo', $entries[1]['request']->getUri()->getHost());
    }

    public function testRenameEnsuresProtocolsMatch()
    {
        $this->expectExceptionMessage("rename(): Cannot rename a file across wrapper types");
        $this->expectException(\RuntimeException::class);

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_WARNING);
        try {
            StreamWrapper::register($this->client, 'baz');
            rename('s3://foo/bar', 'baz://qux/quux');
        } finally {
            restore_error_handler();
        }
    }

    public function testRenameEnsuresKeyIsSet()
    {
        $this->expectExceptionMessage("The Amazon S3 stream wrapper only supports copying objects");
        $this->expectException(\RuntimeException::class);

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        try {
            rename('s3://foo/bar', 's3://baz');
        } finally {
            restore_error_handler();
        }
    }

    #[DataProvider('sameObjectRenameProvider')]
    public function testRenameRefusesWhenSourceAndDestinationAreTheSameObject(
        array $contextOptions
    ): void {
        $history = new History();
        $this->client->getHandlerList()->appendSign(Middleware::history($history));
        $this->addMockResults($this->client, [
            new Result(),
            new Result(),
            new Result(),
        ]);

        $warnings = [];
        set_error_handler(function ($err, $message) use (&$warnings): bool {
            $warnings[] = $message;
            return true;
        }, E_USER_WARNING);
        try {
            $result = rename(
                's3://bucket/key',
                's3://bucket/key',
                stream_context_create(['s3' => $contextOptions])
            );
        } finally {
            restore_error_handler();
        }

        $this->assertFalse($result);
        $this->assertSame(
            ['The source and destination of a rename must be different objects'],
            $warnings
        );
        $this->assertCount(0, $history);
    }

    public static function sameObjectRenameProvider(): array
    {
        return [
            'no context options' => [[]],
            'storage class change' => [['StorageClass' => 'STANDARD_IA']],
            'metadata replace' => [[
                'MetadataDirective' => 'REPLACE',
                'Metadata' => ['foo' => 'bar'],
            ]],
            'encryption change' => [['ServerSideEncryption' => 'AES256']],
        ];
    }

    public function testRenameComparesKeysStrictly(): void
    {
        $history = new History();
        $this->client->getHandlerList()->appendSign(Middleware::history($history));
        $this->addMockResults($this->client, [
            new Result(),
            new Result(),
            new Result(),
        ]);

        // '1' == '01' in PHP, but they are different S3 keys
        $this->assertTrue(rename('s3://bucket/1', 's3://bucket/01'));
        $entries = $history->toArray();
        $this->assertCount(3, $entries);
        $this->assertSame('PUT', $entries[1]['request']->getMethod());
        $this->assertSame('/01', $entries[1]['request']->getUri()->getPath());
        $this->assertSame(
            '/bucket/1',
            $entries[1]['request']->getHeaderLine('x-amz-copy-source')
        );
        $this->assertSame('DELETE', $entries[2]['request']->getMethod());
        $this->assertSame('/1', $entries[2]['request']->getUri()->getPath());
    }

    public function testRenameWithExceptionThrowsError()
    {
        $this->expectExceptionMessage("Forbidden");
        $this->expectException(\RuntimeException::class);

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        try {
            $this->addMockResults($this->client, [
                function ($cmd, $r): S3Exception { return new S3Exception('403 Forbidden', $cmd); },
            ]);
            rename('s3://foo/bar', 's3://baz/bar');
        } finally {
            restore_error_handler();
        }
    }

    public function testCanRenameObjects()
    {
        $history = new History();
        $this->client->getHandlerList()->appendSign(Middleware::history($history));
        $this->addMockResults($this->client, [
            new Result(),
            new Result(),
            new Result(),
        ]);
        $this->assertTrue(rename('s3://bucket/key', 's3://other/new_key'));
        $entries = $history->toArray();
        $this->assertCount(3, $entries);
        $this->assertSame('HEAD', $entries[0]['request']->getMethod());
        $this->assertSame('/key', $entries[0]['request']->getUri()->getPath());
        $this->assertSame('bucket.s3.amazonaws.com', $entries[0]['request']->getUri()->getHost());
        $this->assertSame('PUT', $entries[1]['request']->getMethod());
        $this->assertSame('/new_key', $entries[1]['request']->getUri()->getPath());
        $this->assertSame('other.s3.amazonaws.com', $entries[1]['request']->getUri()->getHost());
        $this->assertSame(
            '/bucket/key',
            $entries[1]['request']->getHeaderLine('x-amz-copy-source')
        );
        $this->assertSame(
            'COPY',
            $entries[1]['request']->getHeaderLine('x-amz-metadata-directive')
        );
        $this->assertSame('DELETE', $entries[2]['request']->getMethod());
        $this->assertSame('/key', $entries[2]['request']->getUri()->getPath());
        $this->assertSame('bucket.s3.amazonaws.com', $entries[2]['request']->getUri()->getHost());
    }

    public function testCanRenameObjectsWithCustomSettings()
    {
        $history = new History();
        $this->client->getHandlerList()->appendSign(Middleware::history($history));
        $this->addMockResults($this->client, [
            new Result(), // 204
            new Result(), // 204
            new Result(), // 204
        ]);
        $this->assertTrue(rename(
            's3://bucket/key',
            's3://other/new_key',
            stream_context_create(['s3' => ['MetadataDirective' => 'REPLACE']])
        ));
        $entries = $history->toArray();
        $this->assertCount(3, $entries);
        $this->assertSame('PUT', $entries[1]['request']->getMethod());
        $this->assertSame('/new_key', $entries[1]['request']->getUri()->getPath());
        $this->assertSame('other.s3.amazonaws.com', $entries[1]['request']->getUri()->getHost());
        $this->assertSame(
            '/bucket/key',
            $entries[1]['request']->getHeaderLine('x-amz-copy-source')
        );
        $this->assertSame(
            'REPLACE',
            $entries[1]['request']->getHeaderLine('x-amz-metadata-directive')
        );
    }

    public function testStatS3andBuckets()
    {
        clearstatcache('s3://');
        $stat = stat('s3://');
        $this->assertSame(0040777, $stat['mode']);
        $this->addMockResults($this->client, [
            new Result() // 200
        ]);
        clearstatcache('s3://bucket');
        $stat = stat('s3://bucket');
        $this->assertSame(0040777, $stat['mode']);
    }

    public function testStatDataIsClearedOnWrite()
    {
        $this->cache->set('s3://foo/bar', ['size' => 123, 7 => 123]);
        $this->assertSame(123, filesize('s3://foo/bar'));
        $this->addMockResults($this->client, [
            new Result,
            new Result(['ContentLength' => 124])
        ]);
        file_put_contents('s3://foo/bar', 'baz!');
        $this->assertSame(124, filesize('s3://foo/bar'));
    }

    public function testCanPullStatDataFromCache()
    {
        $this->cache->set('s3://foo/bar', ['size' => 123, 7 => 123]);
        $this->assertSame(123, filesize('s3://foo/bar'));
    }

    public function testFailingStatTriggersError()
    {
        $this->expectExceptionMessage("Forbidden");
        $this->expectException(\RuntimeException::class);

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        try {
            // Sends one request for HeadObject, then another for ListObjects
            $this->addMockResults($this->client, [
                function ($cmd, $r): S3Exception { return new S3Exception('403 Forbidden', $cmd); },
                function ($cmd, $r): S3Exception { return new S3Exception('403 Forbidden', $cmd); }
            ]);
            clearstatcache('s3://bucket/key');
            stat('s3://bucket/key');
        } finally {
            restore_error_handler();
        }
    }

    public function testBucketNotFoundTriggersError()
    {
        $this->expectExceptionMessage("File or directory not found: s3://bucket");
        $this->expectException(\RuntimeException::class);

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        try {
            $this->addMockResults($this->client, [
                function ($cmd, $r): S3Exception { return new S3Exception('404', $cmd); },
            ]);
            clearstatcache('s3://bucket');
            stat('s3://bucket');
        } finally {
            restore_error_handler();
        }
    }

    public function testStatsRegularObjects()
    {
        $ts = strtotime('Tuesday, April 9 2013');
        $this->addMockResults($this->client, [
            new Result([
                'ContentLength' => 5,
                'LastModified'  => gmdate('r', $ts)
            ])
        ]);
        clearstatcache('s3://bucket/key');
        $stat = stat('s3://bucket/key');
        $this->assertSame(0100777, $stat['mode']);
        $this->assertSame(5, $stat['size']);
        $this->assertSame($ts, $stat['mtime']);
        $this->assertSame($ts, $stat['ctime']);
    }

    public function testStatsRegularObjectWithKeyContainingColonSlashSlash()
    {
        $this->cache->set('s3://foo/https://thisObjectNameContainsColonSlashSlash', ['size' => 123, 7 => 123]);
        $this->assertSame(123, filesize('s3://foo/https://thisObjectNameContainsColonSlashSlash'));
    }

    public function testCanOpenStreamsWithKeyContainingColonSlashSlash()
    {
        $history = new History();
        $this->client->getHandlerList()->appendSign(Middleware::history($history));
        $this->addMockResults($this->client, [new Result()]);
        $s = fopen('s3://bucket/https://thisObjectNameContainsColonSlashSlash', 'w');
        $this->assertSame(4, fwrite($s, 'test'));
        $this->assertTrue(fclose($s));

        $this->assertCount(1, $history);
        $cmd = $history->getLastCommand();
        $this->assertSame('PutObject', $cmd->getName());
        $this->assertSame('bucket', $cmd['Bucket']);
        $this->assertSame('https://thisObjectNameContainsColonSlashSlash', $cmd['Key']);
        $this->assertSame('test', (string) $cmd['Body']);
    }

    public function testCanStatPrefix()
    {
        $this->addMockResults($this->client, [
            function ($cmd, $r): S3Exception { return new S3Exception('404', $cmd); },
            new Result([
                'Name' => 'bucket-1',
                'IsTruncated' => false,
                'CommonPrefixes' => [
                    ['Prefix' => 'g/']
                ]
            ])
        ]);
        clearstatcache('s3://bucket/prefix');
        $stat = stat('s3://bucket/prefix');
        $this->assertSame(0040777, $stat['mode']);
    }

    public function testCannotStatPrefixWithNoResults()
    {
        $this->expectExceptionMessage("File or directory not found: s3://bucket/prefix");
        $this->expectException(\RuntimeException::class);

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        try {
            $this->addMockResults($this->client, [
                function ($cmd, $r): S3Exception { return new S3Exception('404', $cmd); },
                new Result()
            ]);
            clearstatcache('s3://bucket/prefix');
            stat('s3://bucket/prefix');
        } finally {
            restore_error_handler();
        }
    }

    public static function fileTypeProvider(): array
    {
        $err = function ($cmd, $r): S3Exception { return new S3Exception('404', $cmd); };

        return [
            ['s3://', [], 'dir'],
            ['s3://t123', [new Result()], 'dir'],
            ['s3://t123/', [new Result()], 'dir'],
            ['s3://t123', [$err], 'error'],
            ['s3://t123/', [$err], 'error'],
            ['s3://t123/abc', [new Result()], 'file'],
            ['s3://t123/abc/', [new Result()], 'dir'],
            // Contains several keys, so this is a key prefix (directory)
            ['s3://t123/abc/', [
                $err,
                new Result([
                    'IsTruncated' => false,
                    'Delimiter'   => '/',
                    'Contents'    => [['Key' => 'e']]
                ])
            ], 'dir'],
            // No valid keys were found in the list objects call, so it's not
            // a file, directory, or key prefix.
            ['s3://t123/abc/', [
                $err,
                new Result([
                    'IsTruncated' => false,
                    'Contents' => []
                ])
            ], 'error'],
        ];
    }

    #[DataProvider('fileTypeProvider')]
    public function testDeterminesIfFileOrDir($uri, $queue, $result)
    {
        $history = new History();
        $this->client->getHandlerList()->appendSign(Middleware::history($history));

        if ($queue) {
            $this->addMockResults($this->client, $queue);
        }

        clearstatcache();
        if ($result == 'error') {
            $err = false;
            set_error_handler(function ($e) use (&$err): void { $err = true; });
            $actual = filetype($uri);
            restore_error_handler();
            $this->assertFalse($actual);
            $this->assertTrue($err);
        } else {
            $actual = filetype($uri);
            $this->assertSame($actual, $result);
        }

        $this->assertCount(count($queue), $history);
    }

    public function testStreamCastIsNotPossible()
    {
        $this->expectExceptionMessage('No stream arrays were passed');
        $this->expectException(\ValueError::class);

        $this->addMockResults($this->client, [
            new Result(['Body' => Psr7\Utils::streamFor('')])
        ]);
        $r = fopen('s3://bucket/key', 'r');
        $read = [$r];
        $write = $except = null;
        stream_select($read, $write, $except, 0);
    }

    public function testEnsuresClientIsSet()
    {
        $this->expectExceptionMessage("No client in stream context");
        $this->expectException(\RuntimeException::class);

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        try {
            fopen('s3://bucket/key', 'r', false, stream_context_create([
                's3' => ['client' => null]
            ]));
        } finally {
            restore_error_handler();
        }
    }

    public function testDoesNotErrorOnIsLink()
    {
        $this->addMockResults($this->client, [
            function ($cmd, $r): S3Exception { return new S3Exception('404', $cmd); },
        ]);
        $this->assertFalse(is_link('s3://bucket/key'));
    }

    public function testDoesNotErrorOnFileExists()
    {
        $this->addMockResults($this->client, [
            function ($cmd, $r): S3Exception { return new S3Exception('404', $cmd); },
        ]);
        $this->assertFileDoesNotExist('s3://bucket/key');
    }

    public function testProvidesDirectoriesForS3()
    {
        $results = [
            [
                'IsTruncated' => true,
                'NextMarker'  => 'key/b/',
                'Name'        => 'bucket',
                'Prefix'      => '',
                'MaxKeys'     => 1000,
                'CommonPrefixes' => [
                    ['Prefix' => 'key/a/'],
                    ['Prefix' => 'key/b/']
                ]
            ],
            [
                'IsTruncated' => true,
                'Marker'      => '',
                'Contents'    => [['Key' => 'key/c']],
                'Name'        => 'bucket',
                'Prefix'      => '',
                'MaxKeys'     => 1000,
                'CommonPrefixes' => [['Prefix' => 'key/d/']]
            ],
            [
                'IsTruncated' => true,
                'Marker'      => '',
                'Delimiter'   => '/',
                'Contents'    => [
                    ['Key' => 'key/e', 'Size' => 1],
                    ['Key' => 'key/f', 'Size' => 2]
                ],
                'Name'        => 'bucket',
                'Prefix'      => '',
                'MaxKeys'     => 1000
            ],
            [
                'IsTruncated' => true,
                'Marker'      => '',
                'Name'        => 'bucket',
                'Prefix'      => '',
                'NextMarker'  => 'DUMMY',
                'MaxKeys'     => 1000
            ],
            [
                'IsTruncated' => false,
                'Name'        => 'bucket',
                'NextMarker'  => 'DUMMY',
                'MaxKeys'     => 1000,
                'CommonPrefixes' => [['Prefix' => 'key/g/']]
            ]
        ];

        $this->addMockResults($this->client, array_merge($results, $results));

        $this->client->getHandlerList()->appendBuild(
            Middleware::tap(function (CommandInterface $c, $req): void {
                $this->assertSame('bucket', $c['Bucket']);
                $this->assertSame('/', $c['Delimiter']);
                $this->assertSame('key/', $c['Prefix']);
            })
        );

        $dir = 's3://bucket/key/';
        $r = opendir($dir);
        $this->assertIsResource($r);

        $files = [];
        while (($file = readdir($r)) !== false) {
            $files[] = $file;
        }

        // This is the order that the mock responses should provide
        $expected = ['a', 'b', 'c', 'd', 'e', 'f', 'g'];
        $this->assertEquals($expected, $files);

        // Get size from cache
        $this->assertSame(1, filesize('s3://bucket/key/e'));
        $this->assertSame(2, filesize('s3://bucket/key/f'));

        closedir($r);
    }

    #[DoesNotPerformAssertions]
    public function testCanSetDelimiterStreamContext()
    {
        $this->addMockResults($this->client, [
            [
                'IsTruncated' => false,
                'Marker'      => '',
                'Contents'    => [],
                'Name'        => 'bucket',
                'Prefix'      => '',
                'MaxKeys'     => 1000,
                'CommonPrefixes' => [['Prefix' => 'foo']]
            ]
        ]);

        $this->client->getHandlerList()->appendBuild(
            Middleware::tap(function (CommandInterface $c, $req): void {
                $this->assertSame('bucket', $c['Bucket']);
                $this->assertSame('', $c['Delimiter']);
                $this->assertSame('', $c['Prefix']);
            })
        );

        $context = stream_context_create(['s3' => ['delimiter' => '']]);
        $r = opendir('s3://bucket', $context);
        closedir($r);
    }

    public function testCachesReaddirs()
    {
        $results = [
            [
                'IsTruncated' => false,
                'Marker'      => '',
                'Delimiter'   => '/',
                'Contents'    => [
                    ['Key' => 'key/e', 'Size' => 1],
                    ['Key' => 'key/f', 'Size' => 2]
                ],
                'Name'        => 'bucket',
                'Prefix'      => '',
                'MaxKeys'     => 1000
            ]
        ];

        $this->addMockResults($this->client, array_merge($results, $results));
        $dir = 's3://bucket/key/';
        $r = opendir($dir);
        $file1 = readdir($r);
        $this->assertSame('e', $file1);
        $this->assertSame(1, filesize('s3://bucket/key/' . $file1));
        $file2 = readdir($r);
        $this->assertSame('f', $file2);
        $this->assertSame(2, filesize('s3://bucket/key/' . $file2));
        closedir($r);
    }

    public function testReturnsStreamSizeFromHeaders()
    {
        $stream = Psr7\Utils::streamFor('12345');
        $stream = Psr7\FnStream::decorate($stream, [
            'getSize' => function (): null { return null; }
        ]);
        $result = [
            'Body' => $stream,
            'ContentLength' => 5
        ];
        $this->addMockResults($this->client, [$result]);
        $resource = fopen('s3://foo/bar', 'r');
        $this->assertSame(5, fstat($resource)['size']);
    }

    public static function cutShortReadProvider(): array
    {
        return [
            'file_get_contents' => [
                fn (string $path) => file_get_contents($path)
            ],
            'copy' => [
                fn (string $path) => copy($path, 'php://memory')
            ],
            'fgets until feof' => [
                function (string $path): void {
                    $stream = fopen($path, 'r');
                    while (!feof($stream)) {
                        fgets($stream);
                    }
                }
            ],
        ];
    }

    #[DataProvider('cutShortReadProvider')]
    public function testReadFailsWhenConnectionClosesBeforeEndOfObject(
        callable $read
    ): void {
        $this->registerClientWithObject('foo', 6);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'The response body ended after 3 of 6 bytes'
        );
        $read('s3://bucket/key');
    }

    public function testFailedReadIsFollowedByEndOfFile(): void
    {
        $this->registerClientWithObject('foo', 6);
        $stream = fopen('s3://bucket/key', 'r');
        $failures = 0;

        while (!feof($stream) && $failures < 5) {
            try {
                fgets($stream);
            } catch (\RuntimeException $e) {
                $failures++;
            }
        }

        $this->assertSame(1, $failures);
    }

    public function testReadsCompleteObject(): void
    {
        $this->registerClientWithObject('foobar', 6);

        $this->assertSame('foobar', file_get_contents('s3://bucket/key'));
    }

    /**
     * Registers a client that streams $received for an object of $size bytes.
     */
    private function registerClientWithObject(string $received, int $size): void
    {
        $this->getTestClient('S3', [
            'region' => 'us-east-1',
            'http_handler' => function (
                RequestInterface $request
            ) use ($received, $size): PromiseInterface {
                $body = $request->getMethod() === 'HEAD' ? '' : $received;

                return Create::promiseFor(new Psr7\Response(
                    200,
                    ['Content-Length' => (string) $size],
                    Psr7\Utils::streamFor(
                        $body,
                        ['metadata' => ['wrapper_type' => 'http']]
                    )
                ));
            },
        ])->registerStreamWrapper();
    }

    public function testCanUseCustomProtocol()
    {
        StreamWrapper::register($this->client, 'foo');
        $stream = fopen('php://temp', 'r+');
        fwrite($stream, 'bar');
        fseek($stream, 0);

        $this->addMockResults($this->client, [
            new Result([
                'Body' => new Psr7\NoSeekStream(new Psr7\Stream($stream))
            ])
        ]);

        $s = fopen('foo://bucket/key', 'r');
        $this->assertSame('bar', fread($s, 4));
    }

    public function testStatDataIsClearedOnWriteUsingCustomProtocol()
    {
        StreamWrapper::register($this->client, 'foo', $this->cache);
        $stream = fopen('php://temp', 'r+');
        fwrite($stream, 'bar');
        fseek($stream, 0);

        $this->addMockResults($this->client, [
            new Result([
                'Body' => new Psr7\NoSeekStream(new Psr7\Stream($stream))
            ]),
            new Result([
                'Body' => new Psr7\NoSeekStream(new Psr7\Stream($stream))
            ]),
            new Result([
                'Body' => new Psr7\NoSeekStream(new Psr7\Stream($stream))
            ])
        ]);

        $this->assertEmpty($this->cache->get('foo://bucket/key'));

        $objectStream = fopen('foo://bucket/key', 'w');
        stat('foo://bucket/key');
        $this->assertNotNull($this->cache->get('foo://bucket/key'));

        fwrite($objectStream, 'bar');
        fflush($objectStream);
        $this->assertEmpty($this->cache->get('foo://bucket/key'));

        stream_wrapper_unregister('foo');
    }

    public static function contentProvider(): array
    {
        return [
            ['foo'],
            ['']
        ];
    }

    #[DataProvider('contentProvider')]
    public function testTriggersErrorOnNoFlushOrClose(string $content)
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Unable to determine stream size. Did you forget to close or flush the stream?");

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        $stream = $this->createMock(Psr7\Stream::class);
        $stream
            ->method('getSize')
            ->willReturn(null);

        $this->addMockResults(
            $this->client,
            [
                new Result(['Body' => $stream]),
            ]
        );

        $stream = fopen('s3://bucket/key', 'a');
        fwrite($stream, $content);
    }

    public function testStreamSetOptionReturnsFalse()
    {
        $reflection = new \ReflectionClass(StreamWrapper::class);
        $instance = $reflection->newInstanceWithoutConstructor();
        $result = $instance->stream_set_option(STREAM_OPTION_READ_TIMEOUT, 1, 'bar');
        $this->assertFalse($result);
    }

    public function testStreamMetadataReturnsFalse()
    {
        $reflection = new \ReflectionClass(StreamWrapper::class);
        $instance = $reflection->newInstanceWithoutConstructor();
        $stream = $this->createStub(Psr7\Stream::class);

        $this->addMockResults(
            $this->client,
            [
                new Result(['Body' => $stream]),
            ]
        );
        $handle = fopen('s3://bucket/key', 'r');
        $this->assertFalse($instance->stream_metadata($handle, STREAM_META_TOUCH, 1));
    }

    public function testStreamLockReturnsFalse()
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'stream_lock() is not supported by the Amazon S3 stream wrapper'
        );

        set_error_handler(function ($err, $message): void {
            throw new \RuntimeException($message);
        }, E_USER_WARNING);
        try {
            $stream = $this->createMock(Psr7\Stream::class);

            $this->addMockResults(
                $this->client,
                [
                    new Result(['Body' => $stream]),
                ]
            );
            $handle = fopen('s3://bucket/key', 'r');
            $this->assertFalse(flock($handle, LOCK_EX));
        } finally {
            restore_error_handler();
        }
    }

    public function testStreamTruncateReturnsFalse()
    {
        $stream = $this->createStub(Psr7\Stream::class);

        $this->addMockResults(
            $this->client,
            [
                new Result(['Body' => $stream]),
            ]
        );
        $handle = fopen('s3://bucket/key', 'r');
        $this->assertFalse(ftruncate($handle, 1));
    }
}
